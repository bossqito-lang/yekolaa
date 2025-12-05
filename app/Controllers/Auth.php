<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function login()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'post') {
            return $this->processLogin();
        }

        return $this->render('auth/login');
    }

    public function register()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'post') {
            return $this->processRegister();
        }

        return $this->render('auth/register');
    }

    public function createDefaultAccounts()
    {
        // This method creates default accounts for testing
        $defaultAccounts = [
            [
                'name' => 'Admin User',
                'email' => 'admin@yekolaa.com',
                'password' => 'admin123',
                'role' => 'admin'
            ],
            [
                'name' => 'John Student',
                'email' => 'student@yekolaa.com',
                'password' => 'student123',
                'role' => 'student'
            ],
            [
                'name' => 'Jane Instructor',
                'email' => 'instructor@yekolaa.com',
                'password' => 'instructor123',
                'role' => 'instructor'
            ]
        ];

        $db = \Config\Database::connect();
        
        foreach ($defaultAccounts as $account) {
            // Check if user already exists
            $existingUser = $db->table('users')
                ->where('email', $account['email'])
                ->get()
                ->getRow();

            if (!$existingUser) {
                $data = [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => password_hash($account['password'], PASSWORD_DEFAULT),
                    'role' => $account['role'],
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                ];

                $db->table('users')->insert($data);
            }
        }

        return redirect()->to('/auth/login')->with('success', 'Default accounts created successfully!');
    }

    public function switchRole($role)
    {
        // Simple role switching for testing
        $roles = ['admin', 'student', 'instructor'];
        
        if (in_array($role, $roles)) {
            session()->set('user_role', $role);
            session()->set('user_id', 1); // Dummy user ID
            session()->set('user_name', ucfirst($role) . ' User');
            session()->set('user_email', $role . '@yekolaa.com');
            
            return redirect()->to('/dashboard')->with('success', 'Switched to ' . ucfirst($role) . ' role');
        }
        
        return redirect()->to('/auth/login')->with('error', 'Invalid role');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'You have been logged out successfully');
    }

    public function doLogin()
    {
        return $this->processLogin();
    }

    public function doRegister()
    {
        return $this->processRegister();
    }

    public function resetAdminPassword()
    {
        $db = \Config\Database::connect();
        
        // Update admin password
        $result = $db->table('users')
            ->where('email', 'admin@yekolaa.com')
            ->update([
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'status' => 'active'
            ]);
        
        if ($result) {
            return redirect()->to('/auth/login')->with('success', 'Admin password reset successfully! Use: admin@yekolaa.com / admin123');
        } else {
            return redirect()->to('/auth/login')->with('error', 'Failed to reset admin password');
        }
    }

    public function resetLegalAdminPassword()
    {
        $db = \Config\Database::connect();
        
        // Update legal admin password
        $result = $db->table('users')
            ->where('email', 'legaladmin@yekolaa.com')
            ->update([
                'password' => password_hash('legal123', PASSWORD_DEFAULT),
                'status' => 'active'
            ]);
        
        if ($result) {
            return redirect()->to('/auth/login')->with('success', 'Legal Admin password reset successfully! Use: legaladmin@yekolaa.com / legal123');
        } else {
            return redirect()->to('/auth/login')->with('error', 'Failed to reset legal admin password');
        }
    }

    public function resetMarketingAdminPassword()
    {
        $db = \Config\Database::connect();
        
        // Update marketing admin password
        $result = $db->table('users')
            ->where('email', 'marketingadmin@yekolaa.com')
            ->update([
                'password' => password_hash('marketing123', PASSWORD_DEFAULT),
                'status' => 'active'
            ]);
        
        if ($result) {
            return redirect()->to('/auth/login')->with('success', 'Marketing Admin password reset successfully! Use: marketingadmin@yekolaa.com / marketing123');
        } else {
            return redirect()->to('/auth/login')->with('error', 'Failed to reset marketing admin password');
        }
    }

    private function processLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $db = \Config\Database::connect();
        $user = $db->table('users')
            ->where('email', $email)
            ->where('status', 'active')
            ->get()
            ->getRow();

        if (!$user || !password_verify($password, $user->password)) {
            return redirect()->back()->with('error', 'Invalid email or password');
        }

        // Set session
        session()->set([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->role,
        ]);

        // Redirect based on role and specific admin type
        if ($user->role === 'admin') {
            // Check if it's a QA Administrator
            if ($user->name === 'QA Administrator') {
                return redirect()->to('/admin/quality-assurance')->with('success', 'Welcome back, ' . $user->name);
            }
            // Check if it's a Legal Administrator
            if ($user->name === 'Legal Administrator') {
                return redirect()->to('/admin/legal-compliance')->with('success', 'Welcome back, ' . $user->name . ' (Legal & Compliance)');
            }
            // Check if it's a Marketing Administrator
            if ($user->name === 'Marketing Administrator') {
                return redirect()->to('/admin/marketing')->with('success', 'Welcome back, ' . $user->name . ' (Marketing)');
            }
            // For other admin types, redirect to admin dashboard
            return redirect()->to('/admin/dashboard')->with('success', 'Welcome back, ' . $user->name);
        } elseif ($user->role === 'instructor') {
            return redirect()->to('/instructor/dashboard')->with('success', 'Welcome back, ' . $user->name);
        } elseif ($user->role === 'student') {
            return redirect()->to('/student/dashboard')->with('success', 'Welcome back, ' . $user->name);
        }

        // Fallback to general dashboard
        return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . $user->name);
    }

    private function processRegister()
    {
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        $role = $this->request->getPost('role') ?? 'student';

        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            return redirect()->back()->with('error', 'All fields are required');
        }

        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match');
        }

        if (strlen($password) < 6) {
            return redirect()->back()->with('error', 'Password must be at least 6 characters');
        }

        $db = \Config\Database::connect();
        
        // Check if email already exists
        $existingUser = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRow();

        if ($existingUser) {
            return redirect()->back()->with('error', 'Email already registered');
        }

        // Create user
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('users')->insert($data);
        $userId = $db->insertID();

        // Auto login
        session()->set([
            'user_id' => $userId,
            'user_name' => $name,
            'user_email' => $email,
            'user_role' => $role,
        ]);

        // Redirect based on role and specific admin type
        if ($role === 'admin') {
            // Check if it's a QA Administrator
            if ($name === 'QA Administrator') {
                return redirect()->to('/admin/quality-assurance')->with('success', 'Account created successfully');
            }
            // Check if it's a Legal Administrator
            if ($name === 'Legal Administrator') {
                return redirect()->to('/admin/dashboard')->with('success', 'Account created successfully (Legal & Compliance)');
            }
            // For other admin types, redirect to admin dashboard
            return redirect()->to('/admin/dashboard')->with('success', 'Account created successfully');
        } elseif ($role === 'instructor') {
            return redirect()->to('/instructor/dashboard')->with('success', 'Account created successfully');
        } elseif ($role === 'student') {
            return redirect()->to('/student/dashboard')->with('success', 'Account created successfully');
        }

        // Fallback to general dashboard
        return redirect()->to('/dashboard')->with('success', 'Account created successfully');
    }
} 