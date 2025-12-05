<?php

namespace App\Controllers;

class Student extends BaseController
{
    public function profile()
    {
        // Temporarily disabled role requirement for testing
        // $this->requireRole('student');
        
        $user = $this->getCurrentUser();
        
        return $this->render('student/profile', [
            'title' => 'My Profile',
            'user' => $user
        ]);
    }

    public function updateProfile()
    {
        // Temporarily disabled role requirement for testing
        // $this->requireRole('student');
        
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $bio = $this->request->getPost('bio');
        
        // Validation
        if (empty($name) || empty($email)) {
            return redirect()->back()->with('error', 'Name and email are required');
        }
        
        // For now, just return success message since we're using dummy data
        return redirect()->back()->with('success', 'Profile updated successfully');
    }

    public function myCourses()
    {
        $this->requireAuth();
        $this->requireRole('student');
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        
        // Get enrolled courses with instructor names
        $courses = $db->table('enrollments e')
            ->select('c.*, u.name as instructor_name')
            ->join('courses c', 'c.id = e.course_id')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('e.user_id', $userId)
            ->where('e.status', 'active')
            ->where('c.status', 'published')
            ->orderBy('e.enrolled_at', 'DESC')
            ->get()
            ->getResult();
        
        // Calculate progress for each course
        foreach ($courses as $course) {
            // Fix thumbnail URLs
            if (!empty($course->thumbnail) && !str_starts_with($course->thumbnail, 'http')) {
                $course->thumbnail = base_url('uploads/' . $course->thumbnail);
            }
            
            // Calculate progress
            $totalLessons = $db->table('lessons')
                ->where('course_id', $course->id)
                ->countAllResults();
                
            $completedLessons = $db->table('user_progress up')
                ->join('lessons l', 'l.id = up.lesson_id')
                ->where('up.user_id', $userId)
                ->where('l.course_id', $course->id)
                ->where('up.progress_percent', 100)
                ->countAllResults();
                
            $course->progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
        }
        
        return $this->render('student/my-courses', [
            'title' => 'My Courses',
            'courses' => $courses
        ]);
    }

    public function certificates()
    {
        $this->requireRole('student');
        
        // Temporary: Use dummy data
        $certificates = [
            (object)[
                'id' => 1,
                'course_title' => 'Complete Web Development Bootcamp',
                'issued_date' => date('Y-m-d'),
                'certificate_url' => '#'
            ]
        ];
        
        return $this->render('student/certificates', [
            'title' => 'My Certificates',
            'certificates' => $certificates
        ]);
    }
    
    public function course($courseId)
    {
        $this->requireAuth();
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        
        // Get course details
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('c.id', $courseId)
            ->where('c.status', 'published')
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/student/my-courses')->with('error', 'Course not found or not available');
        }
        
        // Check if user is enrolled
        $enrollment = $db->table('enrollments')
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->get()
            ->getRow();
            
        if (!$enrollment) {
            return redirect()->to('/payment/course/' . $courseId)->with('error', 'You need to enroll in this course first');
        }
        
        // Get course lessons
        $lessons = $db->table('lessons')
            ->where('course_id', $courseId)
            ->orderBy('lesson_order', 'ASC')
            ->get()
            ->getResult();
        
        // Get user progress
        $progress = $db->table('user_progress')
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->get()
            ->getResult();
        
        // Calculate progress percentage
        $totalLessons = count($lessons);
        $completedLessons = count($progress);
        $progressPercentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
        
