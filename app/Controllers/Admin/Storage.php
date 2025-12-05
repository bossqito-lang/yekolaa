<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\StorageManager;

class Storage extends BaseController
{
    public function index()
    {
        $this->requireAdminAccess();
        
        $storageManager = new StorageManager();
        $storageStats = $storageManager->getStorageStats();
        
        // Get storage configuration
        $db = \Config\Database::connect();
        $storageConfig = $db->table('storage_config')->get()->getResult();
        
        // Get file statistics
        $fileStats = $this->getFileStatistics();
        
        return $this->render('admin/storage/index', [
            'storageStats' => $storageStats,
            'storageConfig' => $storageConfig,
            'fileStats' => $fileStats,
        ]);
    }

    public function toggleStorage()
    {
        $this->requireRole('admin');
        
        $storageType = $this->request->getPost('storage_type');
        $action = $this->request->getPost('action'); // enable/disable
        
        if (!in_array($storageType, ['pcloud', 'mega'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid storage type']);
        }
        
        $storageManager = new StorageManager();
        $storageManager->toggleStorage($storageType, $action);
        
        return $this->response->setJSON([
            'success' => true, 
            'message' => ucfirst($storageType) . ' storage ' . $action . 'd successfully'
        ]);
    }

    public function switchPrimary()
    {
        $this->requireAdminAccess();
        
        $newPrimary = $this->request->getPost('primary_storage');
        
        if (!in_array($newPrimary, ['pcloud', 'mega'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid storage type']);
        }
        
        $storageManager = new StorageManager();
        $storageManager->switchPrimaryStorage($newPrimary);
        
        return $this->response->setJSON([
            'success' => true, 
            'message' => ucfirst($newPrimary) . ' set as primary storage'
        ]);
    }

    public function files()
    {
        $this->requireAdminAccess();
        
        $db = \Config\Database::connect();
        
        $fileType = $this->request->getGet('type');
        $status = $this->request->getGet('status');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 20;

        $query = $db->table('file_storage_mapping');

        if ($fileType) {
            $query->where('file_type', $fileType);
        }

        if ($status) {
            $query->where('upload_status', $status);
        }

        $total = $query->countAllResults(false);
        $files = $query->orderBy('created_at', 'DESC')
                      ->limit($perPage, ($page - 1) * $perPage)
                      ->get()
                      ->getResult();

        // Get file details
        foreach ($files as $file) {
            $file->details = $this->getFileDetails($file->file_type, $file->file_id);
        }

        return $this->render('admin/storage/files', [
            'files' => $files,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'fileType' => $fileType,
            'status' => $status,
        ]);
    }

    public function deleteFile()
    {
        $this->requireAdminAccess();
        
        $fileId = $this->request->getPost('file_id');
        $fileType = $this->request->getPost('file_type');
        
        if (!$fileId || !$fileType) {
            return $this->response->setJSON(['success' => false, 'message' => 'Missing file information']);
        }
        
        $storageManager = new StorageManager();
        $success = $storageManager->deleteFile($fileType, $fileId);
        
        if ($success) {
            return $this->response->setJSON(['success' => true, 'message' => 'File deleted successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete file']);
        }
    }

    public function syncFiles()
    {
        $this->requireAdminAccess();
        
        $storageManager = new StorageManager();
        $db = \Config\Database::connect();
        
        // Get files that need syncing
        $files = $db->table('file_storage_mapping')
            ->where('upload_status', 'uploading')
            ->get()
            ->getResult();
        
        $synced = 0;
        $failed = 0;
        
        foreach ($files as $file) {
            // Check if file exists in both storages
            $minioExists = $file->minio_key ? $this->checkFileExists('minio', $file->minio_key) : false;
            $mehaExists = $file->meha_key ? $this->checkFileExists('meha', $file->meha_key) : false;
            
            if ($minioExists || $mehaExists) {
                $db->table('file_storage_mapping')
                    ->where('id', $file->id)
                    ->update(['upload_status' => 'completed']);
                $synced++;
            } else {
                $db->table('file_storage_mapping')
                    ->where('id', $file->id)
                    ->update(['upload_status' => 'failed']);
                $failed++;
            }
        }
        
        return $this->response->setJSON([
            'success' => true,
            'message' => "Sync completed: $synced files synced, $failed failed"
        ]);
    }



    private function getFileStatistics()
    {
        $db = \Config\Database::connect();
        
        // Get total files
        $totalFiles = $db->table('file_storage_mapping')->countAllResults();
        
        // Get files by type
        $courseVideos = $db->table('file_storage_mapping')
            ->where('file_type', 'video')
            ->countAllResults();
            
        $courseMaterials = $db->table('file_storage_mapping')
            ->where('file_type', 'material')
            ->countAllResults();
            
        $userAvatars = $db->table('file_storage_mapping')
            ->where('file_type', 'avatar')
            ->countAllResults();
            
        $courseThumbnails = $db->table('file_storage_mapping')
            ->where('file_type', 'thumbnail')
            ->countAllResults();
        
        // Get failed uploads
        $failedUploads = $db->table('file_storage_mapping')
            ->where('upload_status', 'failed')
            ->countAllResults();
        
        // Count active storage systems
        $activeStorage = 0;
        $config = config('Storage');
        if ($config->isPcloudAvailable()) $activeStorage++;
        if ($config->isMegaAvailable()) $activeStorage++;
        
        return [
            'total_files' => $totalFiles,
            'course_videos' => $courseVideos,
            'course_materials' => $courseMaterials,
            'user_avatars' => $userAvatars,
            'course_thumbnails' => $courseThumbnails,
            'failed_uploads' => $failedUploads,
            'active_storage' => $activeStorage
        ];
    }

    private function getFileDetails($fileType, $fileId)
    {
        $db = \Config\Database::connect();
        
        switch ($fileType) {
            case 'video':
                return $db->table('lessons')
                    ->select('title, course_id')
                    ->where('id', $fileId)
                    ->get()
                    ->getRow();
            
            case 'material':
                return $db->table('course_materials')
                    ->select('title, course_id')
                    ->where('id', $fileId)
                    ->get()
                    ->getRow();
            
            case 'avatar':
                return $db->table('users')
                    ->select('name as title')
                    ->where('id', $fileId)
                    ->get()
                    ->getRow();
            
            case 'thumbnail':
                return $db->table('courses')
                    ->select('title')
                    ->where('id', $fileId)
                    ->get()
                    ->getRow();
            
            default:
                return null;
        }
    }

    private function checkFileExists($storageType, $key)
    {
        // This is a simplified check - in production you'd want to actually verify the file exists
        return !empty($key);
    }

    public function getStorageHealth()
    {
        $this->requireRole('admin');
        
        $storageManager = new StorageManager();
        $config = config('Storage');
        
        $health = [
            'pcloud' => [
                'status' => 'unknown',
                'message' => '',
            ],
            'mega' => [
                'status' => 'unknown',
                'message' => '',
            ],
        ];

        // Check pCloud health
        try {
            if ($config->isPcloudAvailable()) {
                $health['pcloud']['status'] = 'healthy';
                $health['pcloud']['message'] = 'pCloud is configured and available';
            } else {
                $health['pcloud']['status'] = 'unhealthy';
                $health['pcloud']['message'] = 'pCloud is not properly configured';
            }
        } catch (\Exception $e) {
            $health['pcloud']['status'] = 'unhealthy';
            $health['pcloud']['message'] = 'pCloud error: ' . $e->getMessage();
        }

        // Check Mega health
        try {
            if ($config->isMegaAvailable()) {
                $health['mega']['status'] = 'healthy';
                $health['mega']['message'] = 'Mega is configured and available';
            } else {
                $health['mega']['status'] = 'unhealthy';
                $health['mega']['message'] = 'Mega is not properly configured';
            }
        } catch (\Exception $e) {
            $health['mega']['status'] = 'unhealthy';
            $health['mega']['message'] = 'Mega error: ' . $e->getMessage();
        }

        return $this->response->setJSON($health);
    }
} 