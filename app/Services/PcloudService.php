<?php

namespace App\Services;

use Config\Storage as StorageConfig;
use CodeIgniter\HTTP\CURLRequest;

class PcloudService
{
    private $config;
    private $curl;
    private $accessToken;

    public function __construct()
    {
        $this->config = new StorageConfig();
        $this->curl = \Config\Services::curlrequest();
        $this->accessToken = null;
    }

    /**
     * Authenticate with pCloud using query parameters
     */
    private function authenticate(): bool
    {
        if ($this->accessToken) {
            return true;
        }

        try {
            // Test API call using query parameters (this method works!)
            $url = $this->config->getPcloudEndpoint() . '/userinfo?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password']
            ]);

            $response = $this->curl->get($url);

            $result = json_decode($response->getBody(), true);
            
            if (isset($result['result']) && $result['result'] === 0) {
                // Authentication successful - no need to store in session
                $this->accessToken = 'query_auth_' . time();
                log_message('info', 'pCloud authentication successful using query parameters');
                return true;
            }

            log_message('error', 'pCloud authentication failed: ' . json_encode($result));
            return false;

        } catch (\Exception $e) {
            log_message('error', 'pCloud authentication error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Upload video file to pCloud
     */
    public function uploadVideo($file, $courseId, $lessonId, $sectionId = null): array
    {
        try {
            if (!$this->authenticate()) {
                return [
                    'success' => false,
                    'error' => 'Authentication failed'
                ];
            }

            // Create folder structure: /Yekolaa/Courses/{courseId}/Sections/{sectionId}/Lessons/{lessonId}
            if ($sectionId) {
                $folderPath = "/Yekolaa/Courses/{$courseId}/Sections/{$sectionId}/Lessons/{$lessonId}";
            } else {
                $folderPath = "/Yekolaa/Courses/{$courseId}/Lessons/{$lessonId}";
            }
            $folderId = $this->createFolder($folderPath);
            
            if (!$folderId) {
                return [
                    'success' => false,
                    'error' => 'Failed to create folder structure'
                ];
            }

            // Upload file using query parameters for authentication
            // Preserve original file extension and use database ID for naming
            $originalExtension = pathinfo($file->getClientName(), PATHINFO_EXTENSION);
            
            // Validate that this is a video file
            $allowedExtensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'mkv', 'm4v'];
            if (!in_array(strtolower($originalExtension), $allowedExtensions)) {
                return [
                    'success' => false,
                    'error' => 'Invalid video format. Allowed formats: ' . implode(', ', $allowedExtensions)
                ];
            }
            
            $fileName = 'lesson_' . $lessonId . '_' . time() . '.' . $originalExtension;
            $filePath = $file->getTempName();
            
            $uploadUrl = $this->config->getPcloudEndpoint() . '/uploadfile?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'folderid' => $folderId,
                'filename' => $fileName
            ]);
            
            $response = $this->curl->post($uploadUrl, [
                'multipart' => [
                    'file' => new \CURLFile($filePath, $file->getClientMimeType(), $fileName)
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            
            if (isset($result['fileids'][0])) {
                $fileId = $result['fileids'][0];
                
                return [
                    'success' => true,
                    'url' => $this->getStreamingUrl($fileId),
                    'file_id' => $fileId,
                    'file_name' => $fileName,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                ];
            }

            return [
                'success' => false,
                'error' => 'Upload failed: ' . json_encode($result)
            ];

        } catch (\Exception $e) {
            log_message('error', 'pCloud upload error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Create folder in pCloud
     */
    private function createFolder($path): ?int
    {
        try {
            $folders = explode('/', trim($path, '/'));
            $currentFolderId = $this->config->pcloud['folder_id'];

            foreach ($folders as $folderName) {
                if (empty($folderName)) continue;

                // Check if folder exists using query parameters
                $listUrl = $this->config->getPcloudEndpoint() . '/listfolder?' . http_build_query([
                    'username' => $this->config->pcloud['username'],
                    'password' => $this->config->pcloud['password'],
                    'folderid' => $currentFolderId
                ]);
                
                $response = $this->curl->get($listUrl);

                $result = json_decode($response->getBody(), true);
                
                $folderExists = false;
                if (isset($result['metadata']['contents'])) {
                    foreach ($result['metadata']['contents'] as $item) {
                        if ($item['name'] === $folderName && $item['isfolder']) {
                            $currentFolderId = $item['folderid'];
                            $folderExists = true;
                            break;
                        }
                    }
                }

                // Create folder if it doesn't exist using query parameters
                if (!$folderExists) {
                    $createUrl = $this->config->getPcloudEndpoint() . '/createfolder?' . http_build_query([
                        'username' => $this->config->pcloud['username'],
                        'password' => $this->config->pcloud['password'],
                        'folderid' => $currentFolderId,
                        'name' => $folderName
                    ]);
                    
                    $response = $this->curl->post($createUrl);

                    $result = json_decode($response->getBody(), true);
                    
                    if (isset($result['metadata']['folderid'])) {
                        $currentFolderId = $result['metadata']['folderid'];
                    } else {
                        return null;
                    }
                }
            }

            return $currentFolderId;

        } catch (\Exception $e) {
            log_message('error', 'pCloud folder creation error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get streaming URL for video
     */
    public function getStreamingUrl($fileId): string
    {
        try {
            log_message('info', "pCloud: Getting streaming URL for file ID: {$fileId}");
            
            if (!$this->authenticate()) {
                log_message('error', 'pCloud: Authentication failed');
                return '';
            }

            // Get streaming link using query parameters
            $url = $this->config->getPcloudEndpoint() . '/getfilelink?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'fileid' => $fileId
            ]);

            log_message('info', "pCloud: Making request to: {$url}");
            $response = $this->curl->get($url);
            $result = json_decode($response->getBody(), true);

            log_message('info', "pCloud: API response: " . json_encode($result));

            if (isset($result['link'])) {
                log_message('info', "pCloud: Successfully got streaming URL: {$result['link']}");
                return $result['link'];
            }

            // Check for alternative response formats
            if (isset($result['hosts']) && isset($result['path'])) {
                $host = $result['hosts'][0];
                $path = $result['path'];
                $streamingUrl = "https://{$host}{$path}";
                log_message('info', "pCloud: Generated streaming URL from hosts/path: {$streamingUrl}");
                return $streamingUrl;
            }

            log_message('error', 'pCloud: No link in response. Available keys: ' . implode(', ', array_keys($result)));
            return '';

        } catch (\Exception $e) {
            log_message('error', 'pCloud streaming URL error: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Upload course thumbnail image to pCloud
     */
    public function uploadCourseThumbnail($file, $courseId): array
    {
        try {
            if (!$this->authenticate()) {
                return [
                    'success' => false,
                    'error' => 'Authentication failed'
                ];
            }

            // Create folder structure: /Yekolaa/Courses/{courseId}/Images
            $folderPath = "/Yekolaa/Courses/{$courseId}/Images";
            $folderId = $this->createFolder($folderPath);
            
            if (!$folderId) {
                return [
                    'success' => false,
                    'error' => 'Failed to create folder structure'
                ];
            }

            // Preserve original file extension and use database ID for naming
            $originalExtension = pathinfo($file->getClientName(), PATHINFO_EXTENSION);
            
            // Validate that this is an image file
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
            if (!in_array(strtolower($originalExtension), $allowedExtensions)) {
                return [
                    'success' => false,
                    'error' => 'Invalid image format. Allowed formats: ' . implode(', ', $allowedExtensions)
                ];
            }
            
            $fileName = 'thumbnail_' . $courseId . '_' . time() . '.' . $originalExtension;
            $filePath = $file->getTempName();
            
            $uploadUrl = $this->config->getPcloudEndpoint() . '/uploadfile?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'folderid' => $folderId,
                'filename' => $fileName
            ]);
            
            $response = $this->curl->post($uploadUrl, [
                'multipart' => [
                    'file' => new \CURLFile($filePath, $file->getClientMimeType(), $fileName)
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            
            if (isset($result['fileids'][0])) {
                $fileId = $result['fileids'][0];
                
                return [
                    'success' => true,
                    'url' => $this->getStreamingUrl($fileId),
                    'file_id' => $fileId,
                    'file_name' => $fileName,
                    'pcloud_path' => "/Yekolaa/Courses/{$courseId}/Images/{$fileName}",
                    'size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                ];
            }

            return [
                'success' => false,
                'error' => 'Upload failed: ' . json_encode($result)
            ];

        } catch (\Exception $e) {
            log_message('error', 'pCloud thumbnail upload error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get image URL from pCloud file ID
     */
    public function getImageUrl($fileId): string
    {
        return $this->getStreamingUrl($fileId);
    }

    /**
     * Delete image from pCloud
     */
    public function deleteImage($fileId): bool
    {
        try {
            if (!$this->authenticate()) {
                return false;
            }

            $url = $this->config->getPcloudEndpoint() . '/deletefile?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'fileid' => $fileId
            ]);
            
            $response = $this->curl->get($url);
            $result = json_decode($response->getBody(), true);
            
            return isset($result['result']) && $result['result'] === 0;

        } catch (\Exception $e) {
            log_message('error', 'pCloud image deletion error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Upload lesson material (PDF, DOC, ZIP, etc.)
     */
    public function uploadMaterial($file, $courseId, $lessonId, $sectionId = null): array
    {
        try {
            if (!$this->authenticate()) {
                return [
                    'success' => false,
                    'error' => 'Authentication failed'
                ];
            }

            // Create folder structure: /Yekolaa/Courses/{courseId}/Sections/{sectionId}/Lessons/{lessonId}/Materials
            if ($sectionId) {
                $folderPath = "/Yekolaa/Courses/{$courseId}/Sections/{$sectionId}/Lessons/{$lessonId}/Materials";
            } else {
                $folderPath = "/Yekolaa/Courses/{$courseId}/Lessons/{$lessonId}/Materials";
            }
            $folderId = $this->createFolder($folderPath);
            
            if (!$folderId) {
                return [
                    'success' => false,
                    'error' => 'Failed to create folder structure'
                ];
            }

            // Preserve original file extension and use database ID for naming
            $originalExtension = pathinfo($file->getClientName(), PATHINFO_EXTENSION);
            
            // Validate that this is an allowed material file
            $allowedExtensions = ['pdf', 'doc', 'docx', 'zip', 'ppt', 'pptx', 'xls', 'xlsx', 'txt'];
            if (!in_array(strtolower($originalExtension), $allowedExtensions)) {
                return [
                    'success' => false,
                    'error' => 'Invalid material format. Allowed formats: ' . implode(', ', $allowedExtensions)
                ];
            }
            
            $fileName = 'material_' . $lessonId . '_' . time() . '.' . $originalExtension;
            $filePath = $file->getTempName();
            
            $uploadUrl = $this->config->getPcloudEndpoint() . '/uploadfile?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'folderid' => $folderId,
                'filename' => $fileName
            ]);
            
            $response = $this->curl->post($uploadUrl, [
                'multipart' => [
                    'file' => new \CURLFile($filePath, $file->getClientMimeType(), $fileName)
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            
            if (isset($result['fileids'][0])) {
                $fileId = $result['fileids'][0];
                
                return [
                    'success' => true,
                    'url' => $this->getDownloadUrl($fileId),
                    'file_id' => $fileId,
                    'file_name' => $fileName,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                ];
            }

            return [
                'success' => false,
                'error' => 'Upload failed: ' . json_encode($result)
            ];

        } catch (\Exception $e) {
            log_message('error', 'pCloud material upload error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get download URL for material files
     */
    public function getDownloadUrl($fileId): string
    {
        try {
            if (!$this->authenticate()) {
                return '';
            }

            $url = $this->config->getPcloudEndpoint() . '/getfilelink?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'fileid' => $fileId
            ]);

            $response = $this->curl->get($url);
            $result = json_decode($response->getBody(), true);

            if (isset($result['link'])) {
                return $result['link'];
            }

            return '';
        } catch (\Exception $e) {
            log_message('error', 'pCloud get download URL error: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Delete video from pCloud
     */
    public function deleteVideo($fileId): bool
    {
        try {
            if (!$this->authenticate()) {
                return false;
            }

            // Delete file using query parameters
            $url = $this->config->getPcloudEndpoint() . '/deletefile?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'fileid' => $fileId
            ]);

            $response = $this->curl->post($url);

            $result = json_decode($response->getBody(), true);
            return isset($result['result']) && $result['result'] === 0;

        } catch (\Exception $e) {
            log_message('error', 'pCloud delete error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if video exists
     */
    public function videoExists($fileId): bool
    {
        try {
            if (!$this->authenticate()) {
                return false;
            }

            // Check file existence using query parameters
            $url = $this->config->getPcloudEndpoint() . '/checksumfile?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'fileid' => $fileId
            ]);

            $response = $this->curl->get($url);

            $result = json_decode($response->getBody(), true);
            return isset($result['result']) && $result['result'] === 0;

        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Test connection to pCloud
     */
    public function testConnection(): bool
    {
        try {
            // Test API call using query parameters
            $url = $this->config->getPcloudEndpoint() . '/userinfo?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password']
            ]);
            
            $response = $this->curl->get($url);
            $result = json_decode($response->getBody(), true);
            
            return isset($result['result']) && $result['result'] === 0;
        } catch (\Exception $e) {
            log_message('error', 'pCloud connection test error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get video metadata
     */
    public function getVideoMetadata($fileId): array
    {
        try {
            if (!$this->authenticate()) {
                return [];
            }

            // Get file metadata using query parameters
            $url = $this->config->getPcloudEndpoint() . '/stat?' . http_build_query([
                'username' => $this->config->pcloud['username'],
                'password' => $this->config->pcloud['password'],
                'fileid' => $fileId
            ]);

            $response = $this->curl->get($url);

            $result = json_decode($response->getBody(), true);
            
            if (isset($result['metadata'])) {
                return [
                    'size' => $result['metadata']['size'],
                    'mime_type' => $result['metadata']['contenttype'],
                    'created' => $result['metadata']['created'],
                    'modified' => $result['metadata']['modified'],
                ];
            }

            return [];

        } catch (\Exception $e) {
            return [];
        }
    }

} 