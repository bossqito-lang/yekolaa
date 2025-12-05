<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Analytics extends BaseController
{
    public function index()
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        // Get comprehensive analytics data
        $platformStats = $this->getPlatformStats($db);
        $revenueAnalytics = $this->getRevenueAnalytics($db);
        $userAnalytics = $this->getUserAnalytics($db);
        $courseAnalytics = $this->getCourseAnalytics($db);
        $enrollmentAnalytics = $this->getEnrollmentAnalytics($db);
        $topPerformers = $this->getTopPerformers($db);
        $geographicData = $this->getGeographicData($db);
        
        return $this->render('admin/analytics/index', [
            'title' => 'Platform Analytics',
            'platformStats' => $platformStats,
            'revenueAnalytics' => $revenueAnalytics,
            'userAnalytics' => $userAnalytics,
            'courseAnalytics' => $courseAnalytics,
            'enrollmentAnalytics' => $enrollmentAnalytics,
            'topPerformers' => $topPerformers,
            'geographicData' => $geographicData
        ]);
    }
    
    private function getPlatformStats($db)
    {
        // User statistics
        $totalUsers = $db->table('users')->countAllResults();
        $activeUsers = $db->table('users')->where('status', 'active')->countAllResults();
        $newUsersThisMonth = $db->table('users')
            ->where('created_at >=', date('Y-m-01'))
            ->countAllResults();
        
        // Course statistics
        $totalCourses = $db->table('courses')->countAllResults();
        $publishedCourses = $db->table('courses')->where('status', 'published')->countAllResults();
        $pendingCourses = $db->table('courses')->where('status', 'pending')->countAllResults();
        
        // Enrollment statistics
        $totalEnrollments = $db->table('enrollments')->countAllResults();
        $activeEnrollments = $db->table('enrollments')->where('status', 'active')->countAllResults();
        $completionRate = $db->table('enrollments')
            ->where('status', 'completed')
            ->countAllResults() / max($totalEnrollments, 1) * 100;
        
        // Revenue statistics
        $totalRevenue = $db->table('payments')->selectSum('amount')->get()->getRow()->amount ?? 0;
        $monthlyRevenue = $db->table('payments')
            ->selectSum('amount')
            ->where('created_at >=', date('Y-m-01'))
            ->get()->getRow()->amount ?? 0;
        
        return [
            'users' => [
                'total' => $totalUsers,
                'active' => $activeUsers,
                'new_this_month' => $newUsersThisMonth,
                'growth_rate' => $this->calculateGrowthRate($db, 'users')
            ],
            'courses' => [
                'total' => $totalCourses,
                'published' => $publishedCourses,
                'pending' => $pendingCourses,
                'approval_rate' => $publishedCourses / max($totalCourses, 1) * 100
            ],
            'enrollments' => [
                'total' => $totalEnrollments,
                'active' => $activeEnrollments,
                'completion_rate' => round($completionRate, 1)
            ],
            'revenue' => [
                'total' => $totalRevenue,
                'monthly' => $monthlyRevenue,
                'growth_rate' => $this->calculateRevenueGrowthRate($db)
            ]
        ];
    }
    
    private function getRevenueAnalytics($db)
    {
        // Monthly revenue for last 12 months
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $amount = $db->table('payments')
                ->selectSum('amount')
                ->where('payment_status', 'completed')
                ->like('created_at', $month)
                ->get()->getRow()->amount ?? 0;
            
            $monthlyRevenue[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'amount' => $amount
            ];
        }
        
        // Revenue by category
        $revenueByCategory = $db->table('payments p')
            ->select('cat.name as category, SUM(p.amount) as total_revenue')
            ->join('courses c', 'c.id = p.course_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('p.payment_status', 'completed')
            ->groupBy('cat.id')
            ->orderBy('total_revenue', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
        
        return [
            'monthly' => $monthlyRevenue,
            'by_category' => $revenueByCategory
        ];
    }
    
    private function getUserAnalytics($db)
    {
        // User growth over time
        $userGrowth = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $count = $db->table('users')
                ->like('created_at', $month)
                ->countAllResults();
            
            $userGrowth[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'users' => $count
            ];
        }
        
        // Users by role
        $usersByRole = $db->table('users')
            ->select('role, COUNT(*) as count')
            ->groupBy('role')
            ->get()
            ->getResult();
        
        // User activity
        $activeUsers = $db->table('users')
            ->where('status', 'active')
            ->countAllResults();
        $inactiveUsers = $db->table('users')
            ->where('status', 'inactive')
            ->countAllResults();
        
        return [
            'growth' => $userGrowth,
            'by_role' => $usersByRole,
            'activity' => [
                'active' => $activeUsers,
                'inactive' => $inactiveUsers
            ]
        ];
    }
    
    private function getCourseAnalytics($db)
    {
        // Course creation over time
        $courseGrowth = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $count = $db->table('courses')
                ->like('created_at', $month)
                ->countAllResults();
            
            $courseGrowth[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'courses' => $count
            ];
        }
        
        // Courses by status
        $coursesByStatus = $db->table('courses')
            ->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->getResult();
        
        // Courses by category
        $coursesByCategory = $db->table('courses c')
            ->select('cat.name as category, COUNT(*) as count')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->groupBy('cat.id')
            ->orderBy('count', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
        
        return [
            'growth' => $courseGrowth,
            'by_status' => $coursesByStatus,
            'by_category' => $coursesByCategory
        ];
    }
    
    private function getEnrollmentAnalytics($db)
    {
        // Enrollment trends
        $enrollmentTrends = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $count = $db->table('enrollments')
                ->like('enrolled_at', $month)
                ->countAllResults();
            
            $enrollmentTrends[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'enrollments' => $count
            ];
        }
        
        // Enrollment completion rates
        $completionRates = $db->table('enrollments')
            ->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->getResult();
        
        return [
            'trends' => $enrollmentTrends,
            'completion_rates' => $completionRates
        ];
    }
    
    private function getTopPerformers($db)
    {
        // Top instructors by revenue
        $topInstructors = $db->table('payments p')
            ->select('u.name as instructor_name, SUM(p.amount) as total_revenue, COUNT(DISTINCT c.id) as course_count')
            ->join('courses c', 'c.id = p.course_id')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('p.payment_status', 'completed')
            ->groupBy('c.instructor_id')
            ->orderBy('total_revenue', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
        
        // Top courses by enrollment
        $topCourses = $db->table('courses c')
            ->select('c.title, u.name as instructor_name, COUNT(e.id) as enrollment_count, c.price')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('enrollments e', 'e.course_id = c.id', 'left')
            ->where('c.status', 'published')
            ->groupBy('c.id')
            ->orderBy('enrollment_count', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();
        
        return [
            'instructors' => $topInstructors,
            'courses' => $topCourses
        ];
    }
    
    private function getGeographicData($db)
    {
        // This would require adding location data to users table
        // For now, return dummy data
        return [
            'top_countries' => [
                ['country' => 'United States', 'users' => 45],
                ['country' => 'United Kingdom', 'users' => 23],
                ['country' => 'Canada', 'users' => 18],
                ['country' => 'Australia', 'users' => 12],
                ['country' => 'Germany', 'users' => 8]
            ]
        ];
    }
    
    private function calculateGrowthRate($db, $table)
    {
        $currentMonth = $db->table($table)
            ->where('created_at >=', date('Y-m-01'))
            ->countAllResults();
        
        $lastMonth = $db->table($table)
            ->where('created_at >=', date('Y-m-01', strtotime('-1 month')))
            ->where('created_at <', date('Y-m-01'))
            ->countAllResults();
        
        if ($lastMonth == 0) return 0;
        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1);
    }
    
    private function calculateRevenueGrowthRate($db)
    {
        $currentMonth = $db->table('payments')
            ->selectSum('amount')
            ->where('payment_status', 'completed')
            ->where('created_at >=', date('Y-m-01'))
            ->get()->getRow()->amount ?? 0;
        
        $lastMonth = $db->table('payments')
            ->selectSum('amount')
            ->where('payment_status', 'completed')
            ->where('created_at >=', date('Y-m-01', strtotime('-1 month')))
            ->where('created_at <', date('Y-m-01'))
            ->get()->getRow()->amount ?? 0;
        
        if ($lastMonth == 0) return 0;
        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1);
    }
} 