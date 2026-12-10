<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class FixturesPageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Fixtures';

    protected static ?string $title = 'Fixtures';

    protected static ?string $slug = 'page-content/fixtures';

    protected function contentGroup(): string
    {
        return 'Fixtures';
    }
}
