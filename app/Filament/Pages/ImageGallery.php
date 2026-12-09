<?php

namespace App\Filament\Pages;

use App\Services\FileUploadService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ImageGallery extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $navigationLabel = 'Images';

    protected static ?string $title = 'Images';

    protected static ?string $slug = 'images';

    protected string $view = 'filament.pages.image-gallery';

    /**
     * @return list<array{path: string, filename: string, preview_url: string, url: string}>
     */
    public function getImages(): array
    {
        $images = app(FileUploadService::class)->listImages();

        return array_values(array_map(
            static fn (array $image): array => [
                'path' => $image['path'],
                'filename' => $image['filename'],
                'preview_url' => route('admin.files.show', ['path' => $image['path']]),
                'url' => $image['url'],
            ],
            $images,
        ));
    }
}