        return $this->render('student/course', [
            'title' => $course->title,
            'course' => $course,
            'lessons' => $lessons,
            'progress' => $progress,
            'progressPercentage' => $progressPercentage,
            'enrollment' => $enrollment
        ]);
    }
    
    public function lesson($lessonId)
    {
        $this->requireAuth();
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        
        // Get lesson details with course info for sharing
        $lesson = $db->table('lessons l')
            ->select('l.*, c.title as course_title, c.description as course_description, c.slug as course_slug, c.price as course_price, c.id as course_id, u.name as instructor_name')
            ->join('courses c', 'c.id = l.course_id')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('l.id', $lessonId)
            ->get()
            ->getRow();
            
        if (!$lesson) {
            return redirect()->to('/student/my-courses')->with('error', 'Lesson not found');
        }
        
        // Check if user is enrolled in the course
        $enrollment = $db->table('enrollments')
            ->where('user_id', $userId)
            ->where('course_id', $lesson->course_id)
            ->where('status', 'active')
            ->get()
            ->getRow();
            
        if (!$enrollment) {
            return redirect()->to('/payment/course/' . $lesson->course_id)->with('error', 'You need to enroll in this course first');
        }
        
        // Get streaming URL for video if available
        if (!empty($lesson->video_pcloud_file_id)) {
            $videoStorageManager = new \App\Services\VideoStorageManager();
            $lesson->video_url = $videoStorageManager->getStreamingUrl($lesson->video_pcloud_file_id, $lesson->video_mega_path);
        }
        
        // Get course sections with lessons
        $sections = $db->table('course_sections cs')
            ->select('cs.*, COUNT(l.id) as lesson_count')
            ->join('lessons l', 'l.section_id = cs.id', 'left')
            ->where('cs.course_id', $lesson->course_id)
            ->groupBy('cs.id')
            ->orderBy('cs.section_order', 'ASC')
            ->get()
            ->getResult();
        
        // Get all lessons for the course with section info
        $allLessons = $db->table('lessons l')
            ->select('l.*, cs.title as section_title, cs.id as section_id')
            ->join('course_sections cs', 'cs.id = l.section_id', 'left')
            ->where('l.course_id', $lesson->course_id)
            ->orderBy('cs.section_order', 'ASC')
            ->orderBy('l.lesson_order', 'ASC')
            ->get()
            ->getResult();
        
        // Get user progress for all lessons
        $userProgress = $db->table('user_progress')
            ->where('user_id', $userId)
            ->where('course_id', $lesson->course_id)
            ->get()
            ->getResult();
        
        // Create progress lookup
        $progressLookup = [];
        foreach ($userProgress as $progress) {
            $progressLookup[$progress->lesson_id] = $progress->progress_percent;
        }
        
        // Get next and previous lessons
        $nextLesson = $db->table('lessons')
            ->where('course_id', $lesson->course_id)
            ->where('lesson_order', $lesson->lesson_order + 1)
            ->get()
            ->getRow();
            
        $prevLesson = $db->table('lessons')
            ->where('course_id', $lesson->course_id)
            ->where('lesson_order', $lesson->lesson_order - 1)
            ->get()
            ->getRow();
        
        return $this->render('student/lesson', [
            'title' => $lesson->title,
            'lesson' => $lesson,
            'nextLesson' => $nextLesson,
            'prevLesson' => $prevLesson,
            'sections' => $sections,
            'allLessons' => $allLessons,
            'progressLookup' => $progressLookup
        ]);
    }
    
    public function updateProgress()
    {
        $this->requireAuth();
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        $lessonId = $this->request->getPost('lesson_id');
        $courseId = $this->request->getPost('course_id');
        $status = $this->request->getPost('status'); // 'started', 'completed'
        
        // Check if progress already exists
        $existingProgress = $db->table('user_progress')
            ->where('user_id', $userId)
            ->where('lesson_id', $lessonId)
            ->get()
            ->getRow();
        
        if ($existingProgress) {
            // Update existing progress
            $db->table('user_progress')
                ->where('id', $existingProgress->id)
                ->update([
                    'status' => $status,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        } else {
            // Create new progress
            $db->table('user_progress')->insert([
                'user_id' => $userId,
                'course_id' => $courseId,
                'lesson_id' => $lessonId,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        return $this->response->setJSON(['success' => true]);
    }
} 