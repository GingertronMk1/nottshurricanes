<?php

namespace App\Services;

use App\Enums\PageImageSlot;
use App\Models\PageImage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class PageImageService
{
    public const string PLACEHOLDER_IMAGE = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAC0lEQVR4nGNgAAIAAAUAAXpeqz8AAAAASUVORK5CYII=';

    /**
     * Retrieve the configured PageImage record for a specific slot.
     */
    public function get(PageImageSlot $slot): ?PageImage
    {
        /** @var ?array{image_path: ?string, alt_text: ?string} $data */
        $data = Cache::rememberForever(
            $this->cacheKey($slot),
            static function () use ($slot): ?array {
                $pageImage = PageImage::query()
                    ->where('slot', $slot->value)
                    ->first(['image_path', 'alt_text']);

                if ($pageImage === null) {
                    return null;
                }

                return [
                    'image_path' => $pageImage->image_path,
                    'alt_text' => $pageImage->alt_text,
                ];
            },
        );

        if ($data === null) {
            return null;
        }

        $pageImage = new PageImage;
        $pageImage->slot = $slot;
        $pageImage->image_path = $data['image_path'];
        $pageImage->alt_text = $data['alt_text'];

        return $pageImage;
    }

    /**
     * Resolve the public URL for a specific page image slot, falling back to a transparent PNG placeholder.
     */
    public function url(PageImageSlot $slot): string
    {
        $path = $this->get($slot)?->image_path;

        if (! is_string($path) || $path === '') {
            return self::PLACEHOLDER_IMAGE;
        }

        return Storage::temporaryUrl($path, now()->addDay());
    }

    /**
     * Resolve the admin preview URL for a specific page image slot.
     */
    public function previewUrl(PageImageSlot $slot): ?string
    {
        $path = $this->get($slot)?->image_path;

        if (! is_string($path) || $path === '') {
            return null;
        }

        return route('admin.files.show', ['path' => $path]);
    }

    /**
     * Resolve the alt text for a specific page image slot, falling back to its default.
     */
    public function alt(PageImageSlot $slot): string
    {
        $altText = $this->get($slot)?->alt_text;

        if (is_string($altText) && $altText !== '') {
            return $altText;
        }

        return $slot->defaultAlt();
    }

    /**
     * Save or update a page image slot override.
     */
    public function update(PageImageSlot $slot, ?string $imagePath, ?string $altText = null): PageImage
    {
        $normalizedPath = $imagePath !== null && trim($imagePath) !== '' ? trim($imagePath) : null;
        $normalizedAlt = $altText !== null && trim($altText) !== '' ? trim($altText) : null;

        $pageImage = PageImage::query()->updateOrCreate(
            ['slot' => $slot->value],
            [
                'image_path' => $normalizedPath,
                'alt_text' => $normalizedAlt,
            ],
        );

        $this->clearCache($slot);

        return $pageImage;
    }

    /**
     * Remove any custom override for a page image slot.
     */
    public function reset(PageImageSlot $slot): void
    {
        PageImage::query()->where('slot', $slot->value)->delete();

        $this->clearCache($slot);
    }

    /**
     * Clear the cached PageImage record for a specific slot.
     */
    public function clearCache(PageImageSlot $slot): void
    {
        Cache::forget($this->cacheKey($slot));
    }

    protected function cacheKey(PageImageSlot $slot): string
    {
        return "page_image_slot.{$slot->value}";
    }
}
