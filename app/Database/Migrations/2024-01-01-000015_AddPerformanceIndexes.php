<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPerformanceIndexes extends Migration
{
    public function up()
    {
        // Add indexes for better query performance
        
        // Lessons table indexes
        $this->db->query('CREATE INDEX idx_lessons_course_created ON lessons(course_id, created_at)');
        $this->db->query('CREATE INDEX idx_lessons_status ON lessons(status)');
        $this->db->query('CREATE INDEX idx_lessons_instructor ON lessons(course_id, status)');
        
        // Courses table indexes
        $this->db->query('CREATE INDEX idx_courses_instructor_status ON courses(instructor_id, status)');
        $this->db->query('CREATE INDEX idx_courses_status_created ON courses(status, created_at)');
        $this->db->query('CREATE INDEX idx_courses_category ON courses(category_id)');
        
        // Users table indexes
        $this->db->query('CREATE INDEX idx_users_role_status ON users(role, status)');
        $this->db->query('CREATE INDEX idx_users_email ON users(email)');
        
        // Enrollments table indexes
        $this->db->query('CREATE INDEX idx_enrollments_course_user ON enrollments(course_id, user_id)');
        $this->db->query('CREATE INDEX idx_enrollments_user ON enrollments(user_id)');
        $this->db->query('CREATE INDEX idx_enrollments_created ON enrollments(created_at)');
        
        // Payments table indexes
        $this->db->query('CREATE INDEX idx_payments_course_status ON payments(course_id, payment_status)');
        $this->db->query('CREATE INDEX idx_payments_user ON payments(user_id)');
        $this->db->query('CREATE INDEX idx_payments_created ON payments(created_at)');
        
        // Course reviews table indexes
        $this->db->query('CREATE INDEX idx_course_reviews_course ON course_reviews(course_id)');
        $this->db->query('CREATE INDEX idx_course_reviews_user ON course_reviews(user_id)');
        $this->db->query('CREATE INDEX idx_course_reviews_rating ON course_reviews(rating)');
    }

    public function down()
    {
        // Remove indexes
        $this->db->query('DROP INDEX idx_lessons_course_created ON lessons');
        $this->db->query('DROP INDEX idx_lessons_status ON lessons');
        $this->db->query('DROP INDEX idx_lessons_instructor ON lessons');
        
        $this->db->query('DROP INDEX idx_courses_instructor_status ON courses');
        $this->db->query('DROP INDEX idx_courses_status_created ON courses');
        $this->db->query('DROP INDEX idx_courses_category ON courses');
        
        $this->db->query('DROP INDEX idx_users_role_status ON users');
        $this->db->query('DROP INDEX idx_users_email ON users');
        
        $this->db->query('DROP INDEX idx_enrollments_course_user ON enrollments');
        $this->db->query('DROP INDEX idx_enrollments_user ON enrollments');
        $this->db->query('DROP INDEX idx_enrollments_created ON enrollments');
        
        $this->db->query('DROP INDEX idx_payments_course_status ON payments');
        $this->db->query('DROP INDEX idx_payments_user ON payments');
        $this->db->query('DROP INDEX idx_payments_created ON payments');
        
        $this->db->query('DROP INDEX idx_course_reviews_course ON course_reviews');
        $this->db->query('DROP INDEX idx_course_reviews_user ON course_reviews');
        $this->db->query('DROP INDEX idx_course_reviews_rating ON course_reviews');
    }
} 