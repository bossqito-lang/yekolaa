<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to access your dashboard');
        }

        $user = $this->getCurrentUser();
        $role = $user->role;

        // Route to appropriate dashboard based on role
        switch ($role) {
            case 'admin':
                // Check if it's a QA Administrator
                if ($user->name === 'QA Administrator') {
                    return redirect()->to('/admin/quality-assurance');
                }
                // Check if it's a Legal Administrator
                if ($user->name === 'Legal Administrator') {
                    return redirect()->to('/admin/legal-compliance');
                }
                // Check if it's a Marketing Administrator
                if ($user->name === 'Marketing Administrator') {
                    return redirect()->to('/admin/marketing')->with('success', 'Welcome back, ' . $user->name . ' (Marketing)');
                }
                
                // Marketing Staff members
                $marketingStaffRoles = [
                    'Marketing Specialist',
                    'Email Marketing Specialist', 
                    'Social Media Specialist',
                    'Marketing Analyst',
                    'Promotional Specialist'
                ];
                
                if (in_array($user->name, $marketingStaffRoles)) {
                    return redirect()->to('/admin/marketing-staff')->with('success', 'Welcome back, ' . $user->name . ' (Marketing Staff)');
                }
                // For other admin types, redirect to admin dashboard
                return redirect()->to('/admin/dashboard');
            case 'instructor':
                return redirect()->to('/instructor/dashboard');
            case 'student':
                return redirect()->to('/student/dashboard');
            default:
                return redirect()->to('/')->with('error', 'Invalid user role');
        }
    }

    public function student()
    {
        $this->requireRole('student');
        
        // Get current user info
        $currentUser = $this->getCurrentUser();
        
        // Temporary: Use dummy data to test if the view system works
        $stats = [
            'enrolled_courses' => 3,
            'completed_courses' => 1,
            'total_lessons_watched' => 15,
            'certificates_earned' => 1
        ];

        $recentEnrollments = [
            (object)[
                'id' => 1,
                'course_id' => 1,
                'course_title' => 'Complete Web Development Bootcamp',
                'thumbnail' => 'https://via.placeholder.com/300x200/667eea/ffffff?text=Web+Development',
                'instructor_name' => 'John Doe',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];

        $recommendedCourses = [
            (object)[
                'id' => 1,
                'title' => 'Advanced JavaScript Course',
                'instructor_name' => 'Jane Smith',
                'enrollment_count' => 150,
                'thumbnail' => 'https://via.placeholder.com/300x200/28a745/ffffff?text=JavaScript'
            ]
        ];

        return $this->render('dashboard/student', [
            'title' => 'Student Dashboard',
            'currentUser' => $currentUser,
            'stats' => $stats,
            'recentEnrollments' => $recentEnrollments,
            'recommendedCourses' => $recommendedCourses
        ]);
    }

    public function instructor()
    {
        $this->requireRole('instructor');
        
        // Get current user info
        $currentUser = $this->getCurrentUser();
        
        // Ensure we have a valid user object
        if (!$currentUser) {
            return redirect()->to('/auth/login')->with('error', 'Please login to access your dashboard');
        }
        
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
        
        $recentCourses = [];
        $recentEnrollments = [];
        $recentReviews = [];
        $revenueData = [];
        $enrollmentData = [];
        $coursePerformance = [];
        
        // Try to get basic data without complex joins
        try {
            $db = \Config\Database::connect();
            $instructorId = $currentUser->id ?? session()->get('user_id') ?? 1;
            
            // Simple course count
            $stats['total_courses'] = $db->table('courses')->where('instructor_id', $instructorId)->countAllResults();
            
            // Simple recent courses
            $recentCourses = $db->table('courses')
                ->select('id, title, status, created_at, price')
                ->where('instructor_id', $instructorId)
                ->orderBy('created_at', 'DESC')
                ->limit(5)
                ->get()
                ->getResult();
                
        } catch (\Exception $e) {
            log_message('error', 'Instructor dashboard error: ' . $e->getMessage());
        }
        
        return $this->render('dashboard/instructor', [
            'title' => 'Instructor Dashboard',
            'currentUser' => $currentUser,
            'stats' => $stats,
            'recentCourses' => $recentCourses,
            'recentEnrollments' => $recentEnrollments,
            'recentReviews' => $recentReviews,
            'revenueData' => $revenueData,
            'enrollmentData' => $enrollmentData,
            'coursePerformance' => $coursePerformance
        ]);
    }
    
    private function getInstructorStats($db, $instructorId)
    {
        try {
            // Course statistics
            $totalCourses = $db->table('courses')->where('instructor_id', $instructorId)->countAllResults();
            $publishedCourses = $db->table('courses')->where('instructor_id', $instructorId)->where('status', 'published')->countAllResults();
            $pendingCourses = $db->table('courses')->where('instructor_id', $instructorId)->where('status', 'pending')->countAllResults();
            
            // Student statistics
            $totalStudents = $db->table('enrollments e')
                ->join('courses c', 'c.id = e.course_id')
                ->where('c.instructor_id', $instructorId)
                ->where('e.status', 'active')
                ->distinct()
                ->countAllResults('e.user_id');
            
            // Revenue statistics
            $totalRevenue = $db->table('payments p')
                ->join('courses c', 'c.id = p.course_id')
                ->where('c.instructor_id', $instructorId)
                ->where('p.payment_status', 'completed')
                ->selectSum('p.amount')
                ->get()->getRow()->amount ?? 0;
            
            $monthlyRevenue = $db->table('payments p')
                ->join('courses c', 'c.id = p.course_id')
                ->where('c.instructor_id', $instructorId)
                ->where('p.payment_status', 'completed')
                ->where('p.created_at >=', date('Y-m-01'))
                ->selectSum('p.amount')
                ->get()->getRow()->amount ?? 0;
            
            // Rating statistics
            $averageRating = $db->table('course_reviews r')
                ->join('courses c', 'c.id = r.course_id')
                ->where('c.instructor_id', $instructorId)
                ->selectAvg('r.rating')
                ->get()->getRow()->rating ?? 0;
            
            return [
                'total_courses' => $totalCourses,
                'published_courses' => $publishedCourses,
                'pending_courses' => $pendingCourses,
                'total_students' => $totalStudents,
                'total_revenue' => $totalRevenue,
                'monthly_revenue' => $monthlyRevenue,
                'average_rating' => round($averageRating, 1)
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error in getInstructorStats: ' . $e->getMessage());
            return [
                'total_courses' => 0,
                'published_courses' => 0,
                'pending_courses' => 0,
                'total_students' => 0,
                'total_revenue' => 0,
                'monthly_revenue' => 0,
                'average_rating' => 0
            ];
        }
    }
    
    private function getInstructorRecentCourses($db, $instructorId)
    {
        try {
            return $db->table('courses')
                ->select('id, title, status, created_at, price')
                ->where('instructor_id', $instructorId)
                ->orderBy('created_at', 'DESC')
                ->limit(5)
                ->get()
                ->getResult();
        } catch (\Exception $e) {
            log_message('error', 'Error in getInstructorRecentCourses: ' . $e->getMessage());
            return [];
        }
    }
    
    private function getInstructorRecentEnrollments($db, $instructorId)
    {
        try {
            return $db->table('enrollments e')
                ->select('e.id, e.enrolled_at as created_at, u.name as student_name, c.title as course_title')
                ->join('courses c', 'c.id = e.course_id')
                ->join('users u', 'u.id = e.user_id')
                ->where('c.instructor_id', $instructorId)
                ->where('e.status', 'active')
                ->orderBy('e.enrolled_at', 'DESC')
                ->limit(10)
                ->get()
                ->getResult();
        } catch (\Exception $e) {
            log_message('error', 'Error in getInstructorRecentEnrollments: ' . $e->getMessage());
            return [];
        }
    }
    
    private function getInstructorRecentReviews($db, $instructorId)
    {
        try {
            return $db->table('course_reviews r')
                ->select('r.id, r.rating, r.comment, r.created_at, u.name as student_name, c.title as course_title')
                ->join('courses c', 'c.id = r.course_id')
                ->join('users u', 'u.id = r.user_id')
                ->where('c.instructor_id', $instructorId)
                ->orderBy('r.created_at', 'DESC')
                ->limit(5)
                ->get()
                ->getResult();
        } catch (\Exception $e) {
            log_message('error', 'Error in getInstructorRecentReviews: ' . $e->getMessage());
            return [];
        }
    }
    
    private function getInstructorRevenueData($db, $instructorId)
    {
        // Get last 6 months revenue
        $revenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $amount = $db->table('payments p')
                ->join('courses c', 'c.id = p.course_id')
                ->where('c.instructor_id', $instructorId)
                ->where('p.payment_status', 'completed')
                ->like('p.created_at', $month)
                ->selectSum('p.amount')
                ->get()->getRow()->amount ?? 0;
            
            $revenue[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'amount' => $amount
            ];
        }
        
        return $revenue;
    }
    
    private function getInstructorEnrollmentData($db, $instructorId)
    {
        // Get last 6 months enrollments
        $enrollments = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $count = $db->table('enrollments e')
                ->join('courses c', 'c.id = e.course_id')
                ->where('c.instructor_id', $instructorId)
                ->where('e.status', 'active')
                ->like('e.enrolled_at', $month)
                ->countAllResults();
            
            $enrollments[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'count' => $count
            ];
        }
        
        return $enrollments;
    }
    
    private function getInstructorCoursePerformance($db, $instructorId)
    {
        return $db->table('courses c')
            ->select('c.id, c.title, c.price, COUNT(e.id) as enrollment_count, AVG(r.rating) as avg_rating')
            ->join('enrollments e', 'e.course_id = c.id', 'left')
            ->join('course_reviews r', 'r.course_id = c.id', 'left')
            ->where('c.instructor_id', $instructorId)
            ->where('c.status', 'published')
            ->groupBy('c.id')
            ->orderBy('enrollment_count', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
    }

    public function admin()
    {
        $this->requireRole('admin');
        
        $db = \Config\Database::connect();
        
        // Get real statistics
        $stats = [
            'total_users' => $db->table('users')->countAllResults(),
            'total_courses' => $db->table('courses')->countAllResults(),
            'total_enrollments' => $db->table('enrollments')->countAllResults(),
            'total_revenue' => $db->table('payments')->where('payment_status', 'completed')->selectSum('amount')->get()->getRow()->amount ?? 0
        ];

        // Get recent users
        $recentUsers = $db->table('users')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();

        // Get recent courses
        $recentCourses = $db->table('courses c')
            ->select('c.*, u.name as instructor_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->orderBy('c.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();

        return $this->render('dashboard/admin', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentCourses' => $recentCourses
        ]);
    }
} 