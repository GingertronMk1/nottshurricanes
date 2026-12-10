<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class BlogPageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Blog';

    protected static ?string $title = 'Blog';

    protected static ?string $slug = 'page-content/blog';

    protected function contentGroup(): string
    {
        return 'Blog';
    }
}
