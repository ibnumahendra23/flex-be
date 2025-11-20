<?php

namespace App\Helpers;

use App\Exceptions\TranslatableException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


// /Structure of uploaded files in S3/MinIO
// ├── admin/
// │   └── {admin_id}/
// │       ├── profile/
// │       │   └── {timestamp}_{random}.jpg
// │       └── documents/
// │           └── {timestamp}_{random}.pdf
// │
// ├── company/
// │   └── {company_id}/
// │       ├── logo/
// │       │   └── {timestamp}_{random}.png
// │       ├── contracts/
// │       │   └── {timestamp}_{random}.pdf
// │       ├── invoices/
// │       │   ├── {timestamp}_{random}.pdf
// │       │   └── {timestamp}_{random}.xlsx
// │       └── documents/
// │           └── {timestamp}_{random}.docx
// │
// ├── employee/
// │   └── {employee_id}/
// │       ├── profile/
// │       │   └── {timestamp}_{random}.jpg
// │       └── timesheets/
// │           └── {timestamp}_{random}.xlsx
// │
// └── customer/
//     └── {customer_id}/
//         ├── profile/
//         │   └── {timestamp}_{random}.jpg
//         └── signatures/
//             └── {timestamp}_{random}.png
class FileHelper
{
    /**
     * Upload file to S3/MinIO storage with organized folder structure
     * 
     * @param UploadedFile $file The file being uploaded
     * @param string $entityId The ID of the entity (company, user, customer, etc)
     * @param string $feature The feature using this file (profile, logo, contract, invoice)
     * @param string $entityType The type of entity (admin, company, employee, customer)
     * @param string|null $oldFilePath Path to old file to delete (optional)
     * @param string $visibility File visibility (public or private)
     * @return array File data with 'url' and 'path'
     */
    public static function uploadFile(
        UploadedFile $file,
        string $entityId,
        string $feature,
        string $entityType,
        ?string $oldFilePath = null,
        string $visibility = 'public'
    ): array {
        // Sanitize inputs to prevent path traversal or injection
        $entityId = preg_replace('/[^a-zA-Z0-9\-_]/', '', $entityId);
        $feature = preg_replace('/[^a-zA-Z0-9\-_]/', '', $feature);
        $entityType = preg_replace('/[^a-zA-Z0-9\-_]/', '', $entityType);

        // Get original file extension and create safe filename
        $originalExtension = strtolower($file->getClientOriginalExtension());
        $safeFilename = time() . '_' . Str::random(8) . '.' . $originalExtension;

        // Set appropriate content type based on extension for better browser handling
        $contentType = self::getContentType($originalExtension);

        // Create a clean, organized folder structure
        // /[entity_type]/[entity_id]/[feature]/[filename]
        $filePath = "{$entityType}/{$entityId}/{$feature}/{$safeFilename}";

        try {
            // Upload with appropriate options
            $options = [
                'visibility' => $visibility,
                'ContentType' => $contentType
            ];

            // Store file in S3/MinIO
            $result = Storage::disk('s3')->putFileAs(
                dirname($filePath),
                $file,
                basename($filePath),
                $options
            );

            if (!$result) {
                throw new TranslatableException(500, 'api.ERROR.FILE_UPLOAD_FAILED', 'api.ERROR.FILE_UPLOAD_FAILED');
            }

            // Get file URL (proper S3/MinIO URL)
            $fileUrl = Storage::disk('s3')->url($filePath);

            // Delete old file if exists
            if ($oldFilePath) {
                try {
                    Storage::disk('s3')->delete($oldFilePath);
                } catch (\Exception $e) {
                    Log::warning("Failed to delete old file: {$oldFilePath}", ['error' => $e->getMessage()]);
                }
            }

            return [
                'url' => $fileUrl,
                'path' => $filePath,
                'filename' => $safeFilename,
                'mime_type' => $contentType,
                'size' => $file->getSize()
            ];
        } catch (\Exception $e) {
            Log::error("File upload failed", [
                'error' => $e->getMessage(),
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'feature' => $feature
            ]);

            throw new TranslatableException(500, 'api.ERROR.FILE_UPLOAD_FAILED', 'api.ERROR.FILE_UPLOAD_FAILED');
        }
    }

    /**
     * Get appropriate content type based on file extension
     * 
     * @param string $extension File extension
     * @return string Content type
     */
    private static function getContentType(string $extension): string
    {
        $contentTypes = [
            // Images
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',

            // Documents
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',

            // Text
            'txt' => 'text/plain',
            'csv' => 'text/csv',
            'json' => 'application/json',
            'xml' => 'application/xml',

            // Archives
            'zip' => 'application/zip',
            'rar' => 'application/vnd.rar',

            // Video
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',

            // Audio
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav'
        ];

        return $contentTypes[$extension] ?? 'application/octet-stream';
    }

    /**
     * Get appropriate entity type based on user role
     * 
     * @return string Entity type
     */
    public static function getEntityTypeFromRole(): string
    {
        $user = Auth::user();

        if (!$user) {
            return 'guest';
        }

        $roleMapping = [
            1 => 'admin',
            2 => 'company',
            3 => 'employee',
            4 => 'customer'
        ];

        return $roleMapping[$user->global_role_id] ?? 'user';
    }

    /**
     * Extract relative storage path from a public S3/MinIO URL.
     */
    public static function pathFromUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (!$path) {
            return null;
        }

        $path = ltrim($path, '/');
        $bucket = config('filesystems.disks.s3.bucket');
        if ($bucket && str_starts_with($path, $bucket . '/')) {
            $path = substr($path, strlen($bucket) + 1);
        }

        return $path;
    }

    /**
     * Delete a file based on its public URL.
     */
    public static function deleteFileByUrl(?string $url): void
    {
        $path = self::pathFromUrl($url);
        if (!$path) {
            return;
        }

        try {
            Storage::disk('s3')->delete($path);
        } catch (\Exception $e) {
            Log::warning("Failed to delete file via URL", ['url' => $url, 'error' => $e->getMessage()]);
        }
    }

    public static function deleteMultipleFiles(array $paths): bool
    {
        return Storage::disk('s3')->delete($paths);
    }
}
