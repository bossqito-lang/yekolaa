<?php

namespace App\Controllers;

use App\Services\MaxiCashService;
use Config\MaxiCash as MaxiCashConfig;

class Payment extends BaseController
{
    protected $maxiCashService;
    protected $maxiCashConfig;

    public function __construct()
    {
        $this->maxiCashService = new MaxiCashService();
        $this->maxiCashConfig = new MaxiCashConfig();
    }

    public function course($courseId)
    {
        $this->requireAuth();
        
        $db = \Config\Database::connect();
        
        // Get course details
        $course = $db->table('courses c')
            ->select('c.*, u.name as instructor_name, cat.name as category_name')
            ->join('users u', 'u.id = c.instructor_id')
            ->join('categories cat', 'cat.id = c.category_id', 'left')
            ->where('c.id', $courseId)
            ->where('c.status', 'published')
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found or not available');
        }
        
        // Check if user is already enrolled
        $userId = session()->get('user_id');
        $isEnrolled = $db->table('enrollments')
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->where('status', 'active')
            ->countAllResults() > 0;
            
        if ($isEnrolled) {
            return redirect()->to('/course/' . $course->slug)->with('info', 'You are already enrolled in this course');
        }
        
        return $this->render('payment/course', [
            'title' => 'Purchase Course',
            'course' => $course,
            'isEnrolled' => $isEnrolled,
            'maxiCashConfig' => $this->maxiCashConfig
        ]);
    }
    
    public function processCoursePayment($courseId)
    {
        $this->requireAuth();
        
        $db = \Config\Database::connect();
        
        // Get course details
        $course = $db->table('courses')
            ->where('id', $courseId)
            ->where('status', 'published')
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }
        
        $userId = session()->get('user_id');
        $paymentMethod = $this->request->getPost('payment_method');
        $amount = $course->price;
        
        // Generate unique reference
        $reference = 'COURSE_' . $courseId . '_' . $userId . '_' . time();
        
        try {
            if ($paymentMethod === 'maxicash_mobile') {
                // Process MaxiCash mobile money payment
                $payType = $this->request->getPost('pay_type');
                $phone = $this->request->getPost('phone');
                
                $paymentData = [
                    'amount' => $amount,
                    'currency' => $this->maxiCashConfig->defaultCurrency,
                    'reference' => $reference,
                    'phone' => $phone,
                    'pay_type' => $payType,
                    'user_id' => $userId,
                    'course_id' => $courseId
                ];
                
                $response = $this->maxiCashService->payNowSync($paymentData);
                
                if ($response['ResponseStatus'] === 'Success') {
                    // Create enrollment and payment records
                    $this->createEnrollmentAndPayment($db, $userId, $courseId, $amount, $reference, $response['TransactionID']);
                    return redirect()->to('/payment/success')->with('success', 'Payment successful! You are now enrolled in the course.');
                } else {
                    return redirect()->back()->with('error', 'Payment failed: ' . ($response['ResponseError'] ?? 'Unknown error'));
                }
                
            } elseif ($paymentMethod === 'maxicash_card') {
                // Process MaxiCash credit card payment
                $paymentData = [
                    'amount' => $amount,
                    'currency' => $this->maxiCashConfig->defaultCurrency,
                    'reference' => $reference,
                    'phone' => $this->request->getPost('phone'),
                    'email' => $this->request->getPost('email'),
                    'first_name' => $this->request->getPost('first_name'),
                    'last_name' => $this->request->getPost('last_name'),
                    'card_number' => $this->request->getPost('card_number'),
                    'card_expiry' => $this->request->getPost('card_expiry'),
                    'card_cvv' => $this->request->getPost('card_cvv'),
                    'success_url' => base_url('payment/success'),
                    'failure_url' => base_url('payment/cancel'),
                    'cancel_url' => base_url('payment/cancel'),
                    'notify_url' => base_url('payment/maxicash/webhook'),
                    'language' => 'en',
                    'user_id' => $userId,
                    'course_id' => $courseId
                ];
                
                $response = $this->maxiCashService->payCreditCard($paymentData);
                
                if ($response['ResponseStatus'] === 'pending') {
                    // Redirect to payment link for credit card
                    return redirect()->to($response['ResponseData']);
                } else {
                    return redirect()->back()->with('error', 'Payment failed: ' . ($response['ResponseError'] ?? 'Unknown error'));
                }
                
            } else {
                // Fallback to original payment method
                return $this->processLegacyPayment($db, $userId, $courseId, $amount, $paymentMethod);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Payment processing error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Payment failed. Please try again.');
        }
    }
    
    private function createEnrollmentAndPayment($db, $userId, $courseId, $amount, $reference, $transactionId)
    {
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
            'amount' => $amount,
            'payment_method' => 'maxicash',
            'payment_status' => 'completed',
            'transaction_id' => $transactionId,
            'reference' => $reference,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $db->table('payments')->insert($paymentData);
    }
    
    private function processLegacyPayment($db, $userId, $courseId, $amount, $paymentMethod)
    {
        // Original payment processing logic
        try {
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
                'amount' => $amount,
                'payment_method' => $paymentMethod,
                'payment_status' => 'completed',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db->table('payments')->insert($paymentData);
            
            return redirect()->to('/payment/success')->with('success', 'Payment successful! You are now enrolled in the course.');
            
        } catch (\Exception $e) {
            log_message('error', 'Legacy payment processing error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Payment failed. Please try again.');
        }
    }
    
    public function success()
    {
        return $this->render('payment/success', [
            'title' => 'Payment Successful'
        ]);
    }
    
    public function cancel()
    {
        return $this->render('payment/cancel', [
            'title' => 'Payment Cancelled'
        ]);
    }
    
    public function stripeWebhook()
    {
        // Handle Stripe webhook
        log_message('info', 'Stripe webhook received');
        return $this->response->setJSON(['status' => 'success']);
    }
    
    public function paypalWebhook()
    {
        // Handle PayPal webhook
        log_message('info', 'PayPal webhook received');
        return $this->response->setJSON(['status' => 'success']);
    }
    
    public function maxicashWebhook()
    {
        // Handle MaxiCash webhook
        $input = $this->request->getJSON(true);
        
        log_message('info', 'MaxiCash webhook received: ' . json_encode($input));
        
        // Process webhook data
        if (isset($input['Reference']) && isset($input['ResponseStatus'])) {
            $reference = $input['Reference'];
            $status = $input['ResponseStatus'];
            $transactionId = $input['TransactionID'] ?? null;
            
            // Update payment log
            $db = \Config\Database::connect();
            $db->table('maxicash_logs')
                ->where('reference', $reference)
                ->update([
                    'status' => strtolower($status),
                    'transaction_id' => $transactionId,
                    'response_data' => json_encode($input),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            
            // If payment successful, create enrollment
            if ($status === 'Success') {
                $log = $db->table('maxicash_logs')
                    ->where('reference', $reference)
                    ->get()
                    ->getRow();
                
                if ($log && $log->user_id && $log->course_id) {
                    $this->createEnrollmentAndPayment($db, $log->user_id, $log->course_id, $log->amount, $reference, $transactionId);
                }
            }
        }
        
        return $this->response->setJSON(['status' => 'success']);
    }
    
    public function checkPaymentStatus($reference)
    {
        try {
            $response = $this->maxiCashService->checkPaymentStatus($reference);
            return $this->response->setJSON($response);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }
} 