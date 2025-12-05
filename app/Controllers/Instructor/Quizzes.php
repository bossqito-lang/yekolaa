<?php

namespace App\Controllers\Instructor;

use App\Controllers\BaseController;

class Quizzes extends BaseController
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
        
        // Get quizzes with section information
        $quizzes = $db->table('quizzes q')
            ->select('q.*, cs.title as section_title')
            ->join('course_sections cs', 'cs.id = q.section_id', 'left')
            ->where('q.course_id', $courseId)
            ->orderBy('q.created_at', 'DESC')
            ->get()
            ->getResult();
        
        // Get sections for dropdown
        $sections = $db->table('course_sections')
            ->where('course_id', $courseId)
            ->orderBy('section_order', 'ASC')
            ->get()
            ->getResult();
        
        return $this->render('instructor/quizzes/index', [
            'title' => 'Course Quizzes',
            'course' => $course,
            'quizzes' => $quizzes,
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
        
        // Get sections for dropdown
        $sections = $db->table('course_sections')
            ->where('course_id', $courseId)
            ->orderBy('section_order', 'ASC')
            ->get()
            ->getResult();
        
        return $this->render('instructor/quizzes/create', [
            'title' => 'Create Quiz',
            'course' => $course,
            'sections' => $sections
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
            $instructions = $this->request->getPost('instructions');
            $sectionId = $this->request->getPost('section_id') ?: null;
            $timeLimit = $this->request->getPost('time_limit') ?: null;
            $passingScore = $this->request->getPost('passing_score') ?: 70.00;
            $maxAttempts = $this->request->getPost('max_attempts') ?: 3;
            $isRandomized = $this->request->getPost('is_randomized') ? 1 : 0;
            $showResults = $this->request->getPost('show_results') ? 1 : 0;
            
            // Validation
            if (empty($title)) {
                return redirect()->back()->with('error', 'Quiz title is required');
            }
            
            // Verify section belongs to course if provided
            if ($sectionId) {
                $section = $db->table('course_sections')
                    ->where('id', $sectionId)
                    ->where('course_id', $courseId)
                    ->get()
                    ->getRow();
                    
                if (!$section) {
                    return redirect()->back()->with('error', 'Invalid section selected');
                }
            }
            
            // Create quiz
            $quizData = [
                'course_id' => $courseId,
                'section_id' => $sectionId,
                'title' => $title,
                'description' => $description,
                'instructions' => $instructions,
                'time_limit' => $timeLimit,
                'passing_score' => $passingScore,
                'max_attempts' => $maxAttempts,
                'is_randomized' => $isRandomized,
                'show_results' => $showResults,
                'status' => 'draft'
            ];
            
            $result = $db->table('quizzes')->insert($quizData);
            
            if ($result) {
                $quizId = $db->insertID();
                return redirect()->to("/instructor/courses/{$courseId}/quizzes/{$quizId}/questions")->with('success', 'Quiz created successfully. Now add questions.');
            } else {
                return redirect()->back()->with('error', 'Failed to create quiz');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Quiz creation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while creating the quiz');
        }
    }

    public function edit($courseId, $quizId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course and quiz belong to instructor
        $quiz = $db->table('quizzes q')
            ->join('courses c', 'c.id = q.course_id')
            ->where('q.id', $quizId)
            ->where('q.course_id', $courseId)
            ->where('c.instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$quiz) {
            return redirect()->to('/instructor/courses')->with('error', 'Quiz not found');
        }
        
        // Get sections for dropdown
        $sections = $db->table('course_sections')
            ->where('course_id', $courseId)
            ->orderBy('section_order', 'ASC')
            ->get()
            ->getResult();
        
        return $this->render('instructor/quizzes/edit', [
            'title' => 'Edit Quiz',
            'quiz' => $quiz,
            'sections' => $sections
        ]);
    }

    public function update($courseId, $quizId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course and quiz belong to instructor
            $quiz = $db->table('quizzes q')
                ->join('courses c', 'c.id = q.course_id')
                ->where('q.id', $quizId)
                ->where('q.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$quiz) {
                return redirect()->back()->with('error', 'Quiz not found');
            }
            
            $title = $this->request->getPost('title');
            $description = $this->request->getPost('description');
            $instructions = $this->request->getPost('instructions');
            $sectionId = $this->request->getPost('section_id') ?: null;
            $timeLimit = $this->request->getPost('time_limit') ?: null;
            $passingScore = $this->request->getPost('passing_score') ?: 70.00;
            $maxAttempts = $this->request->getPost('max_attempts') ?: 3;
            $isRandomized = $this->request->getPost('is_randomized') ? 1 : 0;
            $showResults = $this->request->getPost('show_results') ? 1 : 0;
            
            // Validation
            if (empty($title)) {
                return redirect()->back()->with('error', 'Quiz title is required');
            }
            
            // Verify section belongs to course if provided
            if ($sectionId) {
                $section = $db->table('course_sections')
                    ->where('id', $sectionId)
                    ->where('course_id', $courseId)
                    ->get()
                    ->getRow();
                    
                if (!$section) {
                    return redirect()->back()->with('error', 'Invalid section selected');
                }
            }
            
            // Update quiz
            $updateData = [
                'section_id' => $sectionId,
                'title' => $title,
                'description' => $description,
                'instructions' => $instructions,
                'time_limit' => $timeLimit,
                'passing_score' => $passingScore,
                'max_attempts' => $maxAttempts,
                'is_randomized' => $isRandomized,
                'show_results' => $showResults
            ];
            
            $result = $db->table('quizzes')
                ->where('id', $quizId)
                ->update($updateData);
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/quizzes")->with('success', 'Quiz updated successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to update quiz');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Quiz update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while updating the quiz');
        }
    }

    public function delete($courseId, $quizId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course and quiz belong to instructor
            $quiz = $db->table('quizzes q')
                ->join('courses c', 'c.id = q.course_id')
                ->where('q.id', $quizId)
                ->where('q.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$quiz) {
                return redirect()->back()->with('error', 'Quiz not found');
            }
            
            // Delete quiz questions first
            $db->table('quiz_questions')
                ->where('quiz_id', $quizId)
                ->delete();
            
            // Delete quiz
            $result = $db->table('quizzes')
                ->where('id', $quizId)
                ->delete();
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/quizzes")->with('success', 'Quiz deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to delete quiz');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Quiz deletion error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while deleting the quiz');
        }
    }

    public function questions($courseId, $quizId)
    {
        $this->requireRole('instructor');
        
        $db = \Config\Database::connect();
        $instructorId = session()->get('user_id') ?? 1;
        
        // Verify course and quiz belong to instructor
        $quiz = $db->table('quizzes q')
            ->join('courses c', 'c.id = q.course_id')
            ->where('q.id', $quizId)
            ->where('q.course_id', $courseId)
            ->where('c.instructor_id', $instructorId)
            ->get()
            ->getRow();
            
        if (!$quiz) {
            return redirect()->to('/instructor/courses')->with('error', 'Quiz not found');
        }
        
        // Get questions for this quiz
        $questions = $db->table('quiz_questions')
            ->where('quiz_id', $quizId)
            ->orderBy('question_order', 'ASC')
            ->get()
            ->getResult();
        
        return $this->render('instructor/quizzes/questions', [
            'title' => 'Quiz Questions',
            'quiz' => $quiz,
            'questions' => $questions
        ]);
    }

    public function addQuestion($courseId, $quizId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course and quiz belong to instructor
            $quiz = $db->table('quizzes q')
                ->join('courses c', 'c.id = q.course_id')
                ->where('q.id', $quizId)
                ->where('q.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$quiz) {
                return redirect()->back()->with('error', 'Quiz not found');
            }
            
            $questionText = $this->request->getPost('question_text');
            $questionType = $this->request->getPost('question_type');
            $points = $this->request->getPost('points') ?: 1.00;
            $options = $this->request->getPost('options');
            $correctAnswer = $this->request->getPost('correct_answer');
            $explanation = $this->request->getPost('explanation');
            $isRequired = $this->request->getPost('is_required') ? 1 : 0;
            
            // Validation
            if (empty($questionText)) {
                return redirect()->back()->with('error', 'Question text is required');
            }
            
            // Get next question order
            $lastQuestion = $db->table('quiz_questions')
                ->where('quiz_id', $quizId)
                ->orderBy('question_order', 'DESC')
                ->get()
                ->getRow();
            
            $questionOrder = $lastQuestion ? $lastQuestion->question_order + 1 : 1;
            
            // Process options for multiple choice
            $processedOptions = null;
            if ($questionType === 'multiple_choice' && is_array($options)) {
                $processedOptions = json_encode(array_filter($options)); // Remove empty options
            }
            
            // Create question
            $questionData = [
                'quiz_id' => $quizId,
                'question_text' => $questionText,
                'question_type' => $questionType,
                'points' => $points,
                'options' => $processedOptions,
                'correct_answer' => $correctAnswer,
                'explanation' => $explanation,
                'question_order' => $questionOrder,
                'is_required' => $isRequired,
                'status' => 'published'
            ];
            
            $result = $db->table('quiz_questions')->insert($questionData);
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/quizzes/{$quizId}/questions")->with('success', 'Question added successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to add question');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Question creation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while adding the question');
        }
    }

    public function deleteQuestion($courseId, $quizId, $questionId)
    {
        $this->requireRole('instructor');
        
        try {
            $db = \Config\Database::connect();
            $instructorId = session()->get('user_id') ?? 1;
            
            // Verify course, quiz, and question belong to instructor
            $question = $db->table('quiz_questions qq')
                ->join('quizzes q', 'q.id = qq.quiz_id')
                ->join('courses c', 'c.id = q.course_id')
                ->where('qq.id', $questionId)
                ->where('qq.quiz_id', $quizId)
                ->where('q.course_id', $courseId)
                ->where('c.instructor_id', $instructorId)
                ->get()
                ->getRow();
                
            if (!$question) {
                return redirect()->back()->with('error', 'Question not found');
            }
            
            $result = $db->table('quiz_questions')
                ->where('id', $questionId)
                ->delete();
            
            if ($result) {
                return redirect()->to("/instructor/courses/{$courseId}/quizzes/{$quizId}/questions")->with('success', 'Question deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to delete question');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Question deletion error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while deleting the question');
        }
    }
}
