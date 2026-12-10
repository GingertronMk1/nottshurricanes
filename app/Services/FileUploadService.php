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
        ?string $disk = null,
    ): string {
        return $this->upload($file, $directory, self::DOCUMENT_MIME_TYPES, $disk);
    }

    /**
     * Upload a photo file to storage and return its relative path.
     */
    public function uploadPhoto(
        UploadedFile $file,
        string $directory = 'photos',
        ?string $disk = null,
    ): string {
        return $this->upload($file, $directory, self::PHOTO_MIME_TYPES, $disk);
    }

    /**
     * Delete a previously uploaded file from storage.
     */
    public function delete(string $path, ?string $disk = null): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    /**
     * Get the public URL for a stored file.
     */
    public function getPublicUrl(string $path, ?string $disk = null): string
    {
        return Storage::disk($disk)->url($path);
    }

    /**
     * List all uploaded files on the given disk with metadata and public URLs.
     *
     * @return array<string, array{path: string, filename: string, type: string, url: string, size: int, last_modified: int}>
     */
    public function listFiles(?string $disk = null): array
    {
        $filesystem = Storage::disk($disk);

        $files = [];

        foreach ($filesystem->allFiles() as $path) {
            $filename = basename($path);

            if (str_starts_with($filename, '.') || str_starts_with($path, 'livewire-tmp/')) {
                continue;
            }

            $files[md5($path)] = [
                'path' => $path,
                'filename' => $filename,
                'type' => str_starts_with($path, 'photos/') ? 'photo' : 'document',
                'url' => $filesystem->url($path),
                'size' => $filesystem->size($path),
                'last_modified' => $filesystem->lastModified($path),
            ];
        }

        uasort($files, static fn (array $a, array $b): int => $b['last_modified'] <=> $a['last_modified']);

        return $files;
    }

    /**
     * List all uploaded image files on the given disk with metadata and public URLs.
     *
     * @return array<string, array{path: string, filename: string, type: string, url: string, size: int, last_modified: int}>
     */
    public function listImages(?string $disk = null): array
    {
        $filesystem = Storage::disk($disk);

        return array_filter(
            $this->listFiles($disk),
            static function (array $file) use ($filesystem): bool {
                $mimeType = $filesystem->mimeType($file['path']);

                return is_string($mimeType) && in_array($mimeType, self::PHOTO_MIME_TYPES, true);
            },
        );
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
        ?string $disk = null,
    ): string {
        $mimeType = $file->getMimeType();

        if ($mimeType === null || ! in_array($mimeType, $allowedMimeTypes, true)) {
            throw new InvalidArgumentException("Unsupported file type: {$mimeType}");
        }

        $options = $disk !== null ? ['disk' => $disk] : [];
        $path = $file->store($directory, $options);

        if ($path === false) {
            throw new RuntimeException('Failed to store uploaded file.');
        }

        return $path;
    }
}
