<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Storage extends BaseConfig
{
    // pCloud Configuration (Primary Storage)
    public $pcloud = [
        'enabled' => true,
        'client_id' => 'YOUR_PCLOUD_CLIENT_ID',
        'client_secret' => 'YOUR_PCLOUD_CLIENT_SECRET',
        'username' => 'YOUR_PCLOUD_EMAIL',
        'password' => 'YOUR_PCLOUD_PASSWORD',
        'folder_id' => 0, // Root folder, or specify a folder ID
        'api_endpoint' => 'https://api.pcloud.com',
        'download_endpoint' => 'https://api.pcloud.com/getfilelink',
    ];

    // Mega.com Configuration (Backup Storage)
    public $mega = [
        'enabled' => true,
        'email' => 'YOUR_MEGA_EMAIL',
        'password' => 'YOUR_MEGA_PASSWORD',
        'app_key' => 'YOUR_MEGA_APP_KEY', // Get from Mega developer portal
    ];

    // Video Upload Settings
    public $video = [
        'max_size' => 500 * 1024 * 1024, // 500MB
        'allowed_types' => ['mp4', 'webm', 'mov', 'avi'],
        'max_duration' => 7200, // 2 hours in seconds
        'quality_presets' => [
            'high' => ['width' => 1920, 'height' => 1080, 'bitrate' => '5000k'],
            'medium' => ['width' => 1280, 'height' => 720, 'bitrate' => '2500k'],
            'low' => ['width' => 854, 'height' => 480, 'bitrate' => '1000k'],
        ],
    ];

    // Streaming Settings
    public $streaming = [
        'chunk_size' => 1024 * 1024, // 1MB chunks
        'timeout' => 30, // seconds
        'retry_attempts' => 3,
    ];

    // Get pCloud API endpoint
    public function getPcloudEndpoint(): string
    {
        return $this->pcloud['api_endpoint'];
    }

    // Get pCloud download endpoint
    public function getPcloudDownloadEndpoint(): string
    {
        return $this->pcloud['download_endpoint'];
    }

    // Check if pCloud is available
    public function isPcloudAvailable(): bool
    {
        return $this->pcloud['enabled'] && 
               !empty($this->pcloud['username']) && 
               !empty($this->pcloud['password']);
    }

    // Check if Mega is available
    public function isMegaAvailable(): bool
    {
        return $this->mega['enabled'] && 
               !empty($this->mega['email']) && 
               !empty($this->mega['password']);
    }
}
