<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Class Marketing
 * Handles marketing administration functionality
 */
class Marketing extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->requireMarketingAdminAccess();
    }

    /**
     * Marketing dashboard
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Get current admin info
        $currentAdmin = $db->table('admin_hierarchy ah')
            ->select('ah.*, u.name, u.email, ar.name as role_name')
            ->join('users u', 'u.id = ah.admin_id')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentAdminId)
            ->get()
            ->getRow();

        // Marketing statistics
        $stats = [
            'total_users' => $db->table('users')->countAllResults(),
            'total_courses' => $db->table('courses')->countAllResults(),
            'total_enrollments' => $db->table('enrollments')->countAllResults(),
            'total_revenue' => $db->table('enrollments')->selectSum('amount_paid')->get()->getRow()->amount_paid ?? 0,
            'active_campaigns' => $db->table('marketing_campaigns')->where('status', 'active')->countAllResults(),
            'email_subscribers' => $db->table('email_subscribers')->countAllResults()
        ];

        // Recent marketing activities
        $recentActivities = $db->table('marketing_activities')
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();

        // Top performing courses
        $topCourses = $db->table('courses c')
            ->select('c.*, COUNT(e.id) as enrollment_count, AVG(e.amount_paid) as avg_revenue')
            ->join('enrollments e', 'e.course_id = c.id', 'left')
            ->groupBy('c.id')
            ->orderBy('enrollment_count', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();

        // User growth trends (last 30 days)
        $userGrowth = $db->table('users')
            ->select('DATE(created_at) as date, COUNT(*) as new_users')
            ->where('created_at >=', date('Y-m-d', strtotime('-30 days')))
            ->groupBy('DATE(created_at)')
            ->orderBy('date', 'ASC')
            ->get()
            ->getResult();

        return $this->render('admin/marketing/index', [
            'title' => 'Marketing Dashboard',
            'currentAdmin' => $currentAdmin,
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'topCourses' => $topCourses,
            'userGrowth' => $userGrowth
        ]);
    }

    /**
     * Campaign management
     */
    public function campaigns()
    {
        $db = \Config\Database::connect();
        
        $status = $this->request->getGet('status');
        $type = $this->request->getGet('type');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;

        $query = $db->table('marketing_campaigns');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }

        $total = $query->countAllResults(false);
        $campaigns = $query->orderBy('created_at', 'DESC')
                          ->limit($perPage, ($page - 1) * $perPage)
                          ->get()
                          ->getResult();

        return $this->render('admin/marketing/campaigns', [
            'title' => 'Marketing Campaigns',
            'campaigns' => $campaigns,
            'status' => $status,
            'type' => $type,
            'total' => $total
        ]);
    }

    /**
     * Create new campaign
     */
    public function createCampaign()
    {
        if ($this->request->getMethod() === 'post') {
            $db = \Config\Database::connect();
            
            $name = $this->request->getPost('name');
            $type = $this->request->getPost('type');
            $description = $this->request->getPost('description');
            $targetAudience = $this->request->getPost('target_audience');
            $budget = $this->request->getPost('budget');
            $startDate = $this->request->getPost('start_date');
            $endDate = $this->request->getPost('end_date');
            $status = $this->request->getPost('status') ?? 'draft';
            
            $campaignData = [
                'name' => $name,
                'type' => $type,
                'description' => $description,
                'target_audience' => $targetAudience,
                'budget' => $budget,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $status,
                'created_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $result = $db->table('marketing_campaigns')->insert($campaignData);
            
            if ($result) {
                return redirect()->to('/admin/marketing/campaigns')->with('success', 'Campaign created successfully');
            }
            
            return redirect()->back()->with('error', 'Failed to create campaign');
        }
        
        return $this->render('admin/marketing/create-campaign', [
            'title' => 'Create Marketing Campaign'
        ]);
    }

    /**
     * Analytics and reporting
     */
    public function analytics()
    {
        $db = \Config\Database::connect();
        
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

        return $this->render('admin/marketing/analytics', [
            'title' => 'Marketing Analytics',
            'userAcquisition' => $userAcquisition,
            'revenueData' => $revenueData,
            'coursePerformance' => $coursePerformance,
            'conversionRates' => $conversionRates,
            'period' => $period
        ]);
    }

    /**
     * Email marketing
     */
    public function emailMarketing()
    {
        $db = \Config\Database::connect();
        
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;

        $subscribers = $db->table('email_subscribers')
            ->orderBy('created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResult();

        $total = $db->table('email_subscribers')->countAllResults();

        return $this->render('admin/marketing/email-marketing', [
            'title' => 'Email Marketing',
            'subscribers' => $subscribers,
            'total' => $total
        ]);
    }

    /**
     * Send email campaign
     */
    public function sendEmailCampaign()
    {
        $db = \Config\Database::connect();
        
        if ($this->request->getMethod() === 'post') {
            
            $subject = $this->request->getPost('subject');
            $content = $this->request->getPost('content');
            $targetAudience = $this->request->getPost('target_audience');
            
            // Get subscribers based on target audience
            $subscribers = $db->table('email_subscribers')
                ->where('status', 'active')
                ->get()
                ->getResult();
            
            $sentCount = 0;
            foreach ($subscribers as $subscriber) {
                // Send email logic here
                $sentCount++;
            }
            
            // Log email campaign
            $db->table('email_campaigns')->insert([
                'subject' => $subject,
                'content' => $content,
                'target_audience' => $targetAudience,
                'sent_count' => $sentCount,
                'created_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            return redirect()->to('/admin/marketing/email-marketing')->with('success', "Email campaign sent to {$sentCount} subscribers");
        }
        
        // Get subscriber count for the view
        $total = $db->table('email_subscribers')->countAllResults();
        
        return $this->render('admin/marketing/send-email-campaign', [
            'title' => 'Send Email Campaign',
            'total' => $total
        ]);
    }

    /**
     * Promotional offers
     */
    public function promotionalOffers()
    {
        $db = \Config\Database::connect();
        
        $offers = $db->table('promotional_offers')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();

        return $this->render('admin/marketing/promotional-offers', [
            'title' => 'Promotional Offers',
            'offers' => $offers
        ]);
    }

    /**
     * Create promotional offer
     */
    public function createOffer()
    {
        if ($this->request->getMethod() === 'post') {
            $db = \Config\Database::connect();
            
            $name = $this->request->getPost('name');
            $type = $this->request->getPost('type');
            $discountValue = $this->request->getPost('discount_value');
            $discountType = $this->request->getPost('discount_type');
            $startDate = $this->request->getPost('start_date');
            $endDate = $this->request->getPost('end_date');
            $usageLimit = $this->request->getPost('usage_limit');
            $status = $this->request->getPost('status') ?? 'active';
            
            $offerData = [
                'name' => $name,
                'type' => $type,
                'discount_value' => $discountValue,
                'discount_type' => $discountType,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'usage_limit' => $usageLimit,
                'status' => $status,
                'created_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $result = $db->table('promotional_offers')->insert($offerData);
            
            if ($result) {
                return redirect()->to('/admin/marketing/promotional-offers')->with('success', 'Promotional offer created successfully');
            }
            
            return redirect()->back()->with('error', 'Failed to create promotional offer');
        }
        
        return $this->render('admin/marketing/create-offer', [
            'title' => 'Create Promotional Offer'
        ]);
    }

    /**
     * User segmentation
     */
    public function userSegmentation()
    {
        $db = \Config\Database::connect();
        
        // Get user segments
        $segments = [
            'new_users' => $db->table('users')->where('created_at >=', date('Y-m-d', strtotime('-7 days')))->countAllResults(),
            'active_users' => $db->table('users')->where('last_login >=', date('Y-m-d', strtotime('-30 days')))->countAllResults(),
            'premium_users' => $db->table('enrollments')->where('amount_paid >', 0)->distinct()->countAllResults('user_id'),
            'inactive_users' => $db->table('users')->where('last_login <', date('Y-m-d', strtotime('-90 days')))->countAllResults()
        ];

        // Geographic distribution
        $geographicData = $db->table('users')
            ->select('country, COUNT(*) as user_count')
            ->groupBy('country')
            ->orderBy('user_count', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();

        return $this->render('admin/marketing/user-segmentation', [
            'title' => 'User Segmentation',
            'segments' => $segments,
            'geographicData' => $geographicData
        ]);
    }

    /**
     * Require marketing admin access
     */
    protected function requireMarketingAdminAccess()
    {
        $this->requireAuth();
        
        if (!$this->hasRole('admin')) {
            return redirect()->to('/')->with('error', 'Access denied. Admin privileges required.');
        }

        // Get current user to check if it's a Marketing Administrator
        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser->name !== 'Marketing Administrator') {
            return redirect()->to('/admin/dashboard')->with('error', 'Access denied. Marketing Administrator privileges required.');
        }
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
