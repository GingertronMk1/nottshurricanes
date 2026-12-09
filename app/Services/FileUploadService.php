<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

class FileUploadService
{
    /**
     * @var list<string>
     */
    public const array DOCUMENT_MIME_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/plain',
        'text/csv',
    ];

    /**
     * @var list<string>
     */
    public const array PHOTO_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
        'image/svg+xml',
    ];

    /**
     * Upload a document file to storage and return its relative path.
     */
    public function uploadDocument(
        UploadedFile $file,
        string $directory = 'documents',
        string $disk = 'public',
    ): string {
        return $this->upload($file, $directory, self::DOCUMENT_MIME_TYPES, $disk);
    }

    /**
     * Upload a photo file to storage and return its relative path.
     */
    public function uploadPhoto(
        UploadedFile $file,
        string $directory = 'photos',
        string $disk = 'public',
    ): string {
        return $this->upload($file, $directory, self::PHOTO_MIME_TYPES, $disk);
    }

    /**
     * Delete a previously uploaded file from storage.
     */
    public function delete(string $path, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    /**
     * Validate and store an uploaded file on the given disk.
     *
     * @param  list<string>  $allowedMimeTypes
     */
    protected function upload(
        UploadedFile $file,
        string $directory,
        array $allowedMimeTypes,
        string $disk,
    ): string {
        $mimeType = $file->getMimeType();

        if ($mimeType === null || ! in_array($mimeType, $allowedMimeTypes, true)) {
            throw new InvalidArgumentException("Unsupported file type: {$mimeType}");
        }

        $path = Storage::disk($disk)->putFile($directory, $file);

        if ($path === false) {
            throw new RuntimeException('Failed to store uploaded file.');
        }

        return $path;
    }
}
