<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class CommitteePageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Our Committee';

    protected static ?string $title = 'Our Committee Content';

    protected static ?string $slug = 'page-content/committee';

    protected function contentGroup(): string
    {
        return 'Our Committee';
    }
}
