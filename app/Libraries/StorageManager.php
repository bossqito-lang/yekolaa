<?php

namespace App\Libraries;

use GuzzleHttp\Client;
use CodeIgniter\Config\Services;

class StorageManager
{
    private $s3Client;
    private $config;
    private $db;

    public function __construct()
    {
        $this->config = config('Storage');
        $this->db = \Config\Database::connect();
    }

    public function uploadFile($file, $fileType, $fileId, $options = [])
    {
        $result = [
            'primary' => null,
            'backup' => null,
            'status' => 'failed',
            'file_size' => $file->getSize(),
            'original_filename' => $file->getName()
        ];

        // Generate unique key
        $key = $this->generateKey($fileType, $fileId, $file->getName());

        // Upload to pCloud (Primary)
        if ($this->config->isPcloudAvailable()) {
            try {
                $result['primary'] = $this->uploadToPcloud($file, $key);
            } catch (\Exception $e) {
                log_message('error', 'pCloud upload failed: ' . $e->getMessage());
            }
        }

        // Upload to Mega (Backup)
        if ($this->config->isMegaAvailable()) {
            try {
                $result['backup'] = $this->uploadToMega($file, $key);
            } catch (\Exception $e) {
                log_message('error', 'Mega upload failed: ' . $e->getMessage());
            }
        }

        // Save to database
        $this->saveFileMapping($fileType, $fileId, $result);

        $result['status'] = ($result['primary'] || $result['backup']) ? 'completed' : 'failed';
        return $result;
    }

    private function uploadToPcloud($file, $key)
    {
        // For now, return a placeholder URL
        // This would need to be implemented with actual pCloud API calls
        return 'https://api.pcloud.com/getfilelink?fileid=' . $key;
    }

    private function uploadToMega($file, $key)
    {
        // For now, return a placeholder URL
        // This would need to be implemented with actual Mega API calls
        return 'https://mega.nz/file/' . $key;
    }

    public function getFileUrl($fileType, $fileId, $preferStorage = 'primary')
    {
        $mapping = $this->db->table('file_storage_mapping')
            ->where('file_type', $fileType)
            ->where('file_id', $fileId)
            ->get()
            ->getRow();

        if (!$mapping) {
            return null;
        }

        // Get primary storage config
        $primaryStorage = $this->db->table('storage_config')
            ->where('is_primary', true)
            ->where('is_active', true)
            ->get()
            ->getRow();

        if ($preferStorage === 'primary' && $primaryStorage) {
            if ($primaryStorage->storage_type === 'pcloud' && $mapping->pcloud_key) {
                return $this->getPcloudSignedUrl($mapping->pcloud_key);
            } elseif ($primaryStorage->storage_type === 'mega' && $mapping->mega_key) {
                return $mapping->mega_key; // Mega URLs are already signed
            }
        }

        // Fallback logic
        if ($mapping->pcloud_key) {
            return $this->getPcloudSignedUrl($mapping->pcloud_key);
        } elseif ($mapping->mega_key) {
            return $mapping->mega_key;
        }

        return null;
    }

    private function getPcloudSignedUrl($key, $expires = 3600)
    {
        // For now, return a placeholder URL
        // This would need to be implemented with actual pCloud API calls
        return 'https://api.pcloud.com/getfilelink?fileid=' . $key;
    }

    private function generateKey($fileType, $fileId, $filename)
    {
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $timestamp = time();
        $random = bin2hex(random_bytes(8));
        
        return "{$fileType}/{$fileId}/{$timestamp}_{$random}.{$extension}";
    }

    private function saveFileMapping($fileType, $fileId, $result)
    {
        $data = [
            'file_type' => $fileType,
            'file_id' => $fileId,
            'original_filename' => $result['original_filename'],
            'pcloud_key' => $result['primary'] ? $this->extractKeyFromUrl($result['primary']) : null,
            'mega_key' => $result['backup'],
            'file_size' => $result['file_size'],
            'upload_status' => $result['status'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('file_storage_mapping')->insert($data);
    }

    private function extractKeyFromUrl($url)
    {
        // Extract key from pCloud URL
        $parts = parse_url($url);
        $path = $parts['path'] ?? '';
        return ltrim($path, '/');
    }

    public function deleteFile($fileType, $fileId)
    {
        $mapping = $this->db->table('file_storage_mapping')
            ->where('file_type', $fileType)
            ->where('file_id', $fileId)
            ->get()
            ->getRow();

        if (!$mapping) {
            return false;
        }

        $success = true;

        // Delete from pCloud
        if ($mapping->pcloud_key) {
            try {
                // Placeholder for pCloud delete implementation
                log_message('info', 'pCloud delete requested for key: ' . $mapping->pcloud_key);
            } catch (\Exception $e) {
                log_message('error', 'pCloud delete failed: ' . $e->getMessage());
                $success = false;
            }
        }

        // Delete from Mega
        if ($mapping->mega_key) {
            try {
                // Placeholder for Mega delete implementation
                log_message('info', 'Mega delete requested for key: ' . $mapping->mega_key);
            } catch (\Exception $e) {
                log_message('error', 'Mega delete failed: ' . $e->getMessage());
                $success = false;
            }
        }

        // Remove from database
        $this->db->table('file_storage_mapping')
            ->where('id', $mapping->id)
            ->delete();

        return $success;
    }

    public function getStorageStats()
    {
        $stats = [
            'pcloud' => [
                'active' => $this->config->isPcloudAvailable(),
                'primary' => true,
                'usage' => 0,
            ],
            'mega' => [
                'active' => $this->config->isMegaAvailable(),
                'primary' => false,
                'usage' => 0,
            ],
        ];

        // Calculate usage from database
        $result = $this->db->table('file_storage_mapping')
            ->select('SUM(file_size) as total_size')
            ->get()
            ->getRow();

        $stats['total_usage'] = $result->total_size ?? 0;

        return $stats;
    }

    public function toggleStorage($storageType, $action)
    {
        $this->db->table('storage_config')
            ->where('storage_type', $storageType)
            ->update(['is_active' => ($action === 'enable')]);

        // Update config
        if ($storageType === 'pcloud') {
            $this->config->pcloud['enabled'] = ($action === 'enable');
        } elseif ($storageType === 'mega') {
            $this->config->mega['enabled'] = ($action === 'enable');
        }
    }

    public function switchPrimaryStorage($storageType)
    {
        // Set all to non-primary
        $this->db->table('storage_config')
            ->update(['is_primary' => false]);

        // Set selected as primary
        $this->db->table('storage_config')
            ->where('storage_type', $storageType)
            ->update(['is_primary' => true]);

        // Update config
        // Note: pCloud is always primary, Mega is always backup in this implementation
        log_message('info', 'Primary storage switched to: ' . $storageType);
    }
} 