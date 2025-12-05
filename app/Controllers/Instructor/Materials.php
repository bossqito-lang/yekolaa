<?php

namespace App\Controllers\Instructor;

use App\Controllers\BaseController;

class Materials extends BaseController
{
    public function index($courseId, $lessonId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course and lesson belong to instructor
        $lesson = $db->table('lessons l')
            ->join('courses c', 'c.id = l.course_id')
            ->where('l.id', $lessonId)
            ->where('l.course_id', $courseId)
            ->where('c.instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$lesson) {
            return redirect()->to('/instructor/courses')->with('error', 'Lesson not found');
        }
        
        // Get materials for this lesson
        $materials = $db->table('lesson_materials')
            ->where('lesson_id', $lessonId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
        
        return $this->render('instructor/materials/index', [
            'title' => 'Lesson Materials',
            'lesson' => $lesson,
            'materials' => $materials
        ]);
    }

    public function create($courseId, $lessonId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course and lesson belong to instructor
        $lesson = $db->table('lessons l')
            ->join('courses c', 'c.id = l.course_id')
            ->where('l.id', $lessonId)
            ->where('l.course_id', $courseId)
            ->where('c.instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$lesson) {
            return redirect()->to('/instructor/courses')->with('error', 'Lesson not found');
        }
        
        return $this->render('instructor/materials/create', [
            'title' => 'Add Material',
            'lesson' => $lesson
        ]);
    }

    public function store($courseId, $lessonId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course and lesson belong to instructor
            $lesson = $db->table('lessons l')
                ->join('courses c', 'c.id = l.course_id')
                ->where('l.id', $lessonId)
                ->where('l.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$lesson) {
                return redirect()->back()->with('error', 'Lesson not found');
            }
            
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            $isFree = $this->request->getPost('is_free') ? 1 : 0;
            
            // Handle file upload
            $file = $this->request->getFile('material_file');
            if (!$file || !$file->isValid()) {
                return redirect()->back()->with('error', 'Material file is required');
            }
            
            // Validate file type
            $originalExtension = pathinfo($file->getClientName(), PATHINFO_EXTENSION);
            $allowedExtensions = ['pdf', 'doc', 'docx', 'zip', 'ppt', 'pptx', 'xls', 'xlsx', 'txt'];
            
            if (!in_array(strtolower($originalExtension), $allowedExtensions)) {
                return redirect()->back()->with('error', 'Invalid file format. Allowed formats: ' . implode(', ', $allowedExtensions));
            }
            
            // Upload to pCloud
            $pcloudService = new \App\Services\PcloudService();
            $uploadResult = $pcloudService->uploadMaterial($file, $courseId, $lessonId, $lesson->section_id);
            
            if (!$uploadResult['success']) {
                return redirect()->back()->with('error', 'Failed to upload material: ' . $uploadResult['error']);
            }
            
            // Create material record
            $materialData = [
                'lesson_id' => $lessonId,
                'title' => $title,
                'description' => $description,
                'file_type' => strtolower($originalExtension),
                'file_name' => $file->getClientName(),
                'file_size' => $file->getSize(),
                'pcloud_file_id' => $uploadResult['file_id'],
                'download_url' => $uploadResult['url'],
                'is_free' => $isFree,
                'status' => 'published'
            ];
            
            $result = $db->table('lesson_materials')->insert($materialData);
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/lessons/{$lessonId}/materials")->with('success', 'Material uploaded successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to save material record');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Material upload error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while uploading the material');
        }
    }

    public function edit($courseId, $lessonId, $materialId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course, lesson, and material belong to instructor
        $material = $db->table('lesson_materials lm')
            ->join('lessons l', 'l.id = lm.lesson_id')
            ->join('courses c', 'c.id = l.course_id')
            ->where('lm.id', $materialId)
            ->where('lm.lesson_id', $lessonId)
            ->where('l.course_id', $courseId)
            ->where('c.instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$material) {
            return redirect()->to('/instructor/courses')->with('error', 'Material not found');
        }
        
        return $this->render('instructor/materials/edit', [
            'title' => 'Edit Material',
            'material' => $material
        ]);
    }

    public function update($courseId, $lessonId, $materialId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course, lesson, and material belong to instructor
            $material = $db->table('lesson_materials lm')
                ->join('lessons l', 'l.id = lm.lesson_id')
                ->join('courses c', 'c.id = l.course_id')
                ->where('lm.id', $materialId)
                ->where('lm.lesson_id', $lessonId)
                ->where('l.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$material) {
                return redirect()->back()->with('error', 'Material not found');
            }
            
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            $isFree = $this->request->getPost('is_free') ? 1 : 0;
            
            // Validation
            if (empty($title)) {
                return redirect()->back()->with('error', 'Material title is required');
            }
            
            // Update material
            $updateData = [
                'title' => $title,
                'description' => $description,
                'is_free' => $isFree
            ];
            
            $result = $db->table('lesson_materials')
                ->where('id', $materialId)
                ->update($updateData);
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/lessons/{$lessonId}/materials")->with('success', 'Material updated successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to update material');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Material update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while updating the material');
        }
    }

    public function delete($courseId, $lessonId, $materialId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course, lesson, and material belong to instructor
            $material = $db->table('lesson_materials lm')
                ->join('lessons l', 'l.id = lm.lesson_id')
                ->join('courses c', 'c.id = l.course_id')
                ->where('lm.id', $materialId)
                ->where('lm.lesson_id', $lessonId)
                ->where('l.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$material) {
                return redirect()->back()->with('error', 'Material not found');
            }
            
            // Delete from pCloud if file ID exists
            if ($material->pcloud_file_id) {
                $pcloudService = new \App\Services\PcloudService();
                $pcloudService->deleteVideo($material->pcloud_file_id); // Reuse deleteVideo method
            }
            
            $result = $db->table('lesson_materials')
                ->where('id', $materialId)
                ->delete();
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/lessons/{$lessonId}/materials")->with('success', 'Material deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to delete material');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Material deletion error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while deleting the material');
        }
    }

    public function download($courseId, $lessonId, $materialId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course, lesson, and material belong to instructor
        $material = $db->table('lesson_materials lm')
            ->join('lessons l', 'l.id = lm.lesson_id')
            ->join('courses c', 'c.id = l.course_id')
            ->where('lm.id', $materialId)
            ->where('lm.lesson_id', $lessonId)
            ->where('l.course_id', $courseId)
            ->where('c.instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$material) {
            return redirect()->back()->with('error', 'Material not found');
        }
        
        if (empty($material->download_url)) {
            return redirect()->back()->with('error', 'Download URL not available');
        }
        
        // Redirect to download URL
        return redirect()->to($material->download_url);
    }
}
