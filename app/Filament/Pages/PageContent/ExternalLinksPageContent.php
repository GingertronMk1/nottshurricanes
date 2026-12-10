<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class ExternalLinksPageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'External Links';

    protected static ?string $title = 'External Links Content';

    protected static ?string $slug = 'page-content/external-links';

    protected function contentGroup(): string
    {
        return 'External Links';
    }
}
