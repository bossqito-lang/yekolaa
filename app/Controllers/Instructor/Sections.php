<?php

namespace App\Controllers\Instructor;

use App\Controllers\BaseController;

class Sections extends BaseController
{
    public function index($courseId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course belongs to instructor
        $course = $db->table('courses')
            ->where('id', $courseId)
            ->where('instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/instructor/courses')->with('error', 'Course not found');
        }
        
        // Get sections with lesson counts
        $sections = $db->table('course_sections cs')
            ->select('cs.*, COUNT(l.id) as lesson_count')
            ->join('lessons l', 'l.section_id = cs.id', 'left')
            ->where('cs.course_id', $courseId)
            ->groupBy('cs.id')
            ->orderBy('cs.section_order', 'ASC')
            ->get()
            ->getResult();
        
        return $this->render('instructor/sections/index', [
            'title' => 'Course Sections',
            'course' => $course,
            'sections' => $sections
        ]);
    }

    public function create($courseId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course belongs to instructor
        $course = $db->table('courses')
            ->where('id', $courseId)
            ->where('instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$course) {
            return redirect()->to('/instructor/courses')->with('error', 'Course not found');
        }
        
        return $this->render('instructor/sections/create', [
            'title' => 'Create Section',
            'course' => $course
        ]);
    }

    public function store($courseId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course belongs to instructor
            $course = $db->table('courses')
                ->where('id', $courseId)
                ->where('instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$course) {
                return redirect()->back()->with('error', 'Course not found');
            }
            
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            
            // Validation
            if (empty($title)) {
                return redirect()->back()->with('error', 'Section title is required');
            }
            
            // Get next section order
            $lastSection = $db->table('course_sections')
                ->where('course_id', $courseId)
                ->orderBy('section_order', 'DESC')
                ->get()
                ->getRow();
            
            $sectionOrder = $lastSection ? $lastSection->section_order + 1 : 1;
            
            // Create section
            $sectionData = [
                'course_id' => $courseId,
                'title' => $title,
                'description' => $description,
                'section_order' => $sectionOrder,
                'status' => 'published'
            ];
            
            $result = $db->table('course_sections')->insert($sectionData);
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/sections")->with('success', 'Section created successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to create section');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Section creation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while creating the section');
        }
    }

    public function edit($courseId, $sectionId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course and section belong to instructor
        $section = $db->table('course_sections cs')
            ->join('courses c', 'c.id = cs.course_id')
            ->where('cs.id', $sectionId)
            ->where('cs.course_id', $courseId)
            ->where('c.instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$section) {
            return redirect()->to('/instructor/courses')->with('error', 'Section not found');
        }
        
        return $this->render('instructor/sections/edit', [
            'title' => 'Edit Section',
            'section' => $section
        ]);
    }

    public function update($courseId, $sectionId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course and section belong to instructor
            $section = $db->table('course_sections cs')
                ->join('courses c', 'c.id = cs.course_id')
                ->where('cs.id', $sectionId)
                ->where('cs.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$section) {
                return redirect()->back()->with('error', 'Section not found');
            }
            
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            
            // Validation
            if (empty($title)) {
                return redirect()->back()->with('error', 'Section title is required');
            }
            
            // Update section
            $updateData = [
                'title' => $title,
                'description' => $description
            ];
            
            $result = $db->table('course_sections')
                ->where('id', $sectionId)
                ->update($updateData);
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/sections")->with('success', 'Section updated successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to update section');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Section update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while updating the section');
        }
    }

    public function delete($courseId, $sectionId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course and section belong to instructor
            $section = $db->table('course_sections cs')
                ->join('courses c', 'c.id = cs.course_id')
                ->where('cs.id', $sectionId)
                ->where('cs.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$section) {
                return redirect()->back()->with('error', 'Section not found');
            }
            
            // Check if section has lessons
            $lessonCount = $db->table('lessons')
                ->where('section_id', $sectionId)
                ->countAllResults();
            
            if ($lessonCount > 0) {
                return redirect()->back()->with('error', 'Cannot delete section with lessons. Please move or delete lessons first.');
            }
            
            $result = $db->table('course_sections')
                ->where('id', $sectionId)
                ->delete();
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/sections")->with('success', 'Section deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to delete section');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Section deletion error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while deleting the section');
        }
    }

    public function reorder($courseId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course belongs to instructor
            $course = $db->table('courses')
                ->where('id', $courseId)
                ->where('instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$course) {
                return $this->response->setJSON(['success' => false, 'error' => 'Course not found']);
            }
            
            $sectionOrders = $this->request->getJSON();
            
            foreach ($sectionOrders as $order) {
                $db->table('course_sections')
                    ->where('id', $order->section_id)
                    ->where('course_id', $courseId)
                    ->update(['section_order' => $order->order]);
            }
            
            return $this->response->setJSON(['success' => true]);
            
        } catch (\Exception $e) {
            log_message('error', 'Section reorder error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'error' => 'An error occurred while reordering sections']);
        }
    }
}
