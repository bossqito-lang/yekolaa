<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Class Purchases
 * Handles admin purchase management functionality
 */
class Purchases extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->requireAdminAccess();
    }

    /**
     * Display all paid courses and purchases
     */
    public function index()
    {
        
        $db = \Config\Database::connect();
        
        // Get filter parameters
        $instructor = $this->request->getGet('instructor');
        $course = $this->request->getGet('course');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $status = $this->request->getGet('status');
        
        // Build query for paid enrollments
        $query = $db->table('enrollments e')
            ->select('e.*, c.title as course_title, c.slug as course_slug, c.thumbnail, u.name as student_name, u.email as student_email, i.name as instructor_name, i.id as instructor_id')
            ->join('courses c', 'c.id = e.course_id')
            ->join('users u', 'u.id = e.user_id')
            ->join('users i', 'i.id = c.instructor_id')
            ->where('e.payment_status', 'paid')
            ->where('e.amount_paid >', 0);
        
        // Apply filters
        if ($instructor) {
            $query->where('i.id', $instructor);
        }
        if ($course) {
            $query->where('c.id', $course);
        }
        if ($dateFrom) {
            $query->where('e.payment_date >=', $dateFrom . ' 00:00:00');
        }
        if ($dateTo) {
            $query->where('e.payment_date <=', $dateTo . ' 23:59:59');
        }
        if ($status) {
            $query->where('e.status', $status);
        }
        
        $purchases = $query->orderBy('e.payment_date', 'DESC')->get()->getResult();
        
        // Get instructors for filter
        $instructors = $db->table('users')
            ->select('id, name')
            ->where('role', 'instructor')
            ->orderBy('name')
            ->get()
            ->getResult();
        
        // Get courses for filter
        $courses = $db->table('courses')
            ->select('id, title')
            ->where('price >', 0)
            ->orderBy('title')
            ->get()
            ->getResult();
        
        // Calculate statistics
        $totalRevenue = $db->table('enrollments')
            ->selectSum('amount_paid')
            ->where('payment_status', 'paid')
            ->where('amount_paid >', 0)
            ->get()
            ->getRow()
            ->amount_paid ?? 0;
        
        $totalPurchases = $db->table('enrollments')
            ->where('payment_status', 'paid')
            ->where('amount_paid >', 0)
            ->countAllResults();
        
        $thisMonthRevenue = $db->table('enrollments')
            ->selectSum('amount_paid')
            ->where('payment_status', 'paid')
            ->where('amount_paid >', 0)
            ->where('payment_date >=', date('Y-m-01 00:00:00'))
            ->get()
            ->getRow()
            ->amount_paid ?? 0;
        
        return $this->render('admin/purchases/index', [
            'purchases' => $purchases,
            'instructors' => $instructors,
            'courses' => $courses,
            'filters' => [
                'instructor' => $instructor,
                'course' => $course,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'status' => $status
            ],
            'stats' => [
                'total_revenue' => $totalRevenue,
                'total_purchases' => $totalPurchases,
                'this_month_revenue' => $thisMonthRevenue
            ]
        ]);
    }

    /**
     * Generate and download invoice for a purchase
     */
    public function downloadInvoice($enrollmentId)
    {
        $db = \Config\Database::connect();
        
        // Get enrollment details
        $enrollment = $db->table('enrollments e')
            ->select('e.*, c.title as course_title, c.description as course_description, u.name as student_name, u.email as student_email, u.address as student_address, i.name as instructor_name, i.email as instructor_email')
            ->join('courses c', 'c.id = e.course_id')
            ->join('users u', 'u.id = e.user_id')
            ->join('users i', 'i.id = c.instructor_id')
            ->where('e.id', $enrollmentId)
            ->where('e.payment_status', 'paid')
            ->get()
            ->getRow();
        
        if (!$enrollment) {
            return redirect()->back()->with('error', 'Purchase not found');
        }
        
        // Generate invoice number if not exists
        if (empty($enrollment->invoice_number)) {
            $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad($enrollmentId, 6, '0', STR_PAD_LEFT);
            $db->table('enrollments')->where('id', $enrollmentId)->update(['invoice_number' => $invoiceNumber]);
            $enrollment->invoice_number = $invoiceNumber;
        }
        
        // Create invoice data
        $invoiceData = [
            'invoice_number' => $enrollment->invoice_number,
            'purchase_date' => $enrollment->payment_date,
            'student_name' => $enrollment->student_name,
            'student_email' => $enrollment->student_email,
            'student_address' => $enrollment->student_address,
            'course_title' => $enrollment->course_title,
            'course_description' => $enrollment->course_description,
            'instructor_name' => $enrollment->instructor_name,
            'amount' => $enrollment->amount_paid,
            'payment_method' => $enrollment->payment_method,
            'transaction_id' => $enrollment->transaction_id,
            'currency' => 'USD'
        ];
        
        // Generate PDF invoice
        $pdf = $this->generateInvoicePDF($invoiceData);
        
        // Set headers for download
        $filename = 'Invoice-' . $enrollment->invoice_number . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdf);
    }

    /**
     * Generate invoice PDF
     */
    private function generateInvoicePDF($data)
    {
        // This is a simplified PDF generation
        // In a real application, you'd use a library like TCPDF or DOMPDF
        
        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
                .invoice-details { margin-bottom: 30px; }
                .customer-details { margin-bottom: 30px; }
                .items-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
                .items-table th, .items-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                .total { text-align: right; font-weight: bold; font-size: 18px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>INVOICE</h1>
                <h2>Yekolaa Learning Platform</h2>
            </div>
            
            <div class="invoice-details">
                <strong>Invoice Number:</strong> ' . $data['invoice_number'] . '<br>
                <strong>Date:</strong> ' . date('F d, Y', strtotime($data['purchase_date'])) . '<br>
                <strong>Transaction ID:</strong> ' . $data['transaction_id'] . '
            </div>
            
            <div class="customer-details">
                <strong>Bill To:</strong><br>
                ' . $data['student_name'] . '<br>
                ' . $data['student_email'] . '<br>
                ' . ($data['student_address'] ?? '') . '
            </div>
            
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Instructor</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>' . $data['course_title'] . '</td>
                        <td>' . $data['instructor_name'] . '</td>
                        <td>$' . number_format($data['amount'], 2) . '</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="total">
                Total: $' . number_format($data['amount'], 2) . '
            </div>
            
            <div style="margin-top: 50px; text-align: center; color: #666;">
                <p>Thank you for your purchase!</p>
                <p>This is an automatically generated invoice.</p>
            </div>
        </body>
        </html>';
        
        // For now, return HTML (in production, convert to PDF)
        return $html;
    }

    /**
     * Generate purchase report
     */
    public function generateReport()
    {
        $db = \Config\Database::connect();
        
        $reportType = $this->request->getPost('report_type');
        $dateFrom = $this->request->getPost('date_from');
        $dateTo = $this->request->getPost('date_to');
        $instructor = $this->request->getPost('instructor');
        $format = $this->request->getPost('format', 'pdf');
        
        // Build query based on report type
        $query = $db->table('enrollments e')
            ->select('e.*, c.title as course_title, u.name as student_name, u.email as student_email, i.name as instructor_name')
            ->join('courses c', 'c.id = e.course_id')
            ->join('users u', 'u.id = e.user_id')
            ->join('users i', 'i.id = c.instructor_id')
            ->where('e.payment_status', 'paid')
            ->where('e.amount_paid >', 0);
        
        if ($dateFrom) {
            $query->where('e.payment_date >=', $dateFrom . ' 00:00:00');
        }
        if ($dateTo) {
            $query->where('e.payment_date <=', $dateTo . ' 23:59:59');
        }
        if ($instructor) {
            $query->where('i.id', $instructor);
        }
        
        $data = $query->orderBy('e.payment_date', 'DESC')->get()->getResult();
        
        // Generate report based on type
        switch ($reportType) {
            case 'sales_summary':
                $report = $this->generateSalesSummaryReport($data, $dateFrom, $dateTo);
                break;
            case 'instructor_performance':
                $report = $this->generateInstructorPerformanceReport($data, $dateFrom, $dateTo);
                break;
            case 'course_performance':
                $report = $this->generateCoursePerformanceReport($data, $dateFrom, $dateTo);
                break;
            default:
                $report = $this->generateDetailedReport($data, $dateFrom, $dateTo);
        }
        
        if ($format === 'excel') {
            return $this->generateExcelReport($report, $reportType);
        } else {
            return $this->generatePDFReport($report, $reportType);
        }
    }

    /**
     * View purchase statement
     */
    public function statement($instructorId = null, $courseId = null)
    {
        $db = \Config\Database::connect();
        
        $dateFrom = $this->request->getGet('date_from', date('Y-m-01'));
        $dateTo = $this->request->getGet('date_to', date('Y-m-d'));
        
        $query = $db->table('enrollments e')
            ->select('e.*, c.title as course_title, u.name as student_name, i.name as instructor_name')
            ->join('courses c', 'c.id = e.course_id')
            ->join('users u', 'u.id = e.user_id')
            ->join('users i', 'i.id = c.instructor_id')
            ->where('e.payment_status', 'paid')
            ->where('e.amount_paid >', 0)
            ->where('e.payment_date >=', $dateFrom . ' 00:00:00')
            ->where('e.payment_date <=', $dateTo . ' 23:59:59');
        
        if ($instructorId) {
            $query->where('i.id', $instructorId);
        }
        if ($courseId) {
            $query->where('c.id', $courseId);
        }
        
        $purchases = $query->orderBy('e.payment_date', 'DESC')->get()->getResult();
        
        // Calculate totals
        $totalRevenue = array_sum(array_column($purchases, 'amount_paid'));
        $totalPurchases = count($purchases);
        
        // Group by instructor if no specific instructor
        $instructorStats = [];
        if (!$instructorId) {
            foreach ($purchases as $purchase) {
                $instructorName = $purchase->instructor_name;
                if (!isset($instructorStats[$instructorName])) {
                    $instructorStats[$instructorName] = [
                        'revenue' => 0,
                        'purchases' => 0
                    ];
                }
                $instructorStats[$instructorName]['revenue'] += $purchase->amount_paid;
                $instructorStats[$instructorName]['purchases']++;
            }
        }
        
        return $this->render('admin/purchases/statement', [
            'purchases' => $purchases,
            'instructorStats' => $instructorStats,
            'totalRevenue' => $totalRevenue,
            'totalPurchases' => $totalPurchases,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'instructorId' => $instructorId,
            'courseId' => $courseId
        ]);
    }

    /**
     * View purchases by instructor
     */
    public function byInstructor($instructorId = null)
    {
        $db = \Config\Database::connect();
        
        if ($instructorId) {
            // Specific instructor
            $instructor = $db->table('users')->where('id', $instructorId)->where('role', 'instructor')->get()->getRow();
            if (!$instructor) {
                return redirect()->back()->with('error', 'Instructor not found');
            }
            
            $purchases = $db->table('enrollments e')
                ->select('e.*, c.title as course_title, u.name as student_name, u.email as student_email')
                ->join('courses c', 'c.id = e.course_id')
                ->join('users u', 'u.id = e.user_id')
                ->where('c.instructor_id', $instructorId)
                ->where('e.payment_status', 'paid')
                ->where('e.amount_paid >', 0)
                ->orderBy('e.payment_date', 'DESC')
                ->get()
                ->getResult();
            
            $totalRevenue = array_sum(array_column($purchases, 'amount_paid'));
            $totalPurchases = count($purchases);
            
            return $this->render('admin/purchases/instructor', [
                'instructor' => $instructor,
                'purchases' => $purchases,
                'totalRevenue' => $totalRevenue,
                'totalPurchases' => $totalPurchases
            ]);
        } else {
            // All instructors summary
            $instructors = $db->table('users u')
                ->select('u.id, u.name, u.email, COUNT(e.id) as total_purchases, SUM(e.amount_paid) as total_revenue')
                ->join('courses c', 'c.instructor_id = u.id')
                ->join('enrollments e', 'e.course_id = c.id')
                ->where('u.role', 'instructor')
                ->where('e.payment_status', 'paid')
                ->where('e.amount_paid >', 0)
                ->groupBy('u.id')
                ->orderBy('total_revenue', 'DESC')
                ->get()
                ->getResult();
            
            return $this->render('admin/purchases/instructors', [
                'instructors' => $instructors
            ]);
        }
    }

    /**
     * View purchases by course
     */
    public function byCourse($courseId = null)
    {
        $db = \Config\Database::connect();
        
        if ($courseId) {
            // Specific course
            $course = $db->table('courses c')
                ->select('c.*, u.name as instructor_name')
                ->join('users u', 'u.id = c.instructor_id')
                ->where('c.id', $courseId)
                ->get()
                ->getRow();
            
            if (!$course) {
                return redirect()->back()->with('error', 'Course not found');
            }
            
            $purchases = $db->table('enrollments e')
                ->select('e.*, u.name as student_name, u.email as student_email')
                ->join('users u', 'u.id = e.user_id')
                ->where('e.course_id', $courseId)
                ->where('e.payment_status', 'paid')
                ->where('e.amount_paid >', 0)
                ->orderBy('e.payment_date', 'DESC')
                ->get()
                ->getResult();
            
            $totalRevenue = array_sum(array_column($purchases, 'amount_paid'));
            $totalPurchases = count($purchases);
            
            return $this->render('admin/purchases/course', [
                'course' => $course,
                'purchases' => $purchases,
                'totalRevenue' => $totalRevenue,
                'totalPurchases' => $totalPurchases
            ]);
        } else {
            // All courses summary
            $courses = $db->table('courses c')
                ->select('c.id, c.title, c.price, u.name as instructor_name, u.id as instructor_id, COUNT(e.id) as total_purchases, SUM(e.amount_paid) as total_revenue')
                ->join('users u', 'u.id = c.instructor_id')
                ->join('enrollments e', 'e.course_id = c.id')
                ->where('e.payment_status', 'paid')
                ->where('e.amount_paid >', 0)
                ->groupBy('c.id')
                ->orderBy('total_revenue', 'DESC')
                ->get()
                ->getResult();
            
            return $this->render('admin/purchases/courses', [
                'courses' => $courses
            ]);
        }
    }

    /**
     * Send purchase confirmation email
     */
    public function sendPurchaseEmail($enrollmentId)
    {
        $db = \Config\Database::connect();
        
        $enrollment = $db->table('enrollments e')
            ->select('e.*, c.title as course_title, u.name as student_name, u.email as student_email, i.name as instructor_name')
            ->join('courses c', 'c.id = e.course_id')
            ->join('users u', 'u.id = e.user_id')
            ->join('users i', 'i.id = c.instructor_id')
            ->where('e.id', $enrollmentId)
            ->where('e.payment_status', 'paid')
            ->get()
            ->getRow();
        
        if (!$enrollment) {
            return $this->response->setJSON(['error' => 'Purchase not found']);
        }
        
        // Send email
        $emailSent = $this->sendPurchaseConfirmationEmail($enrollment);
        
        if ($emailSent) {
            return $this->response->setJSON(['success' => true, 'message' => 'Purchase confirmation email sent successfully']);
        } else {
            return $this->response->setJSON(['error' => 'Failed to send email']);
        }
    }

    /**
     * Send purchase confirmation email
     */
    private function sendPurchaseConfirmationEmail($enrollment)
    {
        $email = \Config\Services::email();
        
        $subject = 'Purchase Confirmation - ' . $enrollment->course_title;
        
        $message = "
        Dear {$enrollment->student_name},
        
        Thank you for your purchase! Your enrollment has been confirmed.
        
        Course Details:
        - Course: {$enrollment->course_title}
        - Instructor: {$enrollment->instructor_name}
        - Amount Paid: $" . number_format($enrollment->amount_paid, 2) . "
        - Transaction ID: {$enrollment->transaction_id}
        - Purchase Date: " . date('F d, Y', strtotime($enrollment->payment_date)) . "
        
        You can now access your course at: " . base_url('student/course/' . $enrollment->course_id) . "
        
        If you have any questions, please contact our support team.
        
        Best regards,
        Yekolaa Team
        ";
        
        $email->setFrom('noreply@yekolaa.com', 'Yekolaa Learning Platform');
        $email->setTo($enrollment->student_email);
        $email->setSubject($subject);
        $email->setMessage($message);
        
        $result = $email->send();
        
        // Log email
        $db = \Config\Database::connect();
        $db->table('email_logs')->insert([
            'recipient_email' => $enrollment->student_email,
            'subject' => $subject,
            'body' => $message,
            'status' => $result ? 'sent' : 'failed',
            'sent_at' => $result ? date('Y-m-d H:i:s') : null
        ]);
        
        return $result;
    }

    /**
     * Generate sales summary report
     */
    private function generateSalesSummaryReport($data, $dateFrom, $dateTo)
    {
        $totalRevenue = array_sum(array_column($data, 'amount_paid'));
        $totalPurchases = count($data);
        $uniqueStudents = count(array_unique(array_column($data, 'student_email')));
        $uniqueCourses = count(array_unique(array_column($data, 'course_title')));
        
        return [
            'type' => 'Sales Summary',
            'period' => $dateFrom . ' to ' . $dateTo,
            'total_revenue' => $totalRevenue,
            'total_purchases' => $totalPurchases,
            'unique_students' => $uniqueStudents,
            'unique_courses' => $uniqueCourses,
            'data' => $data
        ];
    }

    /**
     * Generate instructor performance report
     */
    private function generateInstructorPerformanceReport($data, $dateFrom, $dateTo)
    {
        $instructorStats = [];
        
        foreach ($data as $purchase) {
            $instructorName = $purchase->instructor_name;
            if (!isset($instructorStats[$instructorName])) {
                $instructorStats[$instructorName] = [
                    'revenue' => 0,
                    'purchases' => 0,
                    'courses' => []
                ];
            }
            $instructorStats[$instructorName]['revenue'] += $purchase->amount_paid;
            $instructorStats[$instructorName]['purchases']++;
            $instructorStats[$instructorName]['courses'][] = $purchase->course_title;
        }
        
        return [
            'type' => 'Instructor Performance',
            'period' => $dateFrom . ' to ' . $dateTo,
            'instructor_stats' => $instructorStats,
            'data' => $data
        ];
    }

    /**
     * Generate course performance report
     */
    private function generateCoursePerformanceReport($data, $dateFrom, $dateTo)
    {
        $courseStats = [];
        
        foreach ($data as $purchase) {
            $courseTitle = $purchase->course_title;
            if (!isset($courseStats[$courseTitle])) {
                $courseStats[$courseTitle] = [
                    'revenue' => 0,
                    'purchases' => 0,
                    'instructor' => $purchase->instructor_name
                ];
            }
            $courseStats[$courseTitle]['revenue'] += $purchase->amount_paid;
            $courseStats[$courseTitle]['purchases']++;
        }
        
        return [
            'type' => 'Course Performance',
            'period' => $dateFrom . ' to ' . $dateTo,
            'course_stats' => $courseStats,
            'data' => $data
        ];
    }

    /**
     * Generate detailed report
     */
    private function generateDetailedReport($data, $dateFrom, $dateTo)
    {
        return [
            'type' => 'Detailed Purchase Report',
            'period' => $dateFrom . ' to ' . $dateTo,
            'data' => $data
        ];
    }

    /**
     * Generate PDF report
     */
    private function generatePDFReport($report, $reportType)
    {
        // Simplified PDF generation
        $html = '<html><body>';
        $html .= '<h1>' . $report['type'] . '</h1>';
        $html .= '<p>Period: ' . $report['period'] . '</p>';
        
        if (isset($report['total_revenue'])) {
            $html .= '<p>Total Revenue: $' . number_format($report['total_revenue'], 2) . '</p>';
            $html .= '<p>Total Purchases: ' . $report['total_purchases'] . '</p>';
        }
        
        $html .= '</body></html>';
        
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $reportType . '_report.pdf"')
            ->setBody($html);
    }

    /**
     * Generate Excel report
     */
    private function generateExcelReport($report, $reportType)
    {
        // Simplified Excel generation
        $csv = "Report Type,Period\n";
        $csv .= $report['type'] . "," . $report['period'] . "\n\n";
        
        if (isset($report['data'])) {
            $csv .= "Student,Course,Instructor,Amount,Date\n";
            foreach ($report['data'] as $row) {
                $csv .= $row->student_name . "," . $row->course_title . "," . $row->instructor_name . "," . $row->amount_paid . "," . $row->payment_date . "\n";
            }
        }
        
        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $reportType . '_report.csv"')
            ->setBody($csv);
    }
}
