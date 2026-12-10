<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class AboutUsPageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInformationCircle;

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'About Us';

    protected static ?string $title = 'About Us Content';

    protected static ?string $slug = 'page-content/about-us';

    protected function contentGroup(): string
    {
        return 'About Us';
    }
}
