<?php

namespace App\Services;

use Config\Storage as StorageConfig;

class VideoStorageManager
{
    private $pcloudService;
    private $megaService;
    private $config;

    public function __construct()
    {
        $this->config = new StorageConfig();
        $this->pcloudService = new PcloudService();
        $this->megaService = new MegaService();
    }

    /**
     * Upload video to both pCloud (primary) and Mega (backup)
     */
    public function uploadVideo($file, $courseId, $lessonId, $sectionId = null): array
    {
        $result = [
            'success' => false,
            'pcloud_url' => '',
            'pcloud_file_id' => '',
            'mega_url' => '',
            'error' => '',
        ];

        // Try pCloud first (primary)
        if ($this->config->isPcloudAvailable()) {
            $pcloudResult = $this->pcloudService->uploadVideo($file, $courseId, $lessonId, $sectionId);
            
            if ($pcloudResult['success']) {
                $result['pcloud_url'] = $pcloudResult['url'];
                $result['pcloud_file_id'] = $pcloudResult['file_id'];
                $result['success'] = true;
            } else {
                log_message('error', 'pCloud upload failed: ' . $pcloudResult['error']);
            }
        }

        // Try Mega as backup
        if ($this->config->isMegaAvailable()) {
            $megaResult = $this->megaService->uploadVideo($file->getTempName(), $courseId, $lessonId);
            
            if ($megaResult['success']) {
                $result['mega_url'] = $megaResult['url'];
                // If pCloud failed but Mega succeeded, still mark as success
                if (!$result['success']) {
                    $result['success'] = true;
                }
            } else {
                log_message('error', 'Mega upload failed: ' . $megaResult['error']);
            }
        }

        // If both failed
        if (!$result['success']) {
            $result['error'] = 'Failed to upload to both storage providers';
        }

        return $result;
    }

    /**
     * Get streaming URL with automatic failover
     */
    public function getStreamingUrl($pcloudFileId = '', $megaPath = ''): string
    {
        // Debug logging
        log_message('info', "VideoStorageManager: Getting streaming URL for pCloud ID: {$pcloudFileId}, Mega path: {$megaPath}");
        
        // Try pCloud first
        if (!empty($pcloudFileId) && $this->config->isPcloudAvailable()) {
            log_message('info', "VideoStorageManager: pCloud is available, trying to get streaming URL");
            $url = $this->pcloudService->getStreamingUrl($pcloudFileId);
            log_message('info', "VideoStorageManager: pCloud streaming URL result: " . ($url ? 'SUCCESS' : 'FAILED'));
            if (!empty($url)) {
                log_message('info', "VideoStorageManager: Returning pCloud URL: {$url}");
                return $url;
            }
        } else {
            log_message('info', "VideoStorageManager: pCloud not available or no file ID. Available: " . ($this->config->isPcloudAvailable() ? 'YES' : 'NO') . ", File ID: " . ($pcloudFileId ?: 'EMPTY'));
        }

        // Fallback to Mega
        if (!empty($megaPath) && $this->config->isMegaAvailable()) {
            log_message('info', "VideoStorageManager: Falling back to Mega");
            $url = $this->megaService->getDownloadUrl($megaPath);
            if (!empty($url)) {
                log_message('info', "VideoStorageManager: Returning Mega URL: {$url}");
                return $url;
            }
        }

        log_message('info', "VideoStorageManager: No streaming URL available");
        return '';
    }

    /**
     * Delete video from both storage providers
     */
    public function deleteVideo($pcloudFileId = '', $megaPath = ''): bool
    {
        $success = true;

        // Delete from pCloud
        if (!empty($pcloudFileId) && $this->config->isPcloudAvailable()) {
            if (!$this->pcloudService->deleteVideo($pcloudFileId)) {
                $success = false;
            }
        }

        // Delete from Mega
        if (!empty($megaPath) && $this->config->isMegaAvailable()) {
            if (!$this->megaService->deleteVideo($megaPath)) {
                $success = false;
            }
        }

        return $success;
    }

    /**
     * Check storage availability
     */
    public function getStorageStatus(): array
    {
        return [
            'pcloud' => [
                'available' => $this->config->isPcloudAvailable(),
                'tested' => $this->pcloudService->testConnection(),
            ],
            'mega' => [
                'available' => $this->config->isMegaAvailable(),
                'tested' => $this->megaService->testConnection(),
            ],
        ];
    }

    /**
     * Get video metadata
     */
    public function getVideoMetadata($pcloudFileId = '', $megaPath = ''): array
    {
        // Try pCloud first
        if (!empty($pcloudFileId) && $this->config->isPcloudAvailable()) {
            $metadata = $this->pcloudService->getVideoMetadata($pcloudFileId);
            if (!empty($metadata)) {
                return $metadata;
            }
        }

        // Fallback to Mega (if implemented)
        return [];
    }

    /**
     * Validate video file
     */
    public function validateVideo($file): array
    {
        $errors = [];

        // Check file size
        if ($file->getSize() > $this->config->video['max_size']) {
            $errors[] = 'File size exceeds maximum limit of ' . 
                       round($this->config->video['max_size'] / 1024 / 1024) . 'MB';
        }

        // Check file type
        $extension = strtolower($file->getClientExtension());
        if (!in_array($extension, $this->config->video['allowed_types'])) {
            $errors[] = 'File type not allowed. Allowed types: ' . 
                       implode(', ', $this->config->video['allowed_types']);
        }

        // Check MIME type
        $mimeType = $file->getClientMimeType();
        if (!str_starts_with($mimeType, 'video/')) {
            $errors[] = 'File must be a video';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Get storage statistics
     */
    public function getStorageStats(): array
    {
        $stats = [
            'pcloud' => [
                'enabled' => $this->config->pcloud['enabled'],
                'available' => $this->config->isPcloudAvailable(),
                'username' => $this->config->pcloud['username'],
            ],
            'mega' => [
                'enabled' => $this->config->mega['enabled'],
                'available' => $this->config->isMegaAvailable(),
            ],
        ];

        return $stats;
    }
} 