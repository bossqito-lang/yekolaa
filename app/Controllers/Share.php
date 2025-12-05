<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class Share
 * Handles course sharing functionality and analytics
 */
class Share extends BaseController
{
    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
    }

    /**
     * Track course sharing analytics
     */
    public function track()
    {
        // Only accept POST requests
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setJSON(['error' => 'Method not allowed'])->setStatusCode(405);
        }

        $courseId = $this->request->getPost('course_id');
        $platform = $this->request->getPost('platform');
        $userId = session()->get('user_id');

        // Validate input
        if (!$courseId || !$platform) {
            return $this->response->setJSON(['error' => 'Missing required parameters'])->setStatusCode(400);
        }

        try {
            $db = \Config\Database::connect();
            
            // Insert sharing record
            $data = [
                'course_id' => $courseId,
                'user_id' => $userId,
                'platform' => $platform,
                'shared_at' => date('Y-m-d H:i:s'),
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => $this->request->getUserAgent()->getAgentString()
            ];

            $db->table('course_shares')->insert($data);

            // Update course share count
            $db->table('courses')
                ->where('id', $courseId)
                ->set('share_count', 'share_count + 1', false)
                ->update();

            return $this->response->setJSON(['success' => true, 'message' => 'Share tracked successfully']);

        } catch (\Exception $e) {
            log_message('error', 'Error tracking course share: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Failed to track share'])->setStatusCode(500);
        }
    }

    /**
     * Get course sharing statistics
     */
    public function stats($courseId = null)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('auth/login');
        }

        try {
            $db = \Config\Database::connect();
            
            if ($courseId) {
                // Get stats for specific course
                $stats = $db->table('course_shares')
                    ->select('platform, COUNT(*) as share_count')
                    ->where('course_id', $courseId)
                    ->groupBy('platform')
                    ->orderBy('share_count', 'DESC')
                    ->get()
                    ->getResult();

                $totalShares = $db->table('course_shares')
                    ->where('course_id', $courseId)
                    ->countAllResults();

                return $this->response->setJSON([
                    'course_id' => $courseId,
                    'total_shares' => $totalShares,
                    'platform_stats' => $stats
                ]);
            } else {
                // Get overall stats
                $stats = $db->table('course_shares cs')
                    ->select('c.title, cs.platform, COUNT(*) as share_count')
                    ->join('courses c', 'c.id = cs.course_id')
                    ->groupBy('cs.course_id, cs.platform')
                    ->orderBy('share_count', 'DESC')
                    ->limit(20)
                    ->get()
                    ->getResult();

                return $this->response->setJSON([
                    'overall_stats' => $stats
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error getting share stats: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Failed to get statistics'])->setStatusCode(500);
        }
    }

    /**
     * Generate shareable course link with tracking
     */
    public function link($courseId)
    {
        try {
            $db = \Config\Database::connect();
            
            // Get course details
            $course = $db->table('courses')
                ->select('id, title, slug, instructor_id')
                ->where('id', $courseId)
                ->get()
                ->getRow();

            if (!$course) {
                return $this->response->setJSON(['error' => 'Course not found'])->setStatusCode(404);
            }

            // Generate tracking link
            $trackingCode = $this->generateTrackingCode($courseId);
            $shareableLink = base_url('courses/' . ($course->slug ?? $course->id)) . '?ref=' . $trackingCode;

            return $this->response->setJSON([
                'course_id' => $courseId,
                'course_title' => $course->title,
                'shareable_link' => $shareableLink,
                'tracking_code' => $trackingCode
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error generating shareable link: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Failed to generate link'])->setStatusCode(500);
        }
    }

    /**
     * Generate unique tracking code for course sharing
     */
    private function generateTrackingCode($courseId)
    {
        $userId = session()->get('user_id') ?? 'anonymous';
        $timestamp = time();
        $random = bin2hex(random_bytes(4));
        
        return base64_encode("{$courseId}_{$userId}_{$timestamp}_{$random}");
    }

    /**
     * Check if user is logged in
     */
    private function isLoggedIn()
    {
        return session()->get('user_id') !== null;
    }
}
