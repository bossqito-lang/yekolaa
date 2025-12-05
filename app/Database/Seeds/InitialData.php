<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialData extends Seeder
{
    public function run()
    {
        // Create admin user
        $this->createAdminUser();
        
        // Create instructor user
        $this->createInstructorUser();
        
        // Create categories
        $this->createCategories();
        
        // Create test courses
        $this->createTestCourses();
        $this->createTestEnrollments();
        $this->createStorageConfig();
    }

    private function createAdminUser()
    {
        $data = [
            'name' => 'Admin User',
            'email' => 'admin@yekolaa.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('users')->insert($data);
        echo "Admin user created: admin@yekolaa.com / admin123\n";
    }

    private function createInstructorUser()
    {
        $data = [
            'name' => 'Jane Instructor',
            'email' => 'instructor@yekolaa.com',
            'password' => password_hash('instructor123', PASSWORD_DEFAULT),
            'role' => 'instructor',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('users')->insert($data);
        echo "Instructor user created: instructor@yekolaa.com / instructor123\n";
    }

    private function createCategories()
    {
        $categories = [
            ['name' => 'Programming', 'slug' => 'programming', 'description' => 'Learn programming languages and software development'],
            ['name' => 'Design', 'slug' => 'design', 'description' => 'Graphic design, UI/UX, and creative skills'],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Business management, marketing, and entrepreneurship'],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Latest technology trends and innovations'],
            ['name' => 'Language', 'slug' => 'language', 'description' => 'Learn new languages and communication skills'],
            ['name' => 'Music', 'slug' => 'music', 'description' => 'Music production, instruments, and audio engineering'],
            ['name' => 'Photography', 'slug' => 'photography', 'description' => 'Photography techniques and digital editing'],
            ['name' => 'Health & Fitness', 'slug' => 'health-fitness', 'description' => 'Physical fitness, nutrition, and wellness'],
            ['name' => 'Personal Development', 'slug' => 'personal-development', 'description' => 'Self-improvement and life skills'],
            ['name' => 'Academic', 'slug' => 'academic', 'description' => 'Academic subjects and educational content'],
        ];

        foreach ($categories as $category) {
            $category['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('categories')->insert($category);
        }

        echo "Categories created successfully\n";
    }

    private function createTestCourses()
    {
        // Get instructor and category IDs
        $instructor = $this->db->table('users')->where('role', 'instructor')->get()->getRow();
        $programmingCategory = $this->db->table('categories')->where('slug', 'programming')->get()->getRow();
        $designCategory = $this->db->table('categories')->where('slug', 'design')->get()->getRow();
        
        if (!$instructor || !$programmingCategory || !$designCategory) {
            echo "Warning: Could not create test courses - missing instructor or categories\n";
            return;
        }

        $courses = [
            [
                'instructor_id' => $instructor->id,
                'category_id' => $programmingCategory->id,
                'title' => 'Complete Web Development Bootcamp',
                'slug' => 'complete-web-development-bootcamp',
                'description' => 'Learn web development from scratch with HTML, CSS, JavaScript, and modern frameworks. This comprehensive course covers everything you need to become a full-stack developer.',
                'price' => 99.99,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'instructor_id' => $instructor->id,
                'category_id' => $programmingCategory->id,
                'title' => 'Python for Beginners',
                'slug' => 'python-for-beginners',
                'description' => 'Start your programming journey with Python. Learn the fundamentals of programming with this beginner-friendly course.',
                'price' => 49.99,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'instructor_id' => $instructor->id,
                'category_id' => $designCategory->id,
                'title' => 'UI/UX Design Masterclass',
                'slug' => 'ui-ux-design-masterclass',
                'description' => 'Master the art of user interface and user experience design. Learn to create beautiful and functional digital products.',
                'price' => 79.99,
                'status' => 'draft',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'instructor_id' => $instructor->id,
                'category_id' => $programmingCategory->id,
                'title' => 'React.js Advanced Course',
                'slug' => 'react-js-advanced-course',
                'description' => 'Take your React skills to the next level with advanced concepts, state management, and best practices.',
                'price' => 129.99,
                'status' => 'rejected',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];

        foreach ($courses as $course) {
            $this->db->table('courses')->insert($course);
        }

        echo "Test courses created successfully\n";
    }

    private function createStorageConfig()
    {
        // MinIO configuration
        $minioConfig = [
            'storage_type' => 'minio',
            'is_active' => true,
            'is_primary' => true,
            'config_data' => json_encode([
                'endpoint' => 'http://localhost:9000',
                'accessKey' => 'minioadmin',
                'secretKey' => 'minioadmin',
                'bucket' => 'yekolaa-storage',
                'region' => 'us-east-1',
            ]),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // meha.io configuration
        $mehaConfig = [
            'storage_type' => 'meha',
            'is_active' => true,
            'is_primary' => false,
            'config_data' => json_encode([
                'apiKey' => 'your-meha-api-key',
                'apiUrl' => 'https://api.meha.io',
                'bucket' => 'yekolaa-backup',
            ]),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('storage_config')->insert($minioConfig);
        $this->db->table('storage_config')->insert($mehaConfig);

        echo "Storage configuration created successfully\n";
    }
    
    private function createTestEnrollments()
    {
        // Get student and course IDs
        $student = $this->db->table('users')->where('role', 'student')->get()->getRow();
        $course = $this->db->table('courses')->where('title', 'Complete Web Development Bootcamp')->get()->getRow();
        
        if (!$student || !$course) {
            echo "Warning: Could not create test enrollments - missing student or course\n";
            return;
        }

        // Create enrollment
        $enrollmentData = [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => date('Y-m-d H:i:s'),
            'status' => 'active'
        ];
        
        $this->db->table('enrollments')->insert($enrollmentData);
        
        // Create some test lessons for the course
        $lessons = [
            [
                'course_id' => $course->id,
                'title' => 'Introduction to Web Development',
                'description' => 'Learn the basics of web development and what you\'ll be building in this course.',
                'content' => '<p>Welcome to the Complete Web Development Bootcamp! In this lesson, we\'ll cover the fundamentals of web development.</p>',
                'lesson_order' => 1,
                'duration' => '15 min',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'course_id' => $course->id,
                'title' => 'HTML Fundamentals',
                'description' => 'Learn the basics of HTML markup language.',
                'content' => '<p>HTML is the foundation of web development. Learn how to structure web pages with HTML.</p>',
                'lesson_order' => 2,
                'duration' => '25 min',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'course_id' => $course->id,
                'title' => 'CSS Styling',
                'description' => 'Make your web pages beautiful with CSS.',
                'content' => '<p>CSS allows you to style and layout your HTML elements. Learn the basics of CSS styling.</p>',
                'lesson_order' => 3,
                'duration' => '30 min',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        foreach ($lessons as $lesson) {
            $this->db->table('lessons')->insert($lesson);
        }
        
        // Create some test progress
        $lesson1 = $this->db->table('lessons')->where('course_id', $course->id)->where('lesson_order', 1)->get()->getRow();
        if ($lesson1) {
            $progressData = [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'lesson_id' => $lesson1->id,
                'status' => 'completed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('user_progress')->insert($progressData);
        }
        
        echo "Test enrollments and lessons created successfully\n";
    }
} 