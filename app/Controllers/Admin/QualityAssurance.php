<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class QualityAssurance extends BaseController
{
    public function index()
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        // Get QA statistics
        $qaStats = $this->getQAStats($db);
        
        // Get recent activities
        $recentReviews = $this->getRecentReviews($db);
        $recentTests = $this->getRecentTests($db);
        $recentFeedback = $this->getRecentFeedback($db);
        
        // Get quality metrics
        $qualityMetrics = $this->getQualityMetrics($db);
        
        // Get pending items
        $pendingReviews = $this->getPendingReviews($db);
        $openFeedback = $this->getOpenFeedback($db);
        
        return $this->render('admin/quality-assurance/index', [
            'title' => 'Quality Assurance Dashboard',
            'qaStats' => $qaStats,
            'recentReviews' => $recentReviews,
            'recentTests' => $recentTests,
            'recentFeedback' => $recentFeedback,
            'qualityMetrics' => $qualityMetrics,
            'pendingReviews' => $pendingReviews,
            'openFeedback' => $openFeedback
        ]);
    }

    public function courseReviews()
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;

        $query = $db->table('course_quality_reviews cqr')
            ->select('cqr.*, c.title as course_title, u.name as reviewer_name, i.name as instructor_name')
            ->join('courses c', 'c.id = cqr.course_id')
            ->join('users u', 'u.id = cqr.reviewer_id')
            ->join('users i', 'i.id = c.instructor_id');

        if ($status && $status !== 'all') {
            $query->where('cqr.status', $status);
        }

        if ($search) {
            $query->groupStart()
                  ->like('c.title', $search)
                  ->orLike('u.name', $search)
                  ->orLike('i.name', $search)
                  ->groupEnd();
        }

        $total = $query->countAllResults(false);
        $reviews = $query->orderBy('cqr.created_at', 'DESC')
                        ->limit($perPage, ($page - 1) * $perPage)
                        ->get()
                        ->getResult();

        $pager = service('pager');
        $pager->setPath('admin/quality-assurance/course-reviews');
        $pager->makeLinks($total, $perPage, $page);

        return $this->render('admin/quality-assurance/course-reviews', [
            'title' => 'Course Quality Reviews',
            'reviews' => $reviews,
            'pager' => $pager,
            'status' => $status,
            'search' => $search,
            'total' => $total
        ]);
    }

    public function reviewCourse($courseId)
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        // Get course details
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('c.id', $courseId)
            ->get()
            ->getRow();

        if (!$course) {
            return redirect()->back()->with('error', 'Course not found');
        }

        // Get existing review if any
        $existingReview = $db->table('course_quality_reviews')
            ->where('course_id', $courseId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getRow();

        // Get course lessons for review
        $lessons = $db->table('lessons')
            ->where('course_id', $courseId)
            ->orderBy('lesson_order')
            ->get()
            ->getResult();

        return $this->render('admin/quality-assurance/review-course', [
            'title' => 'Review Course: ' . $course->title,
            'course' => $course,
            'existingReview' => $existingReview,
            'lessons' => $lessons
        ]);
    }

    public function submitReview($courseId)
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        $reviewerId = session()->get('user_id');

        // Validate input manually
        $errors = [];
        
        $contentQualityScore = $this->request->getPost('content_quality_score');
        $videoQualityScore = $this->request->getPost('video_quality_score');
        $audioQualityScore = $this->request->getPost('audio_quality_score');
        $structureQualityScore = $this->request->getPost('structure_quality_score');
        $accessibilityScore = $this->request->getPost('accessibility_score');
        $notes = $this->request->getPost('notes');
        $recommendations = $this->request->getPost('recommendations');
        
        if (empty($contentQualityScore) || !is_numeric($contentQualityScore) || $contentQualityScore < 0 || $contentQualityScore > 10) {
            $errors['content_quality_score'] = 'Content quality score must be between 0 and 10';
        }
        
        if (empty($videoQualityScore) || !is_numeric($videoQualityScore) || $videoQualityScore < 0 || $videoQualityScore > 10) {
            $errors['video_quality_score'] = 'Video quality score must be between 0 and 10';
        }
        
        if (empty($audioQualityScore) || !is_numeric($audioQualityScore) || $audioQualityScore < 0 || $audioQualityScore > 10) {
            $errors['audio_quality_score'] = 'Audio quality score must be between 0 and 10';
        }
        
        if (empty($structureQualityScore) || !is_numeric($structureQualityScore) || $structureQualityScore < 0 || $structureQualityScore > 10) {
            $errors['structure_quality_score'] = 'Structure quality score must be between 0 and 10';
        }
        
        if (empty($accessibilityScore) || !is_numeric($accessibilityScore) || $accessibilityScore < 0 || $accessibilityScore > 10) {
            $errors['accessibility_score'] = 'Accessibility score must be between 0 and 10';
        }
        
        if (empty($notes) || strlen($notes) < 10) {
            $errors['notes'] = 'Notes must be at least 10 characters';
        }
        
        if (empty($recommendations) || strlen($recommendations) < 10) {
            $errors['recommendations'] = 'Recommendations must be at least 10 characters';
        }
        
        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Calculate overall score
        $scores = [
            $this->request->getPost('content_quality_score'),
            $this->request->getPost('video_quality_score'),
            $this->request->getPost('audio_quality_score'),
            $this->request->getPost('structure_quality_score'),
            $this->request->getPost('accessibility_score')
        ];
        $overallScore = array_sum($scores) / count($scores);

        // Determine status based on overall score
        $status = 'approved';
        if ($overallScore < 7.0) {
            $status = 'needs_improvement';
        } elseif ($overallScore < 5.0) {
            $status = 'rejected';
        }

        $reviewData = [
            'course_id' => $courseId,
            'reviewer_id' => $reviewerId,
            'review_type' => $this->request->getPost('review_type') ?? 'initial',
            'content_quality_score' => $this->request->getPost('content_quality_score'),
            'video_quality_score' => $this->request->getPost('video_quality_score'),
            'audio_quality_score' => $this->request->getPost('audio_quality_score'),
            'structure_quality_score' => $this->request->getPost('structure_quality_score'),
            'accessibility_score' => $this->request->getPost('accessibility_score'),
            'overall_score' => $overallScore,
            'status' => $status,
            'notes' => $this->request->getPost('notes'),
            'recommendations' => $this->request->getPost('recommendations'),
            'reviewed_at' => date('Y-m-d H:i:s')
        ];

        $db->table('course_quality_reviews')->insert($reviewData);

        // Update course status if needed
        if ($status === 'approved') {
            $db->table('courses')->where('id', $courseId)->update(['status' => 'published']);
        } elseif ($status === 'rejected') {
            $db->table('courses')->where('id', $courseId)->update(['status' => 'rejected']);
        }

        return redirect()->to('admin/quality-assurance/course-reviews')->with('success', 'Course review submitted successfully');
    }

    public function testingReports()
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        $testType = $this->request->getGet('test_type');
        $status = $this->request->getGet('status');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;

        $query = $db->table('testing_reports tr')
            ->select('tr.*, u.name as tester_name')
            ->join('users u', 'u.id = tr.tester_id');

        if ($testType && $testType !== 'all') {
            $query->where('tr.test_type', $testType);
        }

        if ($status && $status !== 'all') {
            $query->where('tr.status', $status);
        }

        $total = $query->countAllResults(false);
        $reports = $query->orderBy('tr.created_at', 'DESC')
                        ->limit($perPage, ($page - 1) * $perPage)
                        ->get()
                        ->getResult();

        $pager = service('pager');
        $pager->setPath('admin/quality-assurance/testing-reports');
        $pager->makeLinks($total, $perPage, $page);

        return $this->render('admin/quality-assurance/testing-reports', [
            'title' => 'Testing Reports',
            'reports' => $reports,
            'pager' => $pager,
            'testType' => $testType,
            'status' => $status,
            'total' => $total
        ]);
    }

    public function createTestReport()
    {
        $this->requireQAAdminAccess();
        
        return $this->render('admin/quality-assurance/create-test-report', [
            'title' => 'Create Test Report'
        ]);
    }

    public function storeTestReport()
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        $testerId = session()->get('user_id');

        // Validate input manually
        $errors = [];
        
        $testName = $this->request->getPost('test_name');
        $testType = $this->request->getPost('test_type');
        $testScenario = $this->request->getPost('test_scenario');
        $testSteps = $this->request->getPost('test_steps');
        $expectedResult = $this->request->getPost('expected_result');
        $actualResult = $this->request->getPost('actual_result');
        $status = $this->request->getPost('status');
        
        $validTestTypes = ['functional', 'performance', 'usability', 'accessibility', 'security'];
        $validStatuses = ['passed', 'failed', 'blocked', 'skipped'];
        
        if (empty($testName) || strlen($testName) < 3 || strlen($testName) > 100) {
            $errors['test_name'] = 'Test name must be between 3 and 100 characters';
        }
        
        if (empty($testType) || !in_array($testType, $validTestTypes)) {
            $errors['test_type'] = 'Please select a valid test type';
        }
        
        if (empty($testScenario) || strlen($testScenario) < 10) {
            $errors['test_scenario'] = 'Test scenario must be at least 10 characters';
        }
        
        if (empty($testSteps) || strlen($testSteps) < 10) {
            $errors['test_steps'] = 'Test steps must be at least 10 characters';
        }
        
        if (empty($expectedResult) || strlen($expectedResult) < 10) {
            $errors['expected_result'] = 'Expected result must be at least 10 characters';
        }
        
        if (empty($actualResult) || strlen($actualResult) < 10) {
            $errors['actual_result'] = 'Actual result must be at least 10 characters';
        }
        
        if (empty($status) || !in_array($status, $validStatuses)) {
            $errors['status'] = 'Please select a valid status';
        }
        
        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $reportData = [
            'test_name' => $this->request->getPost('test_name'),
            'test_type' => $this->request->getPost('test_type'),
            'tester_id' => $testerId,
            'test_environment' => $this->request->getPost('test_environment'),
            'test_scenario' => $this->request->getPost('test_scenario'),
            'test_steps' => $this->request->getPost('test_steps'),
            'expected_result' => $this->request->getPost('expected_result'),
            'actual_result' => $this->request->getPost('actual_result'),
            'status' => $this->request->getPost('status'),
            'severity' => $this->request->getPost('severity') ?? 'medium',
            'bug_description' => $this->request->getPost('bug_description'),
            'screenshots' => $this->request->getPost('screenshots'),
            'test_duration' => $this->request->getPost('test_duration')
        ];

        $db->table('testing_reports')->insert($reportData);

        return redirect()->to('admin/quality-assurance/testing-reports')->with('success', 'Test report created successfully');
    }

    public function userFeedback()
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        $feedbackType = $this->request->getGet('feedback_type');
        $status = $this->request->getGet('status');
        $severity = $this->request->getGet('severity');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;

        $query = $db->table('user_experience_feedback uef')
            ->select('uef.*, u.name as user_name, a.name as assigned_to_name')
            ->join('users u', 'u.id = uef.user_id')
            ->join('users a', 'a.id = uef.assigned_to', 'left');

        if ($feedbackType && $feedbackType !== 'all') {
            $query->where('uef.feedback_type', $feedbackType);
        }

        if ($status && $status !== 'all') {
            $query->where('uef.status', $status);
        }

        if ($severity && $severity !== 'all') {
            $query->where('uef.severity', $severity);
        }

        $total = $query->countAllResults(false);
        $feedback = $query->orderBy('uef.created_at', 'DESC')
                         ->limit($perPage, ($page - 1) * $perPage)
                         ->get()
                         ->getResult();

        $pager = service('pager');
        $pager->setPath('admin/quality-assurance/user-feedback');
        $pager->makeLinks($total, $perPage, $page);

        return $this->render('admin/quality-assurance/user-feedback', [
            'title' => 'User Experience Feedback',
            'feedback' => $feedback,
            'pager' => $pager,
            'feedbackType' => $feedbackType,
            'status' => $status,
            'severity' => $severity,
            'total' => $total
        ]);
    }

    public function viewFeedback($id)
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        $feedback = $db->table('user_experience_feedback uef')
            ->select('uef.*, u.name as user_name, u.email as user_email, a.name as assigned_to_name')
            ->join('users u', 'u.id = uef.user_id')
            ->join('users a', 'a.id = uef.assigned_to', 'left')
            ->where('uef.id', $id)
            ->get()
            ->getRow();

        if (!$feedback) {
            return redirect()->back()->with('error', 'Feedback not found');
        }

        return $this->render('admin/quality-assurance/view-feedback', [
            'title' => 'View Feedback',
            'feedback' => $feedback
        ]);
    }

    public function updateFeedbackStatus($id)
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        $status = $this->request->getPost('status');
        $resolutionNotes = $this->request->getPost('resolution_notes');
        $assignedTo = $this->request->getPost('assigned_to');

        $updateData = [
            'status' => $status,
            'resolution_notes' => $resolutionNotes,
            'assigned_to' => $assignedTo
        ];

        if ($status === 'resolved' || $status === 'closed') {
            $updateData['resolved_at'] = date('Y-m-d H:i:s');
        }

        $db->table('user_experience_feedback')->where('id', $id)->update($updateData);

        return redirect()->back()->with('success', 'Feedback status updated successfully');
    }

    public function qualityMetrics()
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        $period = $this->request->getGet('period') ?? 'month';
        $category = $this->request->getGet('category') ?? 'all';

        $metrics = $this->getQualityMetrics($db, $period, $category);
        $trends = $this->getQualityTrends($db);

        return $this->render('admin/quality-assurance/quality-metrics', [
            'title' => 'Quality Metrics',
            'metrics' => $metrics,
            'trends' => $trends,
            'period' => $period,
            'category' => $category
        ]);
    }

    public function qualityStandards()
    {
        $this->requireQAAdminAccess();
        
        $db = \Config\Database::connect();
        
        $standards = $db->table('quality_standards')
            ->where('is_active', 1)
            ->orderBy('category')
            ->orderBy('standard_name')
            ->get()
            ->getResult();

        return $this->render('admin/quality-assurance/quality-standards', [
            'title' => 'Quality Standards',
            'standards' => $standards
        ]);
    }

    // Private helper methods
    private function getQAStats($db)
    {
        $totalReviews = $db->table('course_quality_reviews')->countAllResults();
        $pendingReviews = $db->table('course_quality_reviews')->where('status', 'pending')->countAllResults();
        $approvedReviews = $db->table('course_quality_reviews')->where('status', 'approved')->countAllResults();
        $rejectedReviews = $db->table('course_quality_reviews')->where('status', 'rejected')->countAllResults();

        $totalTests = $db->table('testing_reports')->countAllResults();
        $passedTests = $db->table('testing_reports')->where('status', 'passed')->countAllResults();
        $failedTests = $db->table('testing_reports')->where('status', 'failed')->countAllResults();

        $totalFeedback = $db->table('user_experience_feedback')->countAllResults();
        $openFeedback = $db->table('user_experience_feedback')->where('status', 'open')->countAllResults();
        $resolvedFeedback = $db->table('user_experience_feedback')->where('status', 'resolved')->countAllResults();

        $avgCourseScore = $db->table('course_quality_reviews')
            ->selectAvg('overall_score')
            ->where('status', 'approved')
            ->get()
            ->getRow()
            ->overall_score ?? 0;

        return [
            'reviews' => [
                'total' => $totalReviews,
                'pending' => $pendingReviews,
                'approved' => $approvedReviews,
                'rejected' => $rejectedReviews
            ],
            'tests' => [
                'total' => $totalTests,
                'passed' => $passedTests,
                'failed' => $failedTests,
                'pass_rate' => $totalTests > 0 ? ($passedTests / $totalTests) * 100 : 0
            ],
            'feedback' => [
                'total' => $totalFeedback,
                'open' => $openFeedback,
                'resolved' => $resolvedFeedback
            ],
            'avg_course_score' => $avgCourseScore
        ];
    }

    private function getRecentReviews($db)
    {
        return $db->table('course_quality_reviews cqr')
            ->select('cqr.*, c.title as course_title, u.name as reviewer_name')
            ->join('courses c', 'c.id = cqr.course_id')
            ->join('users u', 'u.id = cqr.reviewer_id')
            ->orderBy('cqr.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();
    }

    private function getRecentTests($db)
    {
        return $db->table('testing_reports tr')
            ->select('tr.*, u.name as tester_name')
            ->join('users u', 'u.id = tr.tester_id')
            ->orderBy('tr.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();
    }

    private function getRecentFeedback($db)
    {
        return $db->table('user_experience_feedback uef')
            ->select('uef.*, u.name as user_name')
            ->join('users u', 'u.id = uef.user_id')
            ->orderBy('uef.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();
    }

    private function getQualityMetrics($db, $period = 'month', $category = 'all')
    {
        $query = $db->table('quality_metrics');
        
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        
        if ($period === 'week') {
            $query->where('recorded_at >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($period === 'month') {
            $query->where('recorded_at >=', date('Y-m-01'));
        } elseif ($period === 'quarter') {
            $query->where('recorded_at >=', date('Y-m-01', strtotime('-3 months')));
        }

        return $query->orderBy('recorded_at', 'DESC')->get()->getResult();
    }

    private function getQualityTrends($db)
    {
        // Get trends for last 6 months
        $trends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            
            $avgScore = $db->table('course_quality_reviews')
                ->selectAvg('overall_score')
                ->like('created_at', $month)
                ->get()
                ->getRow()
                ->overall_score ?? 0;

            $trends[] = [
                'month' => date('M Y', strtotime("-$i months")),
                'avg_score' => $avgScore
            ];
        }

        return $trends;
    }

    private function getPendingReviews($db)
    {
        return $db->table('course_quality_reviews cqr')
            ->select('cqr.*, c.title as course_title, u.name as reviewer_name')
            ->join('courses c', 'c.id = cqr.course_id')
            ->join('users u', 'u.id = cqr.reviewer_id')
            ->where('cqr.status', 'pending')
            ->orderBy('cqr.created_at', 'ASC')
            ->limit(10)
            ->get()
            ->getResult();
    }

    private function getOpenFeedback($db)
    {
        return $db->table('user_experience_feedback uef')
            ->select('uef.*, u.name as user_name')
            ->join('users u', 'u.id = uef.user_id')
            ->where('uef.status', 'open')
            ->orderBy('uef.severity', 'DESC')
            ->orderBy('uef.created_at', 'ASC')
            ->limit(10)
            ->get()
            ->getResult();
    }
}
