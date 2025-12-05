<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Feedback extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to submit feedback');
        }

        return $this->render('feedback/index', [
            'title' => 'Submit Feedback'
        ]);
    }

    public function submit()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to submit feedback');
        }

        // Validate input manually
        $errors = [];
        
        $feedbackType = $this->request->getPost('feedback_type');
        $subject = $this->request->getPost('subject');
        $description = $this->request->getPost('description');
        $severity = $this->request->getPost('severity');
        
        $validTypes = ['bug_report', 'feature_request', 'usability_issue', 'performance_issue', 'general'];
        $validSeverities = ['low', 'medium', 'high', 'critical'];
        
        if (empty($feedbackType) || !in_array($feedbackType, $validTypes)) {
            $errors['feedback_type'] = 'Please select a valid feedback type';
        }
        
        if (empty($subject) || strlen($subject) < 5 || strlen($subject) > 200) {
            $errors['subject'] = 'Subject must be between 5 and 200 characters';
        }
        
        if (empty($description) || strlen($description) < 10) {
            $errors['description'] = 'Description must be at least 10 characters';
        }
        
        if (empty($severity) || !in_array($severity, $validSeverities)) {
            $errors['severity'] = 'Please select a valid severity level';
        }
        
        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        // Get user agent information
        $userAgent = $this->request->getUserAgent();
        $deviceType = $this->getDeviceType($userAgent->getPlatform());
        $browser = $userAgent->getBrowser();
        $os = $userAgent->getPlatform();

        $feedbackData = [
            'user_id' => $userId,
            'feedback_type' => $this->request->getPost('feedback_type'),
            'page_url' => $this->request->getPost('page_url') ?? current_url(),
            'user_agent' => $userAgent->getAgentString(),
            'device_type' => $deviceType,
            'browser' => $browser,
            'os' => $os,
            'subject' => $this->request->getPost('subject'),
            'description' => $this->request->getPost('description'),
            'severity' => $this->request->getPost('severity'),
            'status' => 'open'
        ];

        $db->table('user_experience_feedback')->insert($feedbackData);

        return redirect()->to('/feedback')->with('success', 'Thank you for your feedback! We will review it and get back to you soon.');
    }

    public function myFeedback()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to view your feedback');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        $feedback = $db->table('user_experience_feedback uef')
            ->select('uef.*, a.name as assigned_to_name')
            ->join('users a', 'a.id = uef.assigned_to', 'left')
            ->where('uef.user_id', $userId)
            ->orderBy('uef.created_at', 'DESC')
            ->get()
            ->getResult();

        return $this->render('feedback/my-feedback', [
            'title' => 'My Feedback',
            'feedback' => $feedback
        ]);
    }

    public function view($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to view feedback');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        $feedback = $db->table('user_experience_feedback uef')
            ->select('uef.*, a.name as assigned_to_name')
            ->join('users a', 'a.id = uef.assigned_to', 'left')
            ->where('uef.id', $id)
            ->where('uef.user_id', $userId)
            ->get()
            ->getRow();

        if (!$feedback) {
            return redirect()->back()->with('error', 'Feedback not found');
        }

        return $this->render('feedback/view', [
            'title' => 'View Feedback',
            'feedback' => $feedback
        ]);
    }

    public function quickFeedback()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login to submit feedback']);
        }

        $feedbackType = $this->request->getPost('type');
        $rating = $this->request->getPost('rating');
        $comment = $this->request->getPost('comment');
        $pageUrl = $this->request->getPost('page_url');

        if (!$feedbackType || !$rating) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please provide feedback type and rating']);
        }

        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        // Get user agent information
        $userAgent = $this->request->getUserAgent();
        $deviceType = $this->getDeviceType($userAgent->getPlatform());

        $feedbackData = [
            'user_id' => $userId,
            'feedback_type' => 'general',
            'page_url' => $pageUrl ?? current_url(),
            'user_agent' => $userAgent->getAgentString(),
            'device_type' => $deviceType,
            'browser' => $userAgent->getBrowser(),
            'os' => $userAgent->getPlatform(),
            'subject' => ucfirst($feedbackType) . ' Feedback - Rating: ' . $rating . '/5',
            'description' => $comment ?: 'Quick feedback submitted via rating system. Rating: ' . $rating . '/5',
            'severity' => $rating <= 2 ? 'high' : ($rating <= 3 ? 'medium' : 'low'),
            'status' => 'open'
        ];

        $db->table('user_experience_feedback')->insert($feedbackData);

        return $this->response->setJSON(['success' => true, 'message' => 'Thank you for your feedback!']);
    }

    public function bugReport()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to submit a bug report');
        }

        return $this->render('feedback/bug-report', [
            'title' => 'Report a Bug'
        ]);
    }

    public function featureRequest()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to submit a feature request');
        }

        return $this->render('feedback/feature-request', [
            'title' => 'Request a Feature'
        ]);
    }

    private function getDeviceType($platform)
    {
        $mobilePlatforms = ['Android', 'iOS', 'iPhone', 'iPad'];
        $tabletPlatforms = ['iPad'];
        
        if (in_array($platform, $tabletPlatforms)) {
            return 'tablet';
        } elseif (in_array($platform, $mobilePlatforms)) {
            return 'mobile';
        } else {
            return 'desktop';
        }
    }
}
