<?php

namespace App\Controllers;

class Legal extends BaseController
{
    public function terms()
    {
        $db = \Config\Database::connect();
        
        // Get the active terms of service
        $terms = $db->table('legal_documents')
            ->where('type', 'terms_of_service')
            ->where('is_active', 1)
            ->get()
            ->getRow();
            
        if (!$terms) {
            return redirect()->to('/')->with('error', 'Terms of Service not found');
        }
        
        return $this->render('legal/terms', [
            'title' => 'Terms of Service',
            'terms' => $terms
        ]);
    }

    public function privacy()
    {
        $db = \Config\Database::connect();
        
        // Get the active privacy policy
        $privacy = $db->table('legal_documents')
            ->where('type', 'privacy_policy')
            ->where('is_active', 1)
            ->get()
            ->getRow();
            
        if (!$privacy) {
            return redirect()->to('/')->with('error', 'Privacy Policy not found');
        }
        
        return $this->render('legal/privacy', [
            'title' => 'Privacy Policy',
            'privacy' => $privacy
        ]);
    }

    public function refund()
    {
        $db = \Config\Database::connect();
        
        // Get the active refund policy
        $refund = $db->table('legal_documents')
            ->where('type', 'refund_policy')
            ->where('is_active', 1)
            ->get()
            ->getRow();
            
        if (!$refund) {
            return redirect()->to('/')->with('error', 'Refund Policy not found');
        }
        
        return $this->render('legal/refund', [
            'title' => 'Refund Policy',
            'refund' => $refund
        ]);
    }

    public function reportIssue()
    {
        if ($this->request->getMethod() === 'post') {
            $db = \Config\Database::connect();
            
            $type = $this->request->getPost('type');
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            $courseId = $this->request->getPost('course_id');
            $reportedBy = session()->get('user_id');
            
            $result = $db->table('legal_issues')->insert([
                'type' => $type,
                'title' => $title,
                'description' => $description,
                'course_id' => $courseId ?: null,
                'reported_by' => $reportedBy,
                'status' => 'pending',
                'priority' => 'medium',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($result) {
                return redirect()->back()->with('success', 'Issue reported successfully. We will review it shortly.');
            }
            
            return redirect()->back()->with('error', 'Failed to report issue. Please try again.');
        }
        
        return $this->render('legal/report-issue', [
            'title' => 'Report Legal Issue'
        ]);
    }
}
