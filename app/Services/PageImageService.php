<?php

namespace App\Services;

use App\Enums\PageImageSlot;
use App\Models\PageImage;
use App\Support\StoredFile;
use Illuminate\Support\Facades\Cache;

class PageImageService
{
    /**
     * Retrieve the configured PageImage record for a specific slot.
     */
    public function get(PageImageSlot $slot): ?PageImage
    {
        /** @var ?PageImage $pageImage */
        $pageImage = Cache::rememberForever(
            $this->cacheKey($slot),
            static fn (): ?PageImage => PageImage::query()->where('slot', $slot->value)->first(),
        );

        return $pageImage;
    }

    /**
     * Resolve the stored file for a specific page image slot.
     */
    public function file(PageImageSlot $slot): ?StoredFile
    {
        return $this->get($slot)?->file();
    }

    /**
     * Resolve the public URL for a specific page image slot.
     */
    public function url(PageImageSlot $slot): ?string
    {
        return $this->file($slot)?->url();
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
        return "page_image.{$slot->value}";
    }
}
