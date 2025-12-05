<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TestVideo extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // Get a lesson with video
        $lesson = $db->table('lessons')
            ->where('video_pcloud_file_id IS NOT NULL')
            ->where('video_pcloud_file_id !=', '')
            ->get()
            ->getRow();
        
        if (!$lesson) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No lessons with videos found'
            ]);
        }
        
        // Get streaming URL
        $videoStorageManager = new \App\Services\VideoStorageManager();
        $streamingUrl = $videoStorageManager->getStreamingUrl($lesson->video_pcloud_file_id, $lesson->video_mega_path);
        
        return $this->response->setJSON([
            'success' => true,
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'file_id' => $lesson->video_pcloud_file_id,
                'mime_type' => $lesson->video_mime_type,
                'size' => $lesson->video_size
            ],
            'streaming_url' => $streamingUrl,
            'url_accessible' => !empty($streamingUrl)
        ]);
    }
    
    public function player()
    {
        $db = \Config\Database::connect();
        
        // Get a lesson with video
        $lesson = $db->table('lessons')
            ->where('video_pcloud_file_id IS NOT NULL')
            ->where('video_pcloud_file_id !=', '')
            ->get()
            ->getRow();
        
        if (!$lesson) {
            return view('test/no_video');
        }
        
        // Get streaming URL
        $videoStorageManager = new \App\Services\VideoStorageManager();
        $streamingUrl = $videoStorageManager->getStreamingUrl($lesson->video_pcloud_file_id, $lesson->video_mega_path);
        
        return view('test/video_player', [
            'lesson' => $lesson,
            'streaming_url' => $streamingUrl
        ]);
    }
}
