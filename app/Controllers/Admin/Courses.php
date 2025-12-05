<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Courses extends BaseController
{
    public function index()
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;

        $query = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left');

        if ($status && $status !== 'all') {
            $query->where('c.status', $status);
        }

        if ($search) {
            $query->groupStart()
                  ->like('c.title', $search)
                  ->orLike('c.description', $search)
                  ->orLike('u.name', $search)
                  ->groupEnd();
        }

        $total = $query->countAllResults(false);
        $courses = $query->orderBy('c.created_at', 'DESC')
                        ->limit($perPage, ($page - 1) * $perPage)
                        ->get()
                        ->getResult();

        // Set thumbnail URLs for all courses
        foreach ($courses as $course) {
            $course->thumbnail_url = $this->getCourseThumbnailUrl($course);
        }

        $pager = service('pager');
        $pager->setPath('admin/courses');
        $pager->makeLinks($total, $perPage, $page);

        return $this->render('admin/courses/index', [
            'title' => 'Manage Courses',
            'courses' => $courses,
            'pager' => $pager,
            'status' => $status,
            'search' => $search,
            'total' => $total
        ]);
    }

    public function approve($id)
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        $result = $db->table('courses')
            ->where('id', $id)
            ->update(['status' => 'published']);
            
        if ($result) {
            return redirect()->to('/admin/courses')->with('success', 'Course approved successfully');
        } else {
            return redirect()->to('/admin/courses')->with('error', 'Failed to approve course');
        }
    }

    public function reject($id)
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        $result = $db->table('courses')
            ->where('id', $id)
            ->update(['status' => 'rejected']);
            
        if ($result) {
            return redirect()->to('/admin/courses')->with('success', 'Course rejected successfully');
        } else {
            return redirect()->to('/admin/courses')->with('error', 'Failed to reject course');
        }
    }

    public function view($id)
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, u.email as instructor_email, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('c.id', $id)
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/admin/courses')->with('error', 'Course not found');
        }

        // Set thumbnail URL
        $course->thumbnail_url = $this->getCourseThumbnailUrl($course);

        // Get lessons for this course with caching (admin can view all lessons regardless of course status)
        $cacheService = new \App\Services\CacheService();
        $stats = $cacheService->getCourseStats($id);
        $lessons = $db->table('lessons')
            ->where('course_id', $id)
            ->orderBy('created_at', 'ASC')
            ->limit(5) // Show only first 5 lessons in preview
            ->get()
            ->getResult();
            
        // Get streaming URLs for lessons with videos
        $videoStorageManager = new \App\Services\VideoStorageManager();
        foreach ($lessons as $lesson) {
            if (!empty($lesson->video_pcloud_file_id)) {
                $lesson->streaming_url = $videoStorageManager->getStreamingUrl($lesson->video_pcloud_file_id, $lesson->video_mega_path);
            }
        }

        return $this->render('admin/courses/view', [
            'title' => 'View Course',
            'course' => $course,
            'lessons' => $lessons,
            'stats' => $stats
        ]);
    }

    public function lessons($courseId)
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        // Get course information
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, u.email as instructor_email, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('c.id', $courseId)
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/admin/courses')->with('error', 'Course not found');
        }

        // Get all lessons for this course with pagination (admin can view all lessons regardless of course status)
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 50; // Show 50 lessons per page for admin view
        
        $total = $db->table('lessons')
            ->where('course_id', $courseId)
            ->countAllResults();
            
        $lessons = $db->table('lessons')
            ->where('course_id', $courseId)
            ->orderBy('order_no', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResult();
            
        // Get streaming URLs for lessons with videos
        $videoStorageManager = new \App\Services\VideoStorageManager();
        foreach ($lessons as $lesson) {
            if (!empty($lesson->video_pcloud_file_id)) {
                $lesson->streaming_url = $videoStorageManager->getStreamingUrl($lesson->video_pcloud_file_id, $lesson->video_mega_path);
            }
        }
            
        // Create pagination
        $pager = service('pager');
        $pager->setPath("admin/courses/{$courseId}/lessons");
        $pager->makeLinks($total, $perPage, $page);

        return $this->render('admin/courses/lessons', [
            'title' => 'Course Lessons',
            'course' => $course,
            'lessons' => $lessons,
            'pager' => $pager,
            'total' => $total,
            'currentPage' => $page
        ]);
    }
} 