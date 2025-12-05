<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Temporary: Use dummy data to test if the view system works
        $featuredCourses = [
            (object)[
                'id' => 1,
                'title' => 'Complete Web Development Bootcamp',
                'description' => 'Learn HTML, CSS, JavaScript, React, Node.js and more!',
                'thumbnail' => 'https://via.placeholder.com/300x200/667eea/ffffff?text=Web+Development',
                'price' => 89.99,
                'instructor_name' => 'John Doe',
                'category_name' => 'Development'
            ]
        ];

        $categories = [
            (object)[
                'id' => 1,
                'name' => 'Development',
                'course_count' => 5
            ],
            (object)[
                'id' => 2,
                'name' => 'Business',
                'course_count' => 3
            ]
        ];

        $stats = [
            'total_courses' => 10,
            'total_students' => 1000,
            'total_instructors' => 50,
            'total_enrollments' => 5000,
        ];

        return $this->render('home/index', [
            'featuredCourses' => $featuredCourses,
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    public function courses()
    {
        $db = \Config\Database::connect();
        
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');
        $instructor = $this->request->getGet('instructor');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 12;

        $query = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('c.status', 'published');

        if ($category) {
            $query->where('cat.slug', $category);
        }

        if ($instructor) {
            $query->where('c.instructor_id', $instructor);
        }

        if ($search) {
            $query->like('c.title', $search)
                  ->orLike('c.description', $search)
                  ->orLike('u.name', $search);
        }

        $total = $query->countAllResults(false);
        $courses = $query->orderBy('c.created_at', 'DESC')
                        ->limit($perPage, ($page - 1) * $perPage)
                        ->get()
                        ->getResult();

        // Fix thumbnail URLs using pCloud or local storage
        foreach ($courses as $course) {
            $course->thumbnail_url = $this->getCourseThumbnailUrl($course);
        }

        $pager = service('pager');
        $pager->setPath('courses');
        $pager->makeLinks($total, $perPage, $page);

        return $this->render('courses/index', [
            'courses' => $courses,
            'pager' => $pager,
            'category' => $category,
            'search' => $search,
            'instructor' => $instructor,
        ]);
    }

    public function course($slug)
    {
        $db = \Config\Database::connect();
        
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, u.bio as instructor_bio, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('c.slug', $slug)
            ->where('c.status', 'published')
            ->get()
            ->getRow();

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }

        // Set thumbnail URL using pCloud or local storage
        $course->thumbnail_url = $this->getCourseThumbnailUrl($course);

        // Get lessons
        $lessons = $db->table('lessons')
            ->where('course_id', $course->id)
            ->where('status', 'published')
            ->orderBy('order_no', 'ASC')
            ->get()
            ->getResult();

        // Get reviews
        $reviews = $db->table('course_reviews r')
            ->select('r.*, u.name as user_name')
            ->join('users u', 'u.id = r.user_id')
            ->where('r.course_id', $course->id)
            ->orderBy('r.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();

        // Check if user is enrolled
        $isEnrolled = false;
        if ($this->isLoggedIn()) {
            $enrollment = $db->table('enrollments')
                ->where('user_id', session()->get('user_id'))
                ->where('course_id', $course->id)
                ->where('status', 'active')
                ->get()
                ->getRow();
            $isEnrolled = $enrollment !== null;
        }

        return $this->render('courses/view', [
            'course' => $course,
            'lessons' => $lessons,
            'reviews' => $reviews,
            'isEnrolled' => $isEnrolled,
        ]);
    }

    public function instructors()
    {
        $db = \Config\Database::connect();
        
        $search = $this->request->getGet('search');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 12;

        $query = $db->table('users u')
            ->select('u.*, COUNT(c.id) as total_courses, AVG(cr.rating) as avg_rating, COUNT(DISTINCT e.user_id) as total_students')
            ->join('courses c', 'c.instructor_id = u.id', 'left')
            ->join('course_reviews cr', 'cr.course_id = c.id', 'left')
            ->join('enrollments e', 'e.course_id = c.id', 'left')
            ->where('u.role', 'instructor')
            ->where('u.status', 'active')
            ->groupBy('u.id');

        if ($search) {
            $query->like('u.name', $search)
                  ->orLike('u.bio', $search);
        }

        $total = $query->countAllResults(false);
        $instructors = $query->orderBy('u.name', 'ASC')
                            ->limit($perPage, ($page - 1) * $perPage)
                            ->get()
                            ->getResult();

        $pager = service('pager');
        $pager->setPath('instructors');
        $pager->makeLinks($total, $perPage, $page);

        return $this->render('instructors/index', [
            'instructors' => $instructors,
            'pager' => $pager,
            'search' => $search,
        ]);
    }
} 