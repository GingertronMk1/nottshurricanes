<?php

namespace App\Models;

use App\Enums\PageContentSlot;
use App\Services\PageContentService;
use Database\Factories\PageContentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property PageContentSlot $slot
 * @property string $content
 */
#[Fillable([
    'slot',
    'content',
])]
class PageContent extends Model
{
    /** @use HasFactory<PageContentFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(static function (self $pageContent): void {
            app(PageContentService::class)->clearCache($pageContent->slot);
        });

        static::deleted(static function (self $pageContent): void {
            app(PageContentService::class)->clearCache($pageContent->slot);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'slot' => PageContentSlot::class,
        ];
    }
}
