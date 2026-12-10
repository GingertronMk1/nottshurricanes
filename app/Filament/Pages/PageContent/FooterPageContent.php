<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class FooterPageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3BottomLeft;

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Footer';

    protected static ?string $title = 'Footer Content';

    protected static ?string $slug = 'page-content/footer';

    protected function contentGroup(): string
    {
        return 'Footer';
    }
}
