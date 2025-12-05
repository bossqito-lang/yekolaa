<?php

namespace App\Controllers;

class Instructor extends BaseController
{
    public function profile()
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        
        // Get instructor with all profile data
        $user = $db->table('users')
            ->where('id', $userId)
            ->get()
            ->getRow();
            
        // Get instructor statistics
        $stats = $this->getInstructorStats($db, $userId);
        
        return $this->render('instructor/profile', [
            'title' => 'My Profile',
            'currentUser' => $user,
            'stats' => $stats
        ]);
    }

    public function updateProfile()
    {
        $this->requireRole('instructor');
        
        $userId = session()->get('user_id');
        
        // Get form data
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'location' => $this->request->getPost('location'),
            'bio' => $this->request->getPost('bio'),
            'specialization' => $this->request->getPost('specialization'),
            'experience_years' => $this->request->getPost('experience'),
            'website' => $this->request->getPost('website'),
            'linkedin_url' => $this->request->getPost('linkedin'),
            'twitter_url' => $this->request->getPost('twitter'),
            'github_url' => $this->request->getPost('github'),
            'youtube_url' => $this->request->getPost('youtube')
        ];
        
        // Validation
        if (empty($data['name']) || empty($data['email'])) {
            return redirect()->back()->with('error', 'Name and email are required');
        }
        
        // Handle avatar upload
        $file = $this->request->getFile('avatar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);
            $data['avatar'] = $newName;
        }
        
        $db = \Config\Database::connect();
        
        $result = $db->table('users')
            ->where('id', $userId)
            ->update($data);
        
        if ($result) {
            return redirect()->back()->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update profile');
        }
    }

    public function courses()
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1; // Fallback for testing
        
        // Get courses with optimized query
        $courses = $db->table('courses c')
            ->select('c.*')
            ->where('c.instructor_id', $instructorId)
            ->orderBy('c.created_at', 'DESC')
            ->get()
            ->getResult();
            
        // Add lesson counts using caching and set thumbnail URLs
        $cacheService = new \App\Services\CacheService();
        foreach ($courses as $course) {
            $stats = $cacheService->getCourseStats($course->id);
            $course->lesson_count = $stats['lesson_count'];
            $course->thumbnail_url = $this->getCourseThumbnailUrl($course);
        }
        
        return $this->render('instructor/courses', [
            'title' => 'My Courses',
            'courses' => $courses
        ]);
    }

    public function createCourse()
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $categories = $db->table('categories')->get()->getResult();
        
        return $this->render('instructor/create-course', [
            'title' => 'Create New Course',
            'categories' => $categories
        ]);
    }

    public function storeCourse()
    {
        $this->requireRole('instructor');
        
        try {
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            $categoryId = $this->request->getPost('category_id');
            $price = $this->request->getPost('price');
            $instructorId = session()->get('user_id') ?? 1; // Fallback for testing
            
            // Validation
            if (empty($title) || empty($description)) {
                return redirect()->back()->with('error', 'Title and description are required');
            }
            
            // Create unique slug from title
            $slug = $this->generateUniqueSlug($title);
            
            // Handle file upload
            $thumbnail = null;
            $thumbnailPcloudFileId = null;
            $file = $this->request->getFile('thumbnail');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Upload to pCloud instead of local storage
                $pcloudService = new \App\Services\PcloudService();
                $uploadResult = $pcloudService->uploadCourseThumbnail($file, $instructorId);
                
                if ($uploadResult['success']) {
                    $thumbnail = $uploadResult['file_name']; // Keep filename for backward compatibility
                    $thumbnailPcloudFileId = $uploadResult['file_id'];
                } else {
                    return redirect()->back()->with('error', 'Failed to upload thumbnail: ' . $uploadResult['error']);
                }
            }
            
            $db = \Config\Database::connect();
            
            // Use raw SQL to avoid the framework bug
            $sql = "INSERT INTO courses (instructor_id, category_id, title, slug, description, thumbnail, thumbnail_pcloud_file_id, price, status, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
            
            $params = [
                (int)$instructorId,
                $categoryId ? (int)$categoryId : null,
                $title,
                $slug,
                $description,
                $thumbnail,
                $thumbnailPcloudFileId,
                (float)($price ?: 0.00),
                'pending'
            ];
            
            $result = $db->query($sql, $params);
            
            if ($result) {
                return redirect()->to('/instructor/courses')->with('success', 'Course created successfully and submitted for approval');
            } else {
                return redirect()->back()->with('error', 'Failed to create course');
            }
        } catch (\Exception $e) {
            log_message('error', 'Course creation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Database error: ' . $e->getMessage());
        }
    }

    public function editCourse($id)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        $course = $db->table('courses')
            ->where('id', $id)
            ->where('instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/instructor/courses')->with('error', 'Course not found');
        }
        
        $categories = $db->table('categories')->get()->getResult();
        
        return $this->render('instructor/edit-course', [
            'title' => 'Edit Course',
            'course' => $course,
            'categories' => $categories
        ]);
    }

    public function updateCourse($id)
    {
        $this->requireRole('instructor');
        
        $title = $this->request->getPost('title');
        $description = $this->request->getPost('description');
        $categoryId = $this->request->getPost('category_id');
        $price = $this->request->getPost('price');
        $instructorId = session()->get('user_id') ?? 1;
        
        // Validation
        if (empty($title) || empty($description)) {
            return redirect()->back()->with('error', 'Title and description are required');
        }
        
        $db = \Config\Database::connect();
        
        // Check if course belongs to instructor
        $course = $db->table('courses')
            ->where('id', $id)
            ->where('instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/instructor/courses')->with('error', 'Course not found');
        }
        
        // Update slug only if title changed
        $newSlug = null;
        if ($title !== $course->title) {
            $newSlug = $this->generateUniqueSlug($title);
        }
        
        $data = [
            'category_id' => $categoryId ?: null,
            'title' => $title,
            'description' => $description,
            'price' => $price ?: 0.00,
            'status' => 'pending' // Reset to pending when updated
        ];
        
        // Add slug to data if it was generated
        if ($newSlug) {
            $data['slug'] = $newSlug;
        }
        
        // Handle file upload
        $file = $this->request->getFile('thumbnail');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Upload to pCloud instead of local storage
            $pcloudService = new \App\Services\PcloudService();
            $uploadResult = $pcloudService->uploadCourseThumbnail($file, $id);
            
            if ($uploadResult['success']) {
                $data['thumbnail'] = $uploadResult['file_name']; // Keep filename for backward compatibility
                $data['thumbnail_pcloud_file_id'] = $uploadResult['file_id'];
                
                // Delete old thumbnail from pCloud if it exists
                if ($course->thumbnail_pcloud_file_id) {
                    $pcloudService->deleteImage($course->thumbnail_pcloud_file_id);
                }
            } else {
                return redirect()->back()->with('error', 'Failed to upload thumbnail: ' . $uploadResult['error']);
            }
        }
        
        $result = $db->table('courses')
            ->where('id', $id)
            ->update($data);
        
        if ($result) {
            return redirect()->to('/instructor/courses')->with('success', 'Course updated successfully and submitted for approval');
        } else {
            return redirect()->back()->with('error', 'Failed to update course');
        }
    }

    public function deleteCourse($id)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        $result = $db->table('courses')
            ->where('id', $id)
            ->where('instructor_id', $instructorId)
            ->delete();
        
        if ($result) {
            return redirect()->to('/instructor/courses')->with('success', 'Course deleted successfully');
        } else {
            return redirect()->to('/instructor/courses')->with('error', 'Failed to delete course');
        }
    }

    public function students()
    {
        $this->requireRole('instructor');
        
        return $this->render('instructor/students', [
            'title' => 'My Students'
        ]);
    }

    // Lesson Management Methods
    public function lessons($courseId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course belongs to instructor and is published
        $course = $db->table('courses')
            ->where('id', $courseId)
            ->where('instructor_id', $instructorId)
            ->where('status', 'published')
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/instructor/courses')->with('error', 'Course not found or not published');
        }
        
        // Get lessons for this course with pagination
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20; // Show 20 lessons per page for better performance
        
        $total = $db->table('lessons')
            ->where('course_id', $courseId)
            ->countAllResults();
            
        $lessons = $db->table('lessons')
            ->where('course_id', $courseId)
            ->orderBy('order_no', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResult();
            
        // Get streaming URLs for lessons with videos
        $videoStorageManager = new \App\Services\VideoStorageManager();
        foreach ($lessons as $lesson) {
            if (!empty($lesson->video_pcloud_file_id)) {
                $lesson->streaming_url = $videoStorageManager->getStreamingUrl($lesson->video_pcloud_file_id, $lesson->video_mega_path);
            }
        }
            
        // Create pagination
        $pager = service('pager');
        $pager->setPath("instructor/courses/{$courseId}/lessons");
        $pager->makeLinks($total, $perPage, $page);
        
        return $this->render('instructor/lessons', [
            'title' => 'Course Lessons',
            'course' => $course,
            'lessons' => $lessons,
            'pager' => $pager,
            'total' => $total,
            'currentPage' => $page
        ]);
    }

    public function createLesson($courseId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course belongs to instructor and is published
        $course = $db->table('courses')
            ->where('id', $courseId)
            ->where('instructor_id', $instructorId)
            ->where('status', 'published')
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/instructor/courses')->with('error', 'Course not found or not published');
        }
        
        return $this->render('instructor/create-lesson', [
            'title' => 'Add New Lesson',
            'course' => $course
        ]);
    }

    public function storeLesson($courseId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course belongs to instructor and is published
            $course = $db->table('courses')
                ->where('id', $courseId)
                ->where('instructor_id', $instructorId)
                ->where('status', 'published')
                ->get()
                ->getRow();
                
            if (!$course) {
                return redirect()->back()->with('error', 'Course not found or not published');
            }
            
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            $isFreePreview = $this->request->getPost('is_free_preview') ? 1 : 0;
            
            // Validation
            if (empty($title)) {
                return redirect()->back()->with('error', 'Lesson title is required');
            }
            
            // Handle video upload
            $videoFile = $this->request->getFile('video');
            if (!$videoFile || !$videoFile->isValid()) {
                return redirect()->back()->with('error', 'Video file is required');
            }
            
            // Validate video
            $videoStorageManager = new \App\Services\VideoStorageManager();
            $validation = $videoStorageManager->validateVideo($videoFile);
            
            if (!$validation['valid']) {
                return redirect()->back()->with('error', implode(', ', $validation['errors']));
            }
            
            // Get section ID if provided
            $sectionId = $this->request->getPost('section_id') ?: null;
            
            // Verify section belongs to course if provided
            if ($sectionId) {
                $section = $db->table('course_sections')
                    ->where('id', $sectionId)
                    ->where('course_id', $courseId)
                    ->get()
                    ->getRow();
                    
                if (!$section) {
                    return redirect()->back()->with('error', 'Invalid section selected');
                }
            }
            
            // Get next lesson order within section or course
            $lastLesson = $db->table('lessons')
                ->where('course_id', $courseId)
                ->where('section_id', $sectionId)
                ->orderBy('lesson_order', 'DESC')
                ->get()
                ->getRow();
            
            $lessonOrder = $lastLesson ? $lastLesson->lesson_order + 1 : 1;
            
            // Create lesson record first to get the ID
            $lessonData = [
                'course_id' => $courseId,
                'section_id' => $sectionId,
                'title' => $title,
                'description' => $description,
                'video_pcloud_file_id' => null, // Will be updated after upload
                'video_mega_path' => null, // Will be updated after upload
                'video_size' => $videoFile->getSize(),
                'video_mime_type' => $videoFile->getClientMimeType(),
                'lesson_order' => $lessonOrder,
                'is_free_preview' => $isFreePreview,
                'status' => 'published'
            ];
            
            $lessonResult = $db->table('lessons')->insert($lessonData);
            
            if (!$lessonResult) {
                return redirect()->back()->with('error', 'Failed to create lesson record');
            }
            
            $lessonId = $db->insertID();
            
            // Upload video to storage with actual lesson ID and section ID
            $uploadResult = $videoStorageManager->uploadVideo($videoFile, $courseId, $lessonId, $sectionId);
            
            if (!$uploadResult['success']) {
                return redirect()->back()->with('error', 'Failed to upload video: ' . $uploadResult['error']);
            }
            
            // Update lesson record with upload results
            $updateData = [
                'video_pcloud_file_id' => $uploadResult['pcloud_file_id'] ?? null,
                'video_mega_path' => $uploadResult['mega_url'] ? $this->extractMegaPath($uploadResult['mega_url']) : null,
            ];
            
            $result = $db->table('lessons')
                ->where('id', $lessonId)
                ->update($updateData);
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/lessons")->with('success', 'Lesson created successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to create lesson');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Lesson creation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while creating the lesson');
        }
    }

    private function extractPcloudFileId($url)
    {
        // Extract pCloud file ID from URL (if needed)
        // For now, return the URL as is since we store file_id directly
        return $url;
    }

    private function extractMegaPath($url)
    {
        // Extract Mega path from URL (placeholder)
        return $url;
    }

    public function analytics()
    {
        $this->requireRole('instructor');
        
        // Get current user info
        $currentUser = $this->getCurrentUser();
        
        // Provide fallback data to avoid database errors
        $stats = [
            'total_courses' => 0,
            'published_courses' => 0,
            'pending_courses' => 0,
            'total_students' => 0,
            'total_revenue' => 0,
            'monthly_revenue' => 0,
            'average_rating' => 0
        ];
        
        $revenueData = [];
        $enrollmentData = [];
        $coursePerformance = [];
        $recentReviews = [];
        
        // Try to get analytics data without complex joins
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Basic stats
            $stats['total_courses'] = $db->table('courses')->where('instructor_id', $instructorId)->countAllResults();
            $stats['published_courses'] = $db->table('courses')->where('instructor_id', $instructorId)->where('status', 'published')->countAllResults();
            $stats['pending_courses'] = $db->table('courses')->where('instructor_id', $instructorId)->where('status', 'pending')->countAllResults();
            
            // Get course performance with enrollment count and ratings
            $coursePerformance = $db->table('courses c')
                ->select('c.id, c.title, c.price,
                         COUNT(e.id) as enrollment_count,
                         COALESCE(AVG(cr.rating), 0) as avg_rating')
                ->where('c.instructor_id', $instructorId)
                ->where('c.status', 'published')
                ->join('enrollments e', 'e.course_id = c.id', 'left')
                ->join('course_reviews cr', 'cr.course_id = c.id', 'left')
                ->groupBy('c.id, c.title, c.price')
                ->orderBy('enrollment_count', 'DESC')
                ->limit(5)
                ->get()
                ->getResult();
                
            // Get recent reviews
            $recentReviews = $db->table('course_reviews cr')
                ->select('cr.*, c.title as course_title, u.name as student_name')
                ->join('courses c', 'c.id = cr.course_id')
                ->join('users u', 'u.id = cr.user_id')
                ->where('c.instructor_id', $instructorId)
                ->orderBy('cr.created_at', 'DESC')
                ->limit(5)
                ->get()
                ->getResult();
                
            // Calculate total stats
            $totalStats = $db->table('courses c')
                ->select('COUNT(DISTINCT e.user_id) as total_students,
                         COALESCE(SUM(p.amount), 0) as total_revenue,
                         COALESCE(AVG(cr.rating), 0) as average_rating')
                ->where('c.instructor_id', $instructorId)
                ->where('c.status', 'published')
                ->join('enrollments e', 'e.course_id = c.id', 'left')
                ->join('payments p', 'p.course_id = c.id AND p.payment_status = "completed"', 'left')
                ->join('course_reviews cr', 'cr.course_id = c.id', 'left')
                ->get()
                ->getRow();
                
            if ($totalStats) {
                $stats['total_students'] = $totalStats->total_students ?? 0;
                $stats['total_revenue'] = $totalStats->total_revenue ?? 0;
                $stats['average_rating'] = $totalStats->average_rating ?? 0;
            }
            
            // Generate sample data for charts (last 6 months)
            $revenueData = [];
            $enrollmentData = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = date('Y-m', strtotime("-$i months"));
                $revenueData[] = [
                    'month' => date('M Y', strtotime($month . '-01')),
                    'amount' => rand(100, 1000) // Sample data
                ];
                $enrollmentData[] = [
                    'month' => date('M Y', strtotime($month . '-01')),
                    'count' => rand(5, 50) // Sample data
                ];
            }
                
        } catch (\Exception $e) {
            log_message('error', 'Instructor analytics error: ' . $e->getMessage());
        }
        
        return $this->render('instructor/analytics', [
            'title' => 'Analytics',
            'currentUser' => $currentUser,
            'stats' => $stats,
            'revenueData' => $revenueData,
            'enrollmentData' => $enrollmentData,
            'coursePerformance' => $coursePerformance,
            'recentReviews' => $recentReviews
        ]);
    }

    public function earnings()
    {
        $this->requireRole('instructor');
        
        // Get current user info
        $currentUser = $this->getCurrentUser();
        
        // Provide fallback data to avoid database errors
        $stats = [
            'total_revenue' => 0,
            'monthly_revenue' => 0,
            'pending_revenue' => 0,
            'total_students' => 0
        ];
        
        $revenueData = [];
        $topEarningCourses = [];
        $recentTransactions = [];
        
        // Try to get earnings data without complex joins
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Get courses with enrollment count and revenue
            $topEarningCourses = $db->table('courses c')
                ->select('c.id, c.title, c.price, 
                         COUNT(e.id) as enrollment_count,
                         COALESCE(SUM(p.amount), 0) as revenue')
                ->where('c.instructor_id', $instructorId)
                ->where('c.status', 'published')
                ->join('enrollments e', 'e.course_id = c.id', 'left')
                ->join('payments p', 'p.course_id = c.id AND p.payment_status = "completed"', 'left')
                ->groupBy('c.id, c.title, c.price')
                ->orderBy('revenue', 'DESC')
                ->limit(5)
                ->get()
                ->getResult();
                
            // Get recent transactions
            $recentTransactions = $db->table('payments p')
                ->select('p.*, c.title as course_title, u.name as student_name')
                ->join('courses c', 'c.id = p.course_id')
                ->join('users u', 'u.id = p.user_id')
                ->where('c.instructor_id', $instructorId)
                ->where('p.payment_status', 'completed')
                ->orderBy('p.created_at', 'DESC')
                ->limit(10)
                ->get()
                ->getResult();
                
            // Calculate total stats
            $totalStats = $db->table('courses c')
                ->select('COUNT(DISTINCT e.user_id) as total_students,
                         COALESCE(SUM(p.amount), 0) as total_revenue')
                ->where('c.instructor_id', $instructorId)
                ->where('c.status', 'published')
                ->join('enrollments e', 'e.course_id = c.id', 'left')
                ->join('payments p', 'p.course_id = c.id AND p.payment_status = "completed"', 'left')
                ->get()
                ->getRow();
                
            if ($totalStats) {
                $stats['total_revenue'] = $totalStats->total_revenue ?? 0;
                $stats['total_students'] = $totalStats->total_students ?? 0;
            }
            
            // Generate sample revenue data for chart (last 6 months)
            $revenueData = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = date('Y-m', strtotime("-$i months"));
                $revenueData[] = [
                    'month' => date('M Y', strtotime($month . '-01')),
                    'amount' => rand(100, 1000) // Sample data
                ];
            }
                
        } catch (\Exception $e) {
            log_message('error', 'Instructor earnings error: ' . $e->getMessage());
        }
        
        return $this->render('instructor/earnings', [
            'title' => 'Earnings',
            'currentUser' => $currentUser,
            'stats' => $stats,
            'revenueData' => $revenueData,
            'topEarningCourses' => $topEarningCourses,
            'recentTransactions' => $recentTransactions
        ]);
    }
    
    public function publicProfile($id)
    {
        try {
            $db = \Config\Database::connect();
            
            // Simple test - just check if users table exists
            try {
                $test = $db->table('users')->limit(1)->get()->getResult();
                $tableExists = true;
            } catch (\Exception $e) {
                $tableExists = false;
                log_message('error', 'Users table does not exist: ' . $e->getMessage());
            }
            
            if (!$tableExists) {
                return "Database tables not set up. Please run migrations first.";
            }
            
            // Get instructor with profile data
            $instructor = $db->table('users')
                ->where('id', $id)
                ->where('role', 'instructor')
                ->get()
                ->getRow();
                
            if (!$instructor) {
                // Check if user exists but is not an instructor
                $user = $db->table('users')->where('id', $id)->get()->getRow();
                if ($user) {
                    return redirect()->to('/')->with('error', 'User is not an instructor');
                } else {
                    return redirect()->to('/')->with('error', 'User not found');
                }
            }
        
            // Get instructor statistics (with error handling)
            $stats = [
                'total_courses' => 0,
                'published_courses' => 0,
                'total_students' => 0,
                'total_revenue' => 0,
                'avg_rating' => 0,
                'completion_rate' => 0
            ];
            
            try {
                $stats = $this->getInstructorStats($db, $id);
            } catch (\Exception $e) {
                log_message('error', 'Error getting instructor stats: ' . $e->getMessage());
            }
            
            // Get published courses (with error handling)
            $courses = [];
            try {
                $courses = $db->table('courses c')
                    ->select('c.*, cat.name as category_name, COUNT(e.id) as enrollment_count')
                    ->join('categories cat', 'cat.id = c.category_id', 'left')
                    ->join('enrollments e', 'e.course_id = c.id', 'left')
                    ->where('c.instructor_id', $id)
                    ->where('c.status', 'published')
                    ->groupBy('c.id')
                    ->orderBy('c.created_at', 'DESC')
                    ->get()
                    ->getResult();
            } catch (\Exception $e) {
                log_message('error', 'Error getting courses: ' . $e->getMessage());
            }
                
            // Get recent reviews (with error handling)
            $reviews = [];
            try {
                $reviews = $db->table('course_reviews r')
                    ->select('r.*, u.name as student_name, c.title as course_title')
                    ->join('users u', 'u.id = r.user_id')
                    ->join('courses c', 'c.id = r.course_id')
                    ->where('c.instructor_id', $id)
                    ->orderBy('r.created_at', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResult();
            } catch (\Exception $e) {
                log_message('error', 'Error getting reviews: ' . $e->getMessage());
            }
            
            return $this->render('instructor/public-profile', [
                'title' => $instructor->name . ' - Instructor Profile',
                'instructor' => $instructor,
                'stats' => $stats,
                'courses' => $courses,
                'reviews' => $reviews
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in publicProfile: ' . $e->getMessage());
            return redirect()->to('/')->with('error', 'An error occurred while loading the instructor profile');
        }
    }
    
    private function getInstructorStats($db, $instructorId)
    {
        // Get total courses
        $totalCourses = 0;
        try {
            $totalCourses = $db->table('courses')
                ->where('instructor_id', $instructorId)
                ->countAllResults();
        } catch (\Exception $e) {
            log_message('error', 'Error getting total courses: ' . $e->getMessage());
        }
            
        // Get published courses
        $publishedCourses = 0;
        try {
            $publishedCourses = $db->table('courses')
                ->where('instructor_id', $instructorId)
                ->where('status', 'published')
                ->countAllResults();
        } catch (\Exception $e) {
            log_message('error', 'Error getting published courses: ' . $e->getMessage());
        }
            
        // Get total students
        $totalStudents = 0;
        try {
            $totalStudents = $db->table('enrollments e')
                ->select('DISTINCT e.user_id')
                ->join('courses c', 'c.id = e.course_id')
                ->where('c.instructor_id', $instructorId)
                ->where('e.status', 'active')
                ->countAllResults();
        } catch (\Exception $e) {
            log_message('error', 'Error getting total students: ' . $e->getMessage());
        }
            
        // Get total revenue
        $totalRevenue = 0;
        try {
            $totalRevenue = $db->table('payments p')
                ->join('courses c', 'c.id = p.course_id')
                ->where('c.instructor_id', $instructorId)
                ->where('p.payment_status', 'completed')
                ->selectSum('p.amount')
                ->get()->getRow()->amount ?? 0;
        } catch (\Exception $e) {
            log_message('error', 'Error getting total revenue: ' . $e->getMessage());
        }
            
        // Get average rating
        $avgRating = 0;
        try {
            $avgRating = $db->table('course_reviews r')
                ->join('courses c', 'c.id = r.course_id')
                ->where('c.instructor_id', $instructorId)
                ->selectAvg('r.rating')
                ->get()->getRow()->rating ?? 0;
        } catch (\Exception $e) {
            log_message('error', 'Error getting average rating: ' . $e->getMessage());
        }
            
        // Get completion rate (simplified - could be enhanced)
        $completionRate = 85; // Placeholder - would need more complex logic
            
        return [
            'total_courses' => $totalCourses,
            'published_courses' => $publishedCourses,
            'total_students' => $totalStudents,
            'total_revenue' => $totalRevenue,
            'avg_rating' => round($avgRating, 1),
            'completion_rate' => $completionRate
        ];
    }

    /**
     * Generate a unique slug from title
     */
    private function generateUniqueSlug($title)
    {
        $db = \Config\Database::connect();
        
        // Create base slug from title
        $baseSlug = url_title($title, '-', true);
        $slug = $baseSlug;
        $counter = 1;
        
        // Check if slug exists and generate unique one
        while ($db->table('courses')->where('slug', $slug)->countAllResults() > 0) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
} 