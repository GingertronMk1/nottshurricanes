<?php

namespace App\Filament\Pages;

use App\Enums\PageImageSlot;
use App\Services\FileUploadService;
use App\Services\PageImageService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\UploadedFile;
use UnitEnum;

class ManagePageImages extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $navigationLabel = 'Page Images';

    protected static ?string $title = 'Page Images';

    protected static ?string $slug = 'page-images';

    protected string $view = 'filament.pages.manage-page-images';

    /**
     * @return array<string, list<array{
     *     slot: string,
     *     label: string,
     *     description: string,
     *     preview_url: ?string,
     *     alt: string,
     *     is_custom: bool,
     *     has_default: bool,
     * }>>
     */
    public function getGroupedSlots(): array
    {
        $pageImageService = app(PageImageService::class);
        $grouped = [];

        foreach (PageImageSlot::grouped() as $group => $slots) {
            $grouped[$group] = array_map(
                static fn (PageImageSlot $slot): array => [
                    'slot' => $slot->value,
                    'label' => $slot->label(),
                    'description' => $slot->description(),
                    'preview_url' => $pageImageService->previewUrl($slot),
                    'alt' => $pageImageService->alt($slot),
                    'is_custom' => $pageImageService->hasOverride($slot),
                    'has_default' => $slot->defaultAsset() !== null,
                ],
                $slots,
            );
        }

        return $grouped;
    }

    public function changeImageAction(): Action
    {
        return Action::make('changeImage')
            ->label('Change Image')
            ->icon(Heroicon::OutlinedPhoto)
            ->modalWidth(Width::ThreeExtraLarge)
            ->modalHeading(function (array $arguments): string {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                return $slot !== null ? "Change Image: {$slot->label()}" : 'Change Image';
            })
            ->modalDescription(function (array $arguments): ?string {
                return $this->resolveSlot($arguments['slot'] ?? null)?->description();
            })
            ->fillForm(function (array $arguments, PageImageService $pageImageService): array {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return [];
                }

                return [
                    'existing_image' => $pageImageService->imagePath($slot),
                    'alt_text' => $pageImageService->customAlt($slot),
                ];
            })
            ->schema([
                FileUpload::make('uploaded_image')
                    ->label('Upload New Image')
                    ->helperText('Upload a new image (JPEG, PNG, WebP, GIF, or SVG). It will also be saved in Media > Files.')
                    ->storeFiles(false)
                    ->acceptedFileTypes(FileUploadService::PHOTO_MIME_TYPES),
                ViewField::make('existing_image')
                    ->label('Or Choose Existing Image')
                    ->helperText('Click an uploaded image below to select it. Click again to clear your selection.')
                    ->view('filament.forms.components.image-picker')
                    ->viewData(fn (FileUploadService $fileUploadService): array => [
                        'images' => array_values(array_map(
                            static fn (array $image): array => [
                                'path' => $image['path'],
                                'filename' => $image['filename'],
                                'preview_url' => route('admin.files.show', ['path' => $image['path']]),
                            ],
                            $fileUploadService->listImages(),
                        )),
                    ]),
                TextInput::make('alt_text')
                    ->label('Alt Text (optional)')
                    ->helperText('Leave blank to use the default alt text for accessibility.')
                    ->maxLength(255),
            ])
            ->action(function (
                array $data,
                array $arguments,
                FileUploadService $fileUploadService,
                PageImageService $pageImageService,
            ): void {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $uploadedImage = $data['uploaded_image'] ?? null;
                $existingImage = $data['existing_image'] ?? null;
                $altText = is_string($data['alt_text'] ?? null) ? $data['alt_text'] : null;

                $imagePath = $pageImageService->imagePath($slot);

                if ($uploadedImage instanceof UploadedFile) {
                    $imagePath = $fileUploadService->uploadPhoto($uploadedImage);
                } elseif (is_string($existingImage) && $existingImage !== '') {
                    $availablePaths = array_column($fileUploadService->listImages(), 'path');

                    if (! in_array($existingImage, $availablePaths, true)) {
                        Notification::make()
                            ->title('Selected image could not be found')
                            ->danger()
                            ->send();

                        return;
                    }

                    $imagePath = $existingImage;
                } elseif ($altText === null || trim($altText) === '') {
                    Notification::make()
                        ->title('Please upload a new image or select an existing one')
                        ->warning()
                        ->send();

                    return;
                }

                $pageImageService->update($slot, $imagePath, $altText);

                Notification::make()
                    ->title("{$slot->label()} updated")
                    ->success()
                    ->send();
            });
    }

    public function resetImageAction(): Action
    {
        return Action::make('resetImage')
            ->label('Reset to Default')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(function (array $arguments): string {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return 'Reset Image';
                }

                return $slot->defaultAsset() !== null
                    ? "Reset {$slot->label()} to default?"
                    : "Remove {$slot->label()} image?";
            })
            ->modalDescription(function (array $arguments): string {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot !== null && $slot->defaultAsset() === null) {
                    return 'This will remove the custom banner photo and restore the solid dark banner. The uploaded file will remain in Media > Files.';
                }

                return 'This will revert this slot back to the built-in default image. The uploaded file will remain in Media > Files.';
            })
            ->action(function (array $arguments, PageImageService $pageImageService): void {
                $slot = $this->resolveSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $pageImageService->reset($slot);

                Notification::make()
                    ->title("{$slot->label()} reset to default")
                    ->success()
                    ->send();
            });
    }

    protected function resolveSlot(mixed $slotValue): ?PageImageSlot
    {
        if (! is_string($slotValue)) {
            return null;
        }

        return PageImageSlot::tryFrom($slotValue);
    }
}
