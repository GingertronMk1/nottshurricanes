<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class HomePageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Home Page';

    protected static ?string $title = 'Home Page Content';

    protected static ?string $slug = 'page-content/home';

    protected function contentGroup(): string
    {
        return 'Home Page';
    }
}
