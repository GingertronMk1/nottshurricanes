<?php

namespace App\Services;

use App\Enums\PageImageSlot;
use App\Models\PageImage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Vite;

class PageImageService
{
    private const string CACHE_KEY = 'page_images';

    public function __construct(
        public FileUploadService $fileUploadService,
    ) {}

    /**
     * Resolve the public URL for a page image slot, falling back to its default Vite asset.
     */
    public function url(PageImageSlot $slot): ?string
    {
        $path = $this->imagePath($slot);

        if ($path !== null) {
            return $this->fileUploadService->getPublicUrl($path);
        }

        $defaultAsset = $slot->defaultAsset();

        if ($defaultAsset === null) {
            return null;
        }

        return Vite::asset($defaultAsset);
    }

    /**
     * Resolve the admin preview URL for a page image slot.
     */
    public function previewUrl(PageImageSlot $slot): ?string
    {
        $path = $this->imagePath($slot);

        if ($path !== null) {
            return route('admin.files.show', ['path' => $path]);
        }

        $defaultAsset = $slot->defaultAsset();

        if ($defaultAsset === null) {
            return null;
        }

        return Vite::asset($defaultAsset);
    }

    /**
     * Resolve the alt text for a page image slot, falling back to its default alt text.
     */
    public function alt(PageImageSlot $slot): string
    {
        $record = $this->all()[$slot->value] ?? null;

        if ($record !== null && is_string($record['alt_text']) && $record['alt_text'] !== '') {
            return $record['alt_text'];
        }

        return $slot->defaultAlt();
    }

    /**
     * Get the stored custom image path on the public disk, if any.
     */
    public function imagePath(PageImageSlot $slot): ?string
    {
        $record = $this->all()[$slot->value] ?? null;

        if ($record !== null && is_string($record['image_path']) && $record['image_path'] !== '') {
            return $record['image_path'];
        }

        return null;
    }

    /**
     * Get the stored custom alt text override, if any.
     */
    public function customAlt(PageImageSlot $slot): ?string
    {
        $record = $this->all()[$slot->value] ?? null;

        if ($record !== null && is_string($record['alt_text']) && $record['alt_text'] !== '') {
            return $record['alt_text'];
        }

        return null;
    }

    /**
     * Determine whether the slot currently has a custom image or alt text override.
     */
    public function hasOverride(PageImageSlot $slot): bool
    {
        return $this->imagePath($slot) !== null || $this->customAlt($slot) !== null;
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

        $this->clearCache();

        return $pageImage;
    }

    /**
     * Remove any custom override for a page image slot, reverting to its default.
     */
    public function reset(PageImageSlot $slot): void
    {
        PageImage::query()->where('slot', $slot->value)->delete();

        $this->clearCache();
    }

    /**
     * Clear the cached page image map.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Load all configured page image overrides keyed by slot value.
     *
     * @return array<string, array{image_path: ?string, alt_text: ?string}>
     */
    protected function all(): array
    {
        /** @var array<string, array{image_path: ?string, alt_text: ?string}> $records */
        $records = Cache::rememberForever(self::CACHE_KEY, static function (): array {
            $map = [];

            foreach (PageImage::query()->get(['slot', 'image_path', 'alt_text']) as $pageImage) {
                $map[$pageImage->slot->value] = [
                    'image_path' => $pageImage->image_path,
                    'alt_text' => $pageImage->alt_text,
                ];
            }

            return $map;
        });

        return $records;
    }
}
