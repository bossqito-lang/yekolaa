<?php

namespace App\Services;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use Config\Storage as StorageConfig;

class MinioService
{
    private $client;
    private $config;
    private $bucket;

    public function __construct()
    {
        $this->config = new StorageConfig();
        $this->bucket = $this->config->minio['bucket'];
        
        $this->client = new S3Client([
            'version' => 'latest',
            'region' => $this->config->minio['region'],
            'endpoint' => $this->config->getMinioEndpoint(),
            'use_path_style_endpoint' => $this->config->minio['use_path_style_endpoint'],
            'credentials' => [
                'key' => $this->config->minio['access_key'],
                'secret' => $this->config->minio['secret_key'],
            ],
        ]);
    }

    /**
     * Upload video file to MinIO
     */
    public function uploadVideo($file, $courseId, $lessonId): array
    {
        try {
            $key = "courses/{$courseId}/lessons/{$lessonId}/" . $file->getRandomName();
            
            $result = $this->client->putObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
                'SourceFile' => $file->getTempName(),
                'ContentType' => $file->getClientMimeType(),
                'ACL' => 'public-read',
                'Metadata' => [
                    'original_name' => $file->getClientName(),
                    'size' => $file->getSize(),
                    'uploaded_at' => date('Y-m-d H:i:s'),
                ]
            ]);

            return [
                'success' => true,
                'url' => $result['ObjectURL'],
                'key' => $key,
                'size' => $file->getSize(),
                'mime_type' => $file->getClientMimeType(),
            ];

        } catch (AwsException $e) {
            log_message('error', 'MinIO upload failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get streaming URL for video
     */
    public function getStreamingUrl($key): string
    {
        try {
            $command = $this->client->getCommand('GetObject', [
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);

            $request = $this->client->createPresignedRequest($command, '+1 hour');
            return (string) $request->getUri();

        } catch (AwsException $e) {
            log_message('error', 'MinIO streaming URL generation failed: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Delete video from MinIO
     */
    public function deleteVideo($key): bool
    {
        try {
            $this->client->deleteObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);
            return true;

        } catch (AwsException $e) {
            log_message('error', 'MinIO delete failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if video exists
     */
    public function videoExists($key): bool
    {
        try {
            $this->client->headObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);
            return true;

        } catch (AwsException $e) {
            return false;
        }
    }

    /**
     * Get video metadata
     */
    public function getVideoMetadata($key): array
    {
        try {
            $result = $this->client->headObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);

            return [
                'size' => $result['ContentLength'],
                'mime_type' => $result['ContentType'],
                'last_modified' => $result['LastModified']->format('Y-m-d H:i:s'),
                'metadata' => $result['Metadata'] ?? [],
            ];

        } catch (AwsException $e) {
            return [];
        }
    }

    /**
     * Test MinIO connection
     */
    public function testConnection(): bool
    {
        try {
            $this->client->headBucket(['Bucket' => $this->bucket]);
            return true;
        } catch (AwsException $e) {
            return false;
        }
    }
} 