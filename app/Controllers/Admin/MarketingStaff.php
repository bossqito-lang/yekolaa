<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class MarketingStaff extends BaseController
{
    public function __construct()
    {
        $this->requireMarketingStaffAccess();
    }

    /**
     * Marketing Staff Dashboard
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $currentUserId = session()->get('user_id');
        
        // Get current user's role and permissions
        $currentUser = $db->table('admin_hierarchy ah')
            ->select('ah.*, ar.name as role_name, ar.permissions')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentUserId)
            ->get()
            ->getRow();
        
        if (!$currentUser) {
            return redirect()->to('/')->with('error', 'Access denied');
        }
        
        $permissions = json_decode($currentUser->permissions, true);
        
        // Get marketing statistics based on permissions
        $stats = [];
        
        if (isset($permissions['marketing_campaigns']) && $permissions['marketing_campaigns']) {
            $stats['total_campaigns'] = $db->table('marketing_campaigns')->countAllResults();
            $stats['active_campaigns'] = $db->table('marketing_campaigns')->where('status', 'active')->countAllResults();
        }
        
        if (isset($permissions['email_marketing']) && $permissions['email_marketing']) {
            $stats['total_subscribers'] = $db->table('email_subscribers')->countAllResults();
            $stats['active_subscribers'] = $db->table('email_subscribers')->where('status', 'active')->countAllResults();
        }
        
        if (isset($permissions['marketing_analytics']) && $permissions['marketing_analytics']) {
            $stats['total_revenue'] = $db->table('enrollments')->where('payment_status', 'completed')->selectSum('amount_paid')->get()->getRow()->amount_paid ?? 0;
            $stats['total_enrollments'] = $db->table('enrollments')->countAllResults();
        }
        
        if (isset($permissions['promotional_offers']) && $permissions['promotional_offers']) {
            $stats['total_offers'] = $db->table('promotional_offers')->countAllResults();
            $stats['active_offers'] = $db->table('promotional_offers')->where('status', 'active')->countAllResults();
        }
        
        return $this->render('admin/marketing-staff/index', [
            'title' => 'Marketing Staff Dashboard',
            'currentUser' => $currentUser,
            'permissions' => $permissions,
            'stats' => $stats
        ]);
    }

    /**
     * Marketing Campaigns (if permitted)
     */
    public function campaigns()
    {
        $db = \Config\Database::connect();
        $currentUserId = session()->get('user_id');
        
        // Check permissions
        $permissions = $this->getUserPermissions($currentUserId);
        if (!isset($permissions['marketing_campaigns']) || !$permissions['marketing_campaigns']) {
            return redirect()->to('/admin/marketing-staff')->with('error', 'Access denied. You do not have permission to view campaigns.');
        }
        
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;
        
        $campaigns = $db->table('marketing_campaigns')
            ->orderBy('created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResult();
        
        $total = $db->table('marketing_campaigns')->countAllResults();
        
        return $this->render('admin/marketing-staff/campaigns', [
            'title' => 'Marketing Campaigns',
            'campaigns' => $campaigns,
            'total' => $total
        ]);
    }

    /**
     * Email Marketing (if permitted)
     */
    public function emailMarketing()
    {
        $db = \Config\Database::connect();
        $currentUserId = session()->get('user_id');
        
        // Check permissions
        $permissions = $this->getUserPermissions($currentUserId);
        if (!isset($permissions['email_marketing']) || !$permissions['email_marketing']) {
            return redirect()->to('/admin/marketing-staff')->with('error', 'Access denied. You do not have permission to access email marketing.');
        }
        
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;
        
        $subscribers = $db->table('email_subscribers')
            ->orderBy('created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResult();
        
        $total = $db->table('email_subscribers')->countAllResults();
        
        return $this->render('admin/marketing-staff/email-marketing', [
            'title' => 'Email Marketing',
            'subscribers' => $subscribers,
            'total' => $total
        ]);
    }

    /**
     * Marketing Analytics (if permitted)
     */
    public function analytics()
    {
        $db = \Config\Database::connect();
        $currentUserId = session()->get('user_id');
        
        // Check permissions
        $permissions = $this->getUserPermissions($currentUserId);
        if (!isset($permissions['marketing_analytics']) || !$permissions['marketing_analytics']) {
            return redirect()->to('/admin/marketing-staff')->with('error', 'Access denied. You do not have permission to view analytics.');
        }
        
        $period = $this->request->getGet('period') ?? '30';
        $startDate = date('Y-m-d', strtotime("-{$period} days"));
        
        // User acquisition metrics
        $userAcquisition = $db->table('users')
            ->select('DATE(created_at) as date, COUNT(*) as new_users')
            ->where('created_at >=', $startDate)
            ->groupBy('DATE(created_at)')
            ->orderBy('date', 'ASC')
            ->get()
            ->getResult();

        // Revenue metrics
        $revenueData = $db->table('enrollments')
            ->select('DATE(payment_date) as date, SUM(amount_paid) as revenue, COUNT(*) as transactions')
            ->where('payment_date >=', $startDate)
            ->where('payment_status', 'completed')
            ->groupBy('DATE(payment_date)')
            ->orderBy('date', 'ASC')
            ->get()
            ->getResult();

        // Course performance
        $coursePerformance = $db->table('courses c')
            ->select('c.title, COUNT(e.id) as enrollments, SUM(e.amount_paid) as revenue')
            ->join('enrollments e', 'e.course_id = c.id', 'left')
            ->where('e.payment_date >=', $startDate)
            ->groupBy('c.id')
            ->orderBy('revenue', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();

        // Conversion rates
        $conversionRates = [
            'signup_to_enrollment' => $this->calculateConversionRate('users', 'enrollments'),
            'enrollment_to_completion' => $this->calculateCompletionRate(),
            'free_to_paid' => $this->calculateFreeToPaidRate()
        ];

        return $this->render('admin/marketing-staff/analytics', [
            'title' => 'Marketing Analytics',
            'userAcquisition' => $userAcquisition,
            'revenueData' => $revenueData,
            'coursePerformance' => $coursePerformance,
            'conversionRates' => $conversionRates,
            'period' => $period
        ]);
    }

    /**
     * Promotional Offers (if permitted)
     */
    public function promotionalOffers()
    {
        $db = \Config\Database::connect();
        $currentUserId = session()->get('user_id');
        
        // Check permissions
        $permissions = $this->getUserPermissions($currentUserId);
        if (!isset($permissions['promotional_offers']) || !$permissions['promotional_offers']) {
            return redirect()->to('/admin/marketing-staff')->with('error', 'Access denied. You do not have permission to view promotional offers.');
        }
        
        $offers = $db->table('promotional_offers')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();

        return $this->render('admin/marketing-staff/promotional-offers', [
            'title' => 'Promotional Offers',
            'offers' => $offers
        ]);
    }

    /**
     * Require marketing staff access
     */
    protected function requireMarketingStaffAccess()
    {
        $this->requireAuth();
        
        if (!$this->hasRole('admin')) {
            return redirect()->to('/')->with('error', 'Access denied. Admin privileges required.');
        }

        // Get current user to check if it's a Marketing Staff member
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            return redirect()->to('/')->with('error', 'Access denied. User not found.');
        }

        $db = \Config\Database::connect();
        $userRole = $db->table('admin_hierarchy ah')
            ->select('ar.name as role_name')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentUser->id)
            ->get()
            ->getRow();

        if (!$userRole) {
            return redirect()->to('/')->with('error', 'Access denied. Admin role not found.');
        }

        // Check if user is a marketing staff member
        $marketingRoles = [
            'Marketing Administrator',
            'Marketing Specialist',
            'Email Marketing Specialist',
            'Social Media Specialist',
            'Marketing Analyst',
            'Promotional Specialist'
        ];

        if (!in_array($userRole->role_name, $marketingRoles)) {
            return redirect()->to('/admin/dashboard')->with('error', 'Access denied. Marketing staff privileges required.');
        }
    }

    /**
     * Get user permissions
     */
    private function getUserPermissions($userId)
    {
        $db = \Config\Database::connect();
        
        $userRole = $db->table('admin_hierarchy ah')
            ->select('ar.permissions')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $userId)
            ->get()
            ->getRow();
        
        if (!$userRole) {
            return [];
        }
        
        return json_decode($userRole->permissions, true) ?? [];
    }

    /**
     * Calculate conversion rate
     */
    private function calculateConversionRate($fromTable, $toTable)
    {
        $db = \Config\Database::connect();
        
        $fromCount = $db->table($fromTable)->countAllResults();
        $toCount = $db->table($toTable)->countAllResults();
        
        return $fromCount > 0 ? round(($toCount / $fromCount) * 100, 2) : 0;
    }

    /**
     * Calculate completion rate
     */
    private function calculateCompletionRate()
    {
        $db = \Config\Database::connect();
        
        $totalEnrollments = $db->table('enrollments')->countAllResults();
        $completedEnrollments = $db->table('enrollments')->where('status', 'completed')->countAllResults();
        
        return $totalEnrollments > 0 ? round(($completedEnrollments / $totalEnrollments) * 100, 2) : 0;
    }

    /**
     * Calculate free to paid conversion rate
     */
    private function calculateFreeToPaidRate()
    {
        $db = \Config\Database::connect();
        
        $freeEnrollments = $db->table('enrollments')->where('amount_paid', 0)->countAllResults();
        $paidEnrollments = $db->table('enrollments')->where('amount_paid >', 0)->countAllResults();
        
        $totalEnrollments = $freeEnrollments + $paidEnrollments;
        return $totalEnrollments > 0 ? round(($paidEnrollments / $totalEnrollments) * 100, 2) : 0;
    }
}
