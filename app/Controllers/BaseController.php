<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = ['form', 'url'];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn()
    {
        return session()->get('user_id') !== null;
    }

    /**
     * Check if user has specific role
     */
    protected function hasRole($role)
    {
        $userRole = session()->get('user_role');
        return $userRole === $role;
    }

    /**
     * Require authentication
     */
    protected function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Please login to continue');
        }
    }

    /**
     * Require specific role
     */
    protected function requireRole($role)
    {
        $this->requireAuth();
        
        if (!$this->hasRole($role)) {
            return redirect()->to('/')->with('error', 'Access denied');
        }
    }

    /**
     * Require admin access (but restrict QA Administrators to QA features only)
     */
    protected function requireAdminAccess()
    {
        $this->requireAuth();
        
        if (!$this->hasRole('admin')) {
            return redirect()->to('/')->with('error', 'Access denied. Admin privileges required.');
        }

        // Get current user to check if it's a QA Administrator
        $currentUser = $this->getCurrentUser();
        if ($currentUser && $currentUser->name === 'QA Administrator') {
            // QA Administrators should only access QA features
            // This method should only be called from non-QA admin controllers
            return redirect()->to('/admin/quality-assurance')->with('error', 'QA Administrators can only access Quality Assurance features.');
        }
    }

    /**
     * Require QA Administrator access
     */
    protected function requireQAAdminAccess()
    {
        $this->requireAuth();
        
        if (!$this->hasRole('admin')) {
            return redirect()->to('/')->with('error', 'Access denied. Admin privileges required.');
        }

        // Get current user to check if it's a QA Administrator
        $currentUser = $this->getCurrentUser();
        if (!$currentUser || $currentUser->name !== 'QA Administrator') {
            return redirect()->to('/admin/dashboard')->with('error', 'Access denied. QA Administrator privileges required.');
        }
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

    /**
     * Get current user data
     */
    protected function getCurrentUser()
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        $userId = session()->get('user_id');
        if (!$userId) {
            return null;
        }

        try {
            $db = \Config\Database::connect();
            $user = $db->table('users')
                ->where('id', $userId)
                ->get()
                ->getRow();
            
            if (!$user) {
                // User not found in database, create fallback object
                return (object)[
                    'id' => $userId,
                    'name' => session()->get('user_name') ?? 'User',
                    'email' => session()->get('user_email') ?? 'user@example.com',
                    'role' => session()->get('user_role') ?? 'student'
                ];
            }
            
            return $user;
        } catch (\Exception $e) {
            log_message('error', 'Error getting current user: ' . $e->getMessage());
            // Return fallback object if database error
            return (object)[
                'id' => $userId,
                'name' => session()->get('user_name') ?? 'User',
                'email' => session()->get('user_email') ?? 'user@example.com',
                'role' => session()->get('user_role') ?? 'student'
            ];
        }
    }

    /**
     * Render view with common data
     */
    protected function render($view, $data = [])
    {
        // Get real user data from session if logged in
        if ($this->isLoggedIn()) {
            $currentUser = $this->getCurrentUser();
            if ($currentUser) {
                $data['currentUser'] = $currentUser;
            }
        }
        
        // Set login status based on actual session
        $data['isLoggedIn'] = $this->isLoggedIn();
        
        // Calculate cart count
        $cart = session()->get('cart') ?? [];
        $data['cartCount'] = count($cart);
        
        return view($view, $data);
    }

    /**
     * Get course thumbnail URL (pCloud or local)
     */
    protected function getCourseThumbnailUrl($course)
    {
        // If course has pCloud file ID, use pCloud URL
        if (!empty($course->thumbnail_pcloud_file_id)) {
            $pcloudService = new \App\Services\PcloudService();
            $pcloudUrl = $pcloudService->getImageUrl($course->thumbnail_pcloud_file_id);
            if (!empty($pcloudUrl)) {
                return $pcloudUrl;
            }
        }
        
        // Fallback to local thumbnail
        if (!empty($course->thumbnail)) {
            return base_url('uploads/' . $course->thumbnail);
        }
        
        // Default placeholder
        return 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="400" height="250" viewBox="0 0 400 250"><rect width="400" height="250" fill="#a435f0"/><text x="200" y="125" font-family="Arial, sans-serif" font-size="24" fill="white" text-anchor="middle" dominant-baseline="middle">Course Image</text></svg>');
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
} 