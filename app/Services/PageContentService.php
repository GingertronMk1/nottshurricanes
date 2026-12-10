<?php

namespace App\Services;

use App\Enums\PageContentSlot;
use App\Models\PageContent;
use Illuminate\Support\Facades\Cache;

class PageContentService
{
    /**
     * Retrieve the configured PageContent record for a specific slot.
     */
    public function get(PageContentSlot $slot): ?PageContent
    {
        /** @var ?array{content: string} $data */
        $data = Cache::rememberForever(
            $this->cacheKey($slot),
            static function () use ($slot): ?array {
                $pageContent = PageContent::query()
                    ->where('slot', $slot->value)
                    ->first(['content']);

                if ($pageContent === null) {
                    return null;
                }

                return [
                    'content' => $pageContent->content,
                ];
            },
        );

        if ($data === null) {
            return null;
        }

        $pageContent = new PageContent;
        $pageContent->slot = $slot;
        $pageContent->content = $data['content'];

        return $pageContent;
    }

    /**
     * Resolve the Markdown content for a specific slot, falling back to its default copy.
     */
    public function markdown(PageContentSlot $slot): string
    {
        $content = $this->get($slot)?->content;

        if (is_string($content) && trim($content) !== '') {
            return $content;
        }

        return $slot->defaultContent();
    }

    /**
     * Determine whether the slot currently has custom copy differing from its default.
     */
    public function isCustom(PageContentSlot $slot): bool
    {
        $content = $this->get($slot)?->content;

        if (! is_string($content) || trim($content) === '') {
            return false;
        }

        return trim($content) !== trim($slot->defaultContent());
    }

    /**
     * Save or update a page content slot override.
     */
    public function update(PageContentSlot $slot, string $content): PageContent
    {
        $pageContent = PageContent::query()->updateOrCreate(
            ['slot' => $slot->value],
            ['content' => trim($content)],
        );

        $this->clearCache($slot);

        return $pageContent;
    }

    /**
     * Remove any custom override for a page content slot, restoring the default copy.
     */
    public function reset(PageContentSlot $slot): void
    {
        PageContent::query()->where('slot', $slot->value)->delete();

        $this->clearCache($slot);
    }

    /**
     * Clear the cached PageContent record for a specific slot.
     */
    public function clearCache(PageContentSlot $slot): void
    {
        Cache::forget($this->cacheKey($slot));
    }

    protected function cacheKey(PageContentSlot $slot): string
    {
        return "page_content_slot.{$slot->value}";
    }
}
