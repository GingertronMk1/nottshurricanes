<?php

namespace App\Filament\Pages\PageContent;

use BackedEnum;
use Filament\Support\Icons\Heroicon;

class TrainingPageContent extends PageContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Training';

    protected static ?string $title = 'Training Content';

    protected static ?string $slug = 'page-content/training';

    protected function contentGroup(): string
    {
        return 'Training';
    }
}
