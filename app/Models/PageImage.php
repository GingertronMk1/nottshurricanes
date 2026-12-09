<?php

namespace App\Models;

use App\Enums\PageImageSlot;
use App\Services\PageImageService;
use Database\Factories\PageImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property PageImageSlot $slot
 * @property ?string $image_path
 * @property ?string $alt_text
 */
#[Fillable([
    'slot',
    'image_path',
    'alt_text',
])]
class PageImage extends Model
{
    /** @use HasFactory<PageImageFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(static function (self $pageImage): void {
            app(PageImageService::class)->clearCache($pageImage->slot);
        });

        static::deleted(static function (self $pageImage): void {
            app(PageImageService::class)->clearCache($pageImage->slot);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'slot' => PageImageSlot::class,
        ];
    }
}
