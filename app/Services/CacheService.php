<?php

namespace App\Services;

use CodeIgniter\Cache\CacheInterface;

class CacheService
{
    private $cache;
    
    public function __construct()
    {
        $this->cache = \Config\Services::cache();
    }
    
    /**
     * Get course statistics with caching
     */
    public function getCourseStats($courseId)
    {
        $cacheKey = "course_stats_{$courseId}";
        $stats = $this->cache->get($cacheKey);
        
        if ($stats === null) {
            $db = \Config\Database::connect();
            
            // Get lesson count
            $lessonCount = $db->table('lessons')
                ->where('course_id', $courseId)
                ->countAllResults();
                
            // Get enrollment count
            $enrollmentCount = $db->table('enrollments')
                ->where('course_id', $courseId)
                ->countAllResults();
                
            // Get total revenue
            $revenue = $db->table('payments')
                ->select('COALESCE(SUM(amount), 0) as total_revenue')
                ->where('course_id', $courseId)
                ->where('payment_status', 'completed')
                ->get()
                ->getRow();
                
            // Get average rating
            $rating = $db->table('course_reviews')
                ->select('COALESCE(AVG(rating), 0) as avg_rating')
                ->where('course_id', $courseId)
                ->get()
                ->getRow();
                
            $stats = [
                'lesson_count' => $lessonCount,
                'enrollment_count' => $enrollmentCount,
                'total_revenue' => $revenue->total_revenue ?? 0,
                'avg_rating' => $rating->avg_rating ?? 0
            ];
            
            // Cache for 5 minutes
            $this->cache->save($cacheKey, $stats, 300);
        }
        
        return $stats;
    }
    
    /**
     * Get instructor statistics with caching
     */
    public function getInstructorStats($instructorId)
    {
        $cacheKey = "instructor_stats_{$instructorId}";
        $stats = $this->cache->get($cacheKey);
        
        if ($stats === null) {
            $db = \Config\Database::connect();
            
            // Get course counts
            $totalCourses = $db->table('courses')
                ->where('instructor_id', $instructorId)
                ->countAllResults();
                
            $publishedCourses = $db->table('courses')
                ->where('instructor_id', $instructorId)
                ->where('status', 'published')
                ->countAllResults();
                
            // Get total students
            $totalStudents = $db->table('enrollments e')
                ->join('courses c', 'c.id = e.course_id')
                ->where('c.instructor_id', $instructorId)
                ->distinct()
                ->countAllResults('e.user_id');
                
            // Get total revenue
            $revenue = $db->table('payments p')
                ->join('courses c', 'c.id = p.course_id')
                ->select('COALESCE(SUM(p.amount), 0) as total_revenue')
                ->where('c.instructor_id', $instructorId)
                ->where('p.payment_status', 'completed')
                ->get()
                ->getRow();
                
            $stats = [
                'total_courses' => $totalCourses,
                'published_courses' => $publishedCourses,
                'total_students' => $totalStudents,
                'total_revenue' => $revenue->total_revenue ?? 0
            ];
            
            // Cache for 10 minutes
            $this->cache->save($cacheKey, $stats, 600);
        }
        
        return $stats;
    }
    
    /**
     * Get lesson file sizes with caching
     */
    public function getLessonFileSizes($courseId)
    {
        $cacheKey = "lesson_sizes_{$courseId}";
        $sizes = $this->cache->get($cacheKey);
        
        if ($sizes === null) {
            $db = \Config\Database::connect();
            
            $sizes = $db->table('lessons')
                ->select('id, video_size')
                ->where('course_id', $courseId)
                ->get()
                ->getResultArray();
                
            // Cache for 30 minutes
            $this->cache->save($cacheKey, $sizes, 1800);
        }
        
        return $sizes;
    }
    
    /**
     * Clear cache for specific course
     */
    public function clearCourseCache($courseId)
    {
        $this->cache->delete("course_stats_{$courseId}");
        $this->cache->delete("lesson_sizes_{$courseId}");
    }
    
    /**
     * Clear cache for specific instructor
     */
    public function clearInstructorCache($instructorId)
    {
        $this->cache->delete("instructor_stats_{$instructorId}");
    }
    
    /**
     * Format bytes to human readable format
     */
    public function formatBytes($bytes, $decimals = 2)
    {
        if ($bytes === 0) return '0 Bytes';
        
        $k = 1024;
        $dm = $decimals < 0 ? 0 : $decimals;
        $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        
        $i = floor(log($bytes) / log($k));
        
        return number_format($bytes / pow($k, $i), $dm) . ' ' . $sizes[$i];
    }
} 