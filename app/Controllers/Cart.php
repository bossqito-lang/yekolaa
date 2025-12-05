<?php

namespace App\Controllers;

class Cart extends BaseController
{
    public function index()
    {
        $this->requireAuth();
        
        $cart = session()->get('cart') ?? [];
        $db = \Config\Database::connect();
        
        // Get course details for items in cart
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $courseId => $quantity) {
            $course = $db->table('courses c')
                ->select('c.*, u.name as instructor_name, cat.name as category_name')
                ->join('users u', 'u.id = c.instructor_id')
                ->join('categories cat', 'cat.id = c.category_id', 'left')
                ->where('c.id', $courseId)
                ->where('c.status', 'published')
                ->get()
                ->getRow();
                
            if ($course) {
                $cartItems[] = [
                    'course' => $course,
                    'quantity' => $quantity,
                    'subtotal' => $course->price * $quantity
                ];
                $total += $course->price * $quantity;
            }
        }
        
        return $this->render('cart/index', [
            'title' => 'Shopping Cart',
            'cartItems' => $cartItems,
            'total' => $total,
            'itemCount' => count($cartItems)
        ]);
    }
    
    public function add($courseId)
    {
        $this->requireAuth();
        
        $db = \Config\Database::connect();
        
        // Check if course exists and is published
        $course = $db->table('courses')
            ->where('id', $courseId)
            ->where('status', 'published')
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->back()->with('error', 'Course not found or not available');
        }
        
        // Check if user is already enrolled
        $userId = session()->get('user_id');
        $isEnrolled = $db->table('enrollments')
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->countAllResults() > 0;
            
        if ($isEnrolled) {
            return redirect()->back()->with('error', 'You are already enrolled in this course');
        }
        
        // Get current cart
        $cart = session()->get('cart') ?? [];
        
        // Add course to cart (courses are unique, so quantity is always 1)
        $cart[$courseId] = 1;
        
        // Save cart to session
        session()->set('cart', $cart);
        
        return redirect()->back()->with('success', 'Course added to cart successfully');
    }
    
    public function remove($courseId)
    {
        $this->requireAuth();
        
        $cart = session()->get('cart') ?? [];
        
        if (isset($cart[$courseId])) {
            unset($cart[$courseId]);
            session()->set('cart', $cart);
            return redirect()->back()->with('success', 'Course removed from cart');
        }
        
        return redirect()->back()->with('error', 'Course not found in cart');
    }
    
    public function clear()
    {
        $this->requireAuth();
        
        session()->remove('cart');
        return redirect()->back()->with('success', 'Cart cleared successfully');
    }
    
    public function checkout()
    {
        $this->requireAuth();
        
        $cart = session()->get('cart') ?? [];
        
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty');
        }
        
        $db = \Config\Database::connect();
        
        // Get course details for items in cart
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $courseId => $quantity) {
            $course = $db->table('courses c')
                ->select('c.*, u.name as instructor_name, cat.name as category_name')
                ->join('users u', 'u.id = c.instructor_id')
                ->join('categories cat', 'cat.id = c.category_id', 'left')
                ->where('c.id', $courseId)
                ->where('c.status', 'published')
                ->get()
                ->getRow();
                
            if ($course) {
                $cartItems[] = [
                    'course' => $course,
                    'quantity' => $quantity,
                    'subtotal' => $course->price * $quantity
                ];
                $total += $course->price * $quantity;
            }
        }
        
        if (empty($cartItems)) {
            return redirect()->to('/cart')->with('error', 'No valid courses in cart');
        }
        
        return $this->render('cart/checkout', [
            'title' => 'Checkout',
            'cartItems' => $cartItems,
            'total' => $total,
            'itemCount' => count($cartItems)
        ]);
    }
    
    public function processCheckout()
    {
        $this->requireAuth();
        
        $cart = session()->get('cart') ?? [];
        
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty');
        }
        
        $paymentMethod = $this->request->getPost('payment_method');
        $userId = session()->get('user_id');
        $db = \Config\Database::connect();
        
        try {
            $db->transStart();
            
            $total = 0;
            $enrolledCourses = [];
            
            // Process each course in cart
            foreach ($cart as $courseId => $quantity) {
                $course = $db->table('courses')
                    ->where('id', $courseId)
                    ->where('status', 'published')
                    ->get()
                    ->getRow();
                    
                if (!$course) {
                    continue;
                }
                
                // Check if already enrolled
                $isEnrolled = $db->table('enrollments')
                    ->where('user_id', $userId)
                    ->where('course_id', $courseId)
                    ->where('status', 'active')
                    ->countAllResults() > 0;
                    
                if ($isEnrolled) {
                    continue;
                }
                
                // Create enrollment
                $enrollmentData = [
                    'user_id' => $userId,
                    'course_id' => $courseId,
                    'enrolled_at' => date('Y-m-d H:i:s'),
                    'status' => 'active'
                ];
                
                $enrollmentId = $db->table('enrollments')->insert($enrollmentData);
                
                // Create payment record
                $paymentData = [
                    'user_id' => $userId,
                    'course_id' => $courseId,
                    'enrollment_id' => $enrollmentId,
                    'amount' => $course->price,
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'completed',
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                $db->table('payments')->insert($paymentData);
                
                $total += $course->price;
                $enrolledCourses[] = $course->title;
            }
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Checkout failed. Please try again.');
            }
            
            // Clear cart
            session()->remove('cart');
            
            return redirect()->to('/cart/success')->with('success', 'Checkout completed successfully! You are now enrolled in ' . count($enrolledCourses) . ' course(s).');
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Checkout error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Checkout failed. Please try again.');
        }
    }
    
    public function success()
    {
        $this->requireAuth();
        
        return $this->render('cart/success', [
            'title' => 'Checkout Successful'
        ]);
    }
} 