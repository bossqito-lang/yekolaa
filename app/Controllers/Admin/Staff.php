<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Class Staff
 * Handles admin staff management functionality
 */
class Staff extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->requireAdminAccess();
    }

    /**
     * Display all staff members
     */
    public function index()
    {
        
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Get current admin's role and permissions
        $currentAdmin = $db->table('admin_hierarchy ah')
            ->select('ah.*, ar.name as role_name, ar.permissions')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentAdminId)
            ->get()
            ->getRow();
        
        if (!$currentAdmin) {
            return redirect()->back()->with('error', 'Admin access not found');
        }
        
        // Get staff members based on hierarchy
        $staffQuery = $db->table('admin_hierarchy ah')
            ->select('ah.*, u.name, u.email, u.status, ar.name as role_name, ad.name as department_name')
            ->join('users u', 'u.id = ah.admin_id')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->join('admin_departments ad', 'ad.id = ah.department', 'left')
            ->where('u.role', 'admin');
        
        // If not super admin, only show staff under this admin
        if ($currentAdmin->role_name !== 'Super Administrator') {
            $staffQuery->where('ah.parent_admin_id', $currentAdminId);
        }
        
        $staff = $staffQuery->orderBy('u.name')->get()->getResult();
        
        // Get available roles for creating new staff
        $availableRoles = $this->getAvailableRoles($currentAdmin);
        
        // Get departments
        $departments = $db->table('admin_departments')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()
            ->getResult();
        
        return $this->render('admin/staff/index', [
            'staff' => $staff,
            'availableRoles' => $availableRoles,
            'departments' => $departments,
            'currentAdmin' => $currentAdmin
        ]);
    }

    /**
     * Show create staff form
     */
    public function create()
    {
        
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Get current admin's role
        $currentAdmin = $db->table('admin_hierarchy ah')
            ->select('ah.*, ar.name as role_name, ar.permissions')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentAdminId)
            ->get()
            ->getRow();
        
        if (!$currentAdmin) {
            return redirect()->back()->with('error', 'Admin access not found');
        }
        
        // Get available roles for creating new staff
        $availableRoles = $this->getAvailableRoles($currentAdmin);
        
        // Get departments
        $departments = $db->table('admin_departments')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()
            ->getResult();
        
        return $this->render('admin/staff/create', [
            'availableRoles' => $availableRoles,
            'departments' => $departments,
            'currentAdmin' => $currentAdmin
        ]);
    }

    /**
     * Store new staff member
     */
    public function store()
    {
        
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Validate input manually
        $errors = [];
        
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $roleId = $this->request->getPost('role_id');
        $department = $this->request->getPost('department');
        
        if (empty($name) || strlen($name) < 3 || strlen($name) > 100) {
            $errors['name'] = 'Name must be between 3 and 100 characters';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address';
        } else {
            // Check if email already exists
            $existingUser = $db->table('users')->where('email', $email)->get()->getRow();
            if ($existingUser) {
                $errors['email'] = 'Email already exists';
            }
        }
        
        if (empty($password) || strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }
        
        if (empty($roleId) || !is_numeric($roleId)) {
            $errors['role_id'] = 'Please select a valid role';
        }
        
        if (empty($department) || !is_numeric($department)) {
            $errors['department'] = 'Please select a valid department';
        }
        
        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }
        
        // Check if current admin can create this role
        $currentAdmin = $db->table('admin_hierarchy ah')
            ->select('ah.*, ar.name as role_name, ar.permissions')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentAdminId)
            ->get()
            ->getRow();
        
        $availableRoles = $this->getAvailableRoles($currentAdmin);
        $roleIds = array_column($availableRoles, 'id');
        
        if (!in_array($this->request->getPost('role_id'), $roleIds)) {
            return redirect()->back()->withInput()->with('error', 'You do not have permission to create this role');
        }
        
        // Create user
        $userData = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'admin',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $db->table('users')->insert($userData);
        $newAdminId = $db->insertID();
        
        // Auto-assign legal staff to Legal & Compliance department if created by Legal Administrator
        $assignedDepartment = $this->request->getPost('department');
        if ($currentAdmin->role_name === 'Legal & Compliance Administrator') {
            // Get Legal & Compliance department ID
            $legalDept = $db->table('admin_departments')
                ->where('name', 'Legal & Compliance')
                ->get()
                ->getRow();
            if ($legalDept) {
                $assignedDepartment = $legalDept->id;
            }
        }
        
        // Create admin hierarchy entry
        $hierarchyData = [
            'admin_id' => $newAdminId,
            'parent_admin_id' => $currentAdminId,
            'role_id' => $this->request->getPost('role_id'),
            'department' => $assignedDepartment,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $db->table('admin_hierarchy')->insert($hierarchyData);
        
        // Send welcome email
        $this->sendWelcomeEmail($userData['email'], $userData['name'], $this->request->getPost('password'));
        
        return redirect()->to('admin/staff')->with('success', 'Staff member created successfully');
    }

    /**
     * Show edit staff form
     */
    public function edit($id)
    {
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Get staff member
        $staff = $db->table('admin_hierarchy ah')
            ->select('ah.*, u.name, u.email, u.status, ar.name as role_name')
            ->join('users u', 'u.id = ah.admin_id')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $id)
            ->get()
            ->getRow();
        
        if (!$staff) {
            return redirect()->back()->with('error', 'Staff member not found');
        }
        
        // Check if current admin can edit this staff member
        if (!$this->canManageStaff($currentAdminId, $id)) {
            return redirect()->back()->with('error', 'You do not have permission to edit this staff member');
        }
        
        // Get current admin's role
        $currentAdmin = $db->table('admin_hierarchy ah')
            ->select('ah.*, ar.name as role_name, ar.permissions')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentAdminId)
            ->get()
            ->getRow();
        
        // Get available roles
        $availableRoles = $this->getAvailableRoles($currentAdmin);
        
        // Get departments
        $departments = $db->table('admin_departments')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()
            ->getResult();
        
        return $this->render('admin/staff/edit', [
            'staff' => $staff,
            'availableRoles' => $availableRoles,
            'departments' => $departments,
            'currentAdmin' => $currentAdmin
        ]);
    }

    /**
     * Update staff member
     */
    public function update($id)
    {
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Check if current admin can edit this staff member
        if (!$this->canManageStaff($currentAdminId, $id)) {
            return redirect()->back()->with('error', 'You do not have permission to edit this staff member');
        }
        
        // Validate input manually
        $errors = [];
        
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $roleId = $this->request->getPost('role_id');
        $department = $this->request->getPost('department');
        $status = $this->request->getPost('status');
        
        if (empty($name) || strlen($name) < 3 || strlen($name) > 100) {
            $errors['name'] = 'Name must be between 3 and 100 characters';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address';
        }
        
        if (empty($roleId) || !is_numeric($roleId)) {
            $errors['role_id'] = 'Please select a valid role';
        }
        
        if (empty($department) || !is_numeric($department)) {
            $errors['department'] = 'Please select a valid department';
        }
        
        if (empty($status) || !in_array($status, ['active', 'inactive'])) {
            $errors['status'] = 'Please select a valid status';
        }
        
        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }
        
        // Check email uniqueness (excluding current user)
        $existingUser = $db->table('users')
            ->where('email', $this->request->getPost('email'))
            ->where('id !=', $id)
            ->get()
            ->getRow();
        
        if ($existingUser) {
            return redirect()->back()->withInput()->with('error', 'Email already exists');
        }
        
        // Update user
        $userData = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Update password if provided
        if ($this->request->getPost('password')) {
            $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        
        $db->table('users')->where('id', $id)->update($userData);
        
        // Update admin hierarchy
        $hierarchyData = [
            'role_id' => $this->request->getPost('role_id'),
            'department' => $this->request->getPost('department')
        ];
        
        $db->table('admin_hierarchy')->where('admin_id', $id)->update($hierarchyData);
        
        return redirect()->to('admin/staff')->with('success', 'Staff member updated successfully');
    }

    /**
     * Delete staff member
     */
    public function delete($id)
    {
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Check if current admin can delete this staff member
        if (!$this->canManageStaff($currentAdminId, $id)) {
            return $this->response->setJSON(['error' => 'You do not have permission to delete this staff member']);
        }
        
        // Check if staff member has subordinates
        $subordinates = $db->table('admin_hierarchy')
            ->where('parent_admin_id', $id)
            ->countAllResults();
        
        if ($subordinates > 0) {
            return $this->response->setJSON(['error' => 'Cannot delete staff member with subordinates. Please reassign them first.']);
        }
        
        // Delete admin hierarchy entry
        $db->table('admin_hierarchy')->where('admin_id', $id)->delete();
        
        // Update user role to student (or delete if preferred)
        $db->table('users')->where('id', $id)->update(['role' => 'student']);
        
        return $this->response->setJSON(['success' => true, 'message' => 'Staff member deleted successfully']);
    }

    /**
     * View staff member details
     */
    public function view($id)
    {
        $db = \Config\Database::connect();
        $currentAdminId = session()->get('user_id');
        
        // Get staff member details
        $staff = $db->table('admin_hierarchy ah')
            ->select('ah.*, u.name, u.email, u.status, u.created_at, ar.name as role_name, ar.permissions, ad.name as department_name')
            ->join('users u', 'u.id = ah.admin_id')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->join('admin_departments ad', 'ad.id = ah.department', 'left')
            ->where('ah.admin_id', $id)
            ->get()
            ->getRow();
        
        if (!$staff) {
            return redirect()->back()->with('error', 'Staff member not found');
        }
        
        // Check if current admin can view this staff member
        if (!$this->canManageStaff($currentAdminId, $id)) {
            return redirect()->back()->with('error', 'You do not have permission to view this staff member');
        }
        
        // Get staff member's subordinates
        $subordinates = $db->table('admin_hierarchy ah')
            ->select('ah.*, u.name, u.email, u.status, ar.name as role_name')
            ->join('users u', 'u.id = ah.admin_id')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.parent_admin_id', $id)
            ->orderBy('u.name')
            ->get()
            ->getResult();
        
        // Get staff member's activity (recent actions)
        $recentActivity = $this->getStaffActivity($id);
        
        return $this->render('admin/staff/view', [
            'staff' => $staff,
            'subordinates' => $subordinates,
            'recentActivity' => $recentActivity
        ]);
    }

    /**
     * Get available roles for current admin
     */
    private function getAvailableRoles($currentAdmin)
    {
        $db = \Config\Database::connect();
        
        // Super Administrator can create any role
        if ($currentAdmin->role_name === 'Super Administrator') {
            return $db->table('admin_roles')
                ->where('is_active', 1)
                ->orderBy('name')
                ->get()
                ->getResult();
        }
        
        // Other admins can create roles below their level
        $roleHierarchy = [
            'Platform Administrator' => ['Financial Administrator', 'Content Moderator', 'Support Administrator', 'Analytics Administrator', 'Marketing Administrator'],
            'Financial Administrator' => ['Content Moderator', 'Support Administrator'],
            'Content Moderator' => ['Support Administrator'],
            'Support Administrator' => [],
            'Analytics Administrator' => ['Support Administrator'],
            'Technical Administrator' => ['Support Administrator'],
            'Marketing Administrator' => ['Marketing Specialist', 'Email Marketing Specialist', 'Social Media Specialist', 'Marketing Analyst', 'Promotional Specialist', 'Support Administrator'],
            'Legal & Compliance Administrator' => ['Legal Assistant', 'Compliance Officer', 'Legal Researcher', 'Contract Specialist', 'Support Administrator'],
            'Quality Assurance Administrator' => ['Support Administrator']
        ];
        
        $allowedRoles = $roleHierarchy[$currentAdmin->role_name] ?? [];
        
        if (empty($allowedRoles)) {
            return [];
        }
        
        return $db->table('admin_roles')
            ->whereIn('name', $allowedRoles)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()
            ->getResult();
    }

    /**
     * Check if admin can manage staff member
     */
    private function canManageStaff($currentAdminId, $staffId)
    {
        $db = \Config\Database::connect();
        
        // Get current admin's role
        $currentAdmin = $db->table('admin_hierarchy ah')
            ->select('ah.*, ar.name as role_name')
            ->join('admin_roles ar', 'ar.id = ah.role_id')
            ->where('ah.admin_id', $currentAdminId)
            ->get()
            ->getRow();
        
        // Super Administrator can manage everyone
        if ($currentAdmin->role_name === 'Super Administrator') {
            return true;
        }
        
        // Check if staff member is under current admin's hierarchy
        $staffMember = $db->table('admin_hierarchy')
            ->where('admin_id', $staffId)
            ->where('parent_admin_id', $currentAdminId)
            ->get()
            ->getRow();
        
        return $staffMember !== null;
    }

    /**
     * Get staff member's recent activity
     */
    private function getStaffActivity($staffId)
    {
        $db = \Config\Database::connect();
        
        // This would typically come from an activity log table
        // For now, return empty array
        return [];
    }

    /**
     * Send welcome email to new staff member
     */
    private function sendWelcomeEmail($email, $name, $password)
    {
        $emailService = \Config\Services::email();
        
        $subject = 'Welcome to Yekolaa Admin Team';
        
        $message = "
        Dear {$name},
        
        Welcome to the Yekolaa Admin Team! Your account has been created successfully.
        
        Login Details:
        Email: {$email}
        Password: {$password}
        
        Please change your password after your first login for security purposes.
        
        You can access the admin panel at: " . base_url('admin/dashboard') . "
        
        If you have any questions, please contact your supervisor.
        
        Best regards,
        Yekolaa Team
        ";
        
        $emailService->setFrom('noreply@yekolaa.com', 'Yekolaa Learning Platform');
        $emailService->setTo($email);
        $emailService->setSubject($subject);
        $emailService->setMessage($message);
        
        $emailService->send();
    }
}
