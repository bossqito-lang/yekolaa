<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class LegalCompliance extends BaseController
{
    public function __construct()
    {
        $this->requireLegalAdminAccess();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        
        // Get legal compliance statistics
        $stats = [
            'total_legal_issues' => $db->table('legal_issues')->countAllResults(),
            'pending_legal_issues' => $db->table('legal_issues')->where('status', 'pending')->countAllResults(),
            'resolved_legal_issues' => $db->table('legal_issues')->where('status', 'resolved')->countAllResults(),
            'copyright_claims' => $db->table('legal_issues')->where('type', 'copyright')->countAllResults(),
            'privacy_complaints' => $db->table('legal_issues')->where('type', 'privacy')->countAllResults(),
            'terms_violations' => $db->table('legal_issues')->where('type', 'terms')->countAllResults(),
        ];

        // Get recent legal issues
        $recentIssues = $db->table('legal_issues li')
            ->select('li.*, u.name as reported_by_name, c.title as course_title')
            ->join('users u', 'u.id = li.reported_by', 'left')
            ->join('courses c', 'c.id = li.course_id', 'left')
            ->orderBy('li.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();

        return $this->render('admin/legal-compliance/index', [
            'title' => 'Legal & Compliance Dashboard',
            'stats' => $stats,
            'recentIssues' => $recentIssues
        ]);
    }

    public function legalIssues()
    {
        $db = \Config\Database::connect();
        
        $status = $this->request->getGet('status') ?? 'all';
        $type = $this->request->getGet('type') ?? 'all';
        
        $query = $db->table('legal_issues li')
            ->select('li.*, u.name as reported_by_name, c.title as course_title, i.name as instructor_name')
            ->join('users u', 'u.id = li.reported_by', 'left')
            ->join('courses c', 'c.id = li.course_id', 'left')
            ->join('users i', 'i.id = c.instructor_id', 'left');
        
        if ($status !== 'all') {
            $query->where('li.status', $status);
        }
        
        if ($type !== 'all') {
            $query->where('li.type', $type);
        }
        
        $issues = $query->orderBy('li.created_at', 'DESC')->get()->getResult();
        
        return $this->render('admin/legal-compliance/legal-issues', [
            'title' => 'Legal Issues Management',
            'issues' => $issues,
            'currentStatus' => $status,
            'currentType' => $type
        ]);
    }

    public function viewIssue($id)
    {
        $db = \Config\Database::connect();
        
        $issue = $db->table('legal_issues li')
            ->select('li.*, u.name as reported_by_name, u.email as reported_by_email, c.title as course_title, i.name as instructor_name')
            ->join('users u', 'u.id = li.reported_by', 'left')
            ->join('courses c', 'c.id = li.course_id', 'left')
            ->join('users i', 'i.id = c.instructor_id', 'left')
            ->where('li.id', $id)
            ->get()
            ->getRow();
            
        if (!$issue) {
            return redirect()->to('/admin/legal-compliance/legal-issues')->with('error', 'Legal issue not found');
        }
        
        // Get issue history
        $history = $db->table('legal_issue_history')
            ->where('issue_id', $id)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
        
        return $this->render('admin/legal-compliance/view-issue', [
            'title' => 'View Legal Issue',
            'issue' => $issue,
            'history' => $history
        ]);
    }

    public function updateIssue($id)
    {
        $db = \Config\Database::connect();
        
        $status = $this->request->getPost('status');
        $resolution = $this->request->getPost('resolution');
        $notes = $this->request->getPost('notes');
        
        // Update issue
        $result = $db->table('legal_issues')
            ->where('id', $id)
            ->update([
                'status' => $status,
                'resolution' => $resolution,
                'resolved_by' => session()->get('user_id'),
                'resolved_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        
        if ($result) {
            // Add to history
            $db->table('legal_issue_history')->insert([
                'issue_id' => $id,
                'action' => 'Status updated to: ' . $status,
                'notes' => $notes,
                'updated_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            return redirect()->to('/admin/legal-compliance/legal-issues')->with('success', 'Legal issue updated successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to update legal issue');
    }

    public function termsManagement()
    {
        $db = \Config\Database::connect();
        
        $terms = $db->table('legal_documents')
            ->where('type', 'terms_of_service')
            ->orderBy('version', 'DESC')
            ->get()
            ->getResult();
        
        return $this->render('admin/legal-compliance/terms-management', [
            'title' => 'Terms of Service Management',
            'terms' => $terms
        ]);
    }

    public function createTerms()
    {
        if ($this->request->getMethod() === 'post') {
            $db = \Config\Database::connect();
            
            $title = $this->request->getPost('title');
            $content = $this->request->getPost('content');
            $version = $this->request->getPost('version');
            $isActive = $this->request->getPost('is_active') ? 1 : 0;
            
            // If this is active, deactivate others
            if ($isActive) {
                $db->table('legal_documents')
                    ->where('type', 'terms_of_service')
                    ->update(['is_active' => 0]);
            }
            
            $result = $db->table('legal_documents')->insert([
                'type' => 'terms_of_service',
                'title' => $title,
                'content' => $content,
                'version' => $version,
                'is_active' => $isActive,
                'created_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($result) {
                return redirect()->to('/admin/legal-compliance/terms-management')->with('success', 'Terms of Service created successfully');
            }
            
            return redirect()->back()->with('error', 'Failed to create Terms of Service');
        }
        
        return $this->render('admin/legal-compliance/create-terms', [
            'title' => 'Create Terms of Service'
        ]);
    }

    public function privacyManagement()
    {
        $db = \Config\Database::connect();
        
        $privacy = $db->table('legal_documents')
            ->where('type', 'privacy_policy')
            ->orderBy('version', 'DESC')
            ->get()
            ->getResult();
        
        return $this->render('admin/legal-compliance/privacy-management', [
            'title' => 'Privacy Policy Management',
            'privacy' => $privacy
        ]);
    }

    public function createPrivacy()
    {
        if ($this->request->getMethod() === 'post') {
            $db = \Config\Database::connect();
            
            $title = $this->request->getPost('title');
            $content = $this->request->getPost('content');
            $version = $this->request->getPost('version');
            $isActive = $this->request->getPost('is_active') ? 1 : 0;
            
            // If this is active, deactivate others
            if ($isActive) {
                $db->table('legal_documents')
                    ->where('type', 'privacy_policy')
                    ->update(['is_active' => 0]);
            }
            
            $result = $db->table('legal_documents')->insert([
                'type' => 'privacy_policy',
                'title' => $title,
                'content' => $content,
                'version' => $version,
                'is_active' => $isActive,
                'created_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($result) {
                return redirect()->to('/admin/legal-compliance/privacy-management')->with('success', 'Privacy Policy created successfully');
            }
            
            return redirect()->back()->with('error', 'Failed to create Privacy Policy');
        }
        
        return $this->render('admin/legal-compliance/create-privacy', [
            'title' => 'Create Privacy Policy'
        ]);
    }

    public function copyrightManagement()
    {
        $db = \Config\Database::connect();
        
        $copyrightIssues = $db->table('legal_issues')
            ->where('type', 'copyright')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
        
        return $this->render('admin/legal-compliance/copyright-management', [
            'title' => 'Copyright Management',
            'copyrightIssues' => $copyrightIssues
        ]);
    }

    public function complianceReports()
    {
        $db = \Config\Database::connect();
        
        // Get compliance statistics
        $complianceStats = [
            'total_courses_reviewed' => $db->table('legal_issues')->where('type', 'copyright')->countAllResults(),
            'total_privacy_complaints' => $db->table('legal_issues')->where('type', 'privacy')->countAllResults(),
            'total_terms_violations' => $db->table('legal_issues')->where('type', 'terms')->countAllResults(),
            'resolved_this_month' => $db->table('legal_issues')
                ->where('status', 'resolved')
                ->where('resolved_at >=', date('Y-m-01'))
                ->countAllResults(),
        ];
        
        // Get monthly compliance data
        $monthlyData = $db->query("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as total_issues,
                SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_issues
            FROM legal_issues 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month DESC
        ")->getResult();
        
        return $this->render('admin/legal-compliance/compliance-reports', [
            'title' => 'Compliance Reports',
            'complianceStats' => $complianceStats,
            'monthlyData' => $monthlyData
        ]);
    }

    public function contractManagement()
    {
        $db = \Config\Database::connect();
        
        $contracts = $db->table('legal_contracts')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
        
        return $this->render('admin/legal-compliance/contract-management', [
            'title' => 'Contract Management',
            'contracts' => $contracts
        ]);
    }

    public function createContract()
    {
        if ($this->request->getMethod() === 'post') {
            $db = \Config\Database::connect();
            
            $title = $this->request->getPost('title');
            $type = $this->request->getPost('type');
            $content = $this->request->getPost('content');
            $parties = $this->request->getPost('parties');
            $startDate = $this->request->getPost('start_date');
            $endDate = $this->request->getPost('end_date');
            
            $result = $db->table('legal_contracts')->insert([
                'title' => $title,
                'type' => $type,
                'content' => $content,
                'parties' => $parties,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
                'created_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($result) {
                return redirect()->to('/admin/legal-compliance/contract-management')->with('success', 'Contract created successfully');
            }
            
            return redirect()->back()->with('error', 'Failed to create contract');
        }
        
        return $this->render('admin/legal-compliance/create-contract', [
            'title' => 'Create Contract'
        ]);
    }

    /**
     * Require Legal Administrator access
     */
    protected function requireLegalAdminAccess()
    {
        $this->requireAuth();
        
        if (!$this->hasRole('admin')) {
            return redirect()->to('/')->with('error', 'Access denied. Admin privileges required.');
        }

        // Get current user to check if it's a Legal Administrator
        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser->name !== 'Legal Administrator') {
            return redirect()->to('/admin/dashboard')->with('error', 'Access denied. Legal Administrator privileges required.');
        }
    }
}
