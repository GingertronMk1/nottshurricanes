<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

readonly class StoredFile
{
    public function __construct(
        public string $path,
        public ?string $disk = null,
    ) {}

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function previewUrl(): string
    {
        return route('admin.files.show', ['path' => $this->path]);
    }

    public function exists(): bool
    {
        return Storage::disk($this->disk)->exists($this->path);
    }
}
