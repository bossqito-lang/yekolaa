<?php

namespace App\Controllers;

class Enrollment extends BaseController
{
    public function showEnrollmentForm($courseId)
    {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Vous devez être connecté pour vous inscrire à un cours.');
        }

        $db = \Config\Database::connect();
        
        // Get course information
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('c.id', $courseId)
            ->where('c.status', 'published')
            ->get()
            ->getRow();

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Cours non trouvé.');
        }

        return $this->render('enrollment/form', ['course' => $course]);
    }

    public function enroll($courseId)
    {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Vous devez être connecté pour vous inscrire à un cours.');
        }

        $db = \Config\Database::connect();
        
        // Get course information
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('c.id', $courseId)
            ->where('c.status', 'published')
            ->get()
            ->getRow();

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Cours non trouvé.');
        }

        $userId = session()->get('user_id');

        // Check if user is already enrolled
        $existingEnrollment = $db->table('enrollments')
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->get()
            ->getRow();

        if ($existingEnrollment) {
            return redirect()->to('/student/course/' . $courseId)->with('info', 'Vous êtes déjà inscrit à ce cours.');
        }

        // Handle free courses
        if ($course->price == 0) {
            // Enroll directly for free courses
            $enrollmentData = [
                'user_id' => $userId,
                'course_id' => $courseId,
                'status' => 'active',
                'enrolled_at' => date('Y-m-d H:i:s'),
                'payment_status' => 'completed',
                'amount_paid' => 0
            ];

            $db->table('enrollments')->insert($enrollmentData);

            return redirect()->to('/student/course/' . $courseId)->with('success', 'Inscription réussie ! Vous pouvez maintenant accéder au cours.');
        }

        // For paid courses, redirect to payment
        return redirect()->to('/payment/course/' . $courseId);
    }

    public function success()
    {
        return $this->render('enrollment/success');
    }

    public function cancel()
    {
        return $this->render('enrollment/cancel');
    }
} 