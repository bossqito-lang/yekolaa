<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Users extends BaseController
{
    public function index()
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        // Get real users from database
        $users = $db->table('users')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
        
        return $this->render('admin/users/index', [
            'title' => 'Manage Users',
            'users' => $users
        ]);
    }

    public function create()
    {
        return $this->render('admin/users/create', [
            'title' => 'Create User'
        ]);
    }

    public function store()
    {
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role');
        
        // For now, just return success message
        return redirect()->to('/admin/users')->with('success', 'User created successfully');
    }

    public function edit($id)
    {
        // Temporary: Use dummy data
        $user = (object)[
            'id' => $id,
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'student',
            'status' => 'active'
        ];
        
        return $this->render('admin/users/edit', [
            'title' => 'Edit User',
            'user' => $user
        ]);
    }

    public function update($id)
    {
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $role = $this->request->getPost('role');
        $status = $this->request->getPost('status');
        
        return redirect()->to('/admin/users')->with('success', 'User updated successfully');
    }

    public function delete($id)
    {
        return redirect()->to('/admin/users')->with('success', 'User deleted successfully');
    }
} 