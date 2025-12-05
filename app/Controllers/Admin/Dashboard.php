<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        // Get comprehensive statistics
        $stats = $this->getPlatformStats($db);
        
        // Get recent activities
        $recentUsers = $this->getRecentUsers($db);
        $recentCourses = $this->getRecentCourses($db);
        $pendingCourses = $this->getPendingCourses($db);
        $recentEnrollments = $this->getRecentEnrollments($db);
        
        // Get revenue analytics
        $revenueData = $this->getRevenueAnalytics($db);
        
        // Get course performance
        $topCourses = $this->getTopPerformingCourses($db);
        
        // Get user growth
        $userGrowth = $this->getUserGrowthData($db);
        
        return $this->render('admin/dashboard/index', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentCourses' => $recentCourses,
            'pendingCourses' => $pendingCourses,
            'recentEnrollments' => $recentEnrollments,
            'revenueData' => $revenueData,
            'topCourses' => $topCourses,
            'userGrowth' => $userGrowth
        ]);
    }
    
    private function getPlatformStats($db)
    {
        // Total users by role
        $totalStudents = $db->table('users')->where('role', 'student')->countAllResults();
        $totalInstructors = $db->table('users')->where('role', 'instructor')->countAllResults();
        $totalAdmins = $db->table('users')->where('role', 'admin')->countAllResults();
        
        // Course statistics
        $totalCourses = $db->table('courses')->countAllResults();
        $publishedCourses = $db->table('courses')->where('status', 'published')->countAllResults();
        $pendingCourses = $db->table('courses')->where('status', 'pending')->countAllResults();
        
        // Enrollment statistics
        $totalEnrollments = $db->table('enrollments')->countAllResults();
        $activeEnrollments = $db->table('enrollments')->where('status', 'active')->countAllResults();
        
        // Revenue (assuming we have a payments table)
        $totalRevenue = $db->table('payments')->where('payment_status', 'completed')->selectSum('amount')->get()->getRow()->amount ?? 0;
        $monthlyRevenue = $db->table('payments')
            ->selectSum('amount')
            ->where('payment_status', 'completed')
            ->where('created_at >=', date('Y-m-01'))
            ->get()->getRow()->amount ?? 0;
        
        return [
            'total_users' => $totalStudents + $totalInstructors + $totalAdmins,
            'total_students' => $totalStudents,
            'total_instructors' => $totalInstructors,
            'total_admins' => $totalAdmins,
            'total_courses' => $totalCourses,
            'published_courses' => $publishedCourses,
            'pending_courses' => $pendingCourses,
            'total_enrollments' => $totalEnrollments,
            'active_enrollments' => $activeEnrollments,
            'total_revenue' => $totalRevenue,
            'monthly_revenue' => $monthlyRevenue
        ];
    }
    
    private function getRecentUsers($db)
    {
        return $db->table('users')
            ->select('id, name, email, role, created_at')
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
    }
    
    private function getRecentCourses($db)
    {
        return $db->table('courses c')
            ->select('c.id, c.title, c.status, c.created_at, u.name as instructor_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->orderBy('c.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
    }
    
    private function getPendingCourses($db)
    {
        return $db->table('courses c')
            ->select('c.id, c.title, c.created_at, u.name as instructor_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('c.status', 'pending')
            ->orderBy('c.created_at', 'ASC')
            ->limit(5)
            ->get()
            ->getResult();
    }
    
    private function getRecentEnrollments($db)
    {
        return $db->table('enrollments e')
            ->select('e.id, e.enrolled_at as created_at, u.name as student_name, c.title as course_title')
            ->join('users u', 'u.id = e.user_id')
            ->join('courses c', 'c.id = e.course_id')
            ->orderBy('e.enrolled_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
    }
    
    private function getRevenueAnalytics($db)
    {
        // Get last 6 months revenue
        $revenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $amount = $db->table('payments')
                ->selectSum('amount')
                ->where('payment_status', 'completed')
                ->like('created_at', $month)
                ->get()->getRow()->amount ?? 0;
            
            $revenue[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'amount' => $amount
            ];
        }
        
        return $revenue;
    }
    
    private function getTopPerformingCourses($db)
    {
        return $db->table('courses c')
            ->select('c.id, c.title, c.price, u.name as instructor_name, COUNT(e.id) as enrollment_count')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('enrollments e', 'e.course_id = c.id', 'left')
            ->where('c.status', 'published')
            ->groupBy('c.id')
            ->orderBy('enrollment_count', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
    }
    
    private function getUserGrowthData($db)
    {
        // Get user growth for last 6 months
        $growth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $count = $db->table('users')
                ->like('created_at', $month)
                ->countAllResults();
            
            $growth[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'users' => $count
            ];
        }
        
        return $growth;
    }
} 