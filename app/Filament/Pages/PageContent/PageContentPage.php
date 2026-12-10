<?php

namespace App\Filament\Pages\PageContent;

use App\Enums\PageSlot;
use App\Services\FileUploadService;
use App\Services\PageContentService;
use App\Services\PageImageService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use UnitEnum;

abstract class PageContentPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Page Content';

    protected string $view = 'filament.pages.manage-page-contents';

    abstract protected function contentGroup(): string;

    /**
     * Group the page's image and content slots by shared section header in display order.
     *
     * @return list<array{
     *     heading: string,
     *     image: ?array{
     *         slot: string,
     *         section: string,
     *         label: string,
     *         description: string,
     *         preview_url: ?string,
     *         alt: string,
     *         is_custom: bool,
     *     },
     *     content: ?array{
     *         slot: string,
     *         section: string,
     *         label: string,
     *         description: string,
     *         preview: string,
     *         is_custom: bool,
     *     },
     * }>
     */
    public function getSections(): array
    {
        $sections = [];

        foreach ($this->getImageSlots() as $imageSlot) {
            $heading = $imageSlot['section'];
            $sections[$heading] ??= [
                'heading' => $heading,
                'image' => null,
                'content' => null,
            ];
            $sections[$heading]['image'] = $imageSlot;
        }

        foreach ($this->getContentSlots() as $contentSlot) {
            $heading = $contentSlot['section'];
            $sections[$heading] ??= [
                'heading' => $heading,
                'image' => null,
                'content' => null,
            ];
            $sections[$heading]['content'] = $contentSlot;
        }

        return array_values($sections);
    }

    /**
     * @return list<array{
     *     slot: string,
     *     section: string,
     *     label: string,
     *     description: string,
     *     preview_url: ?string,
     *     alt: string,
     *     is_custom: bool,
     * }>
     */
    public function getImageSlots(): array
    {
        $pageImageService = app(PageImageService::class);

        return array_map(
            static function (PageSlot $slot) use ($pageImageService): array {
                $pageImage = $pageImageService->get($slot);

                return [
                    'slot' => $slot->value,
                    'section' => $slot->section(),
                    'label' => $slot->imageLabel(),
                    'description' => $slot->imageDescription(),
                    'preview_url' => $pageImageService->previewUrl($slot),
                    'alt' => $pageImageService->alt($slot),
                    'is_custom' => $pageImage !== null,
                ];
            },
            PageSlot::imageSlotsForGroup($this->contentGroup()),
        );
    }

    /**
     * @return list<array{
     *     slot: string,
     *     section: string,
     *     label: string,
     *     description: string,
     *     preview: string,
     *     is_custom: bool,
     * }>
     */
    public function getContentSlots(): array
    {
        $pageContentService = app(PageContentService::class);

        return array_map(
            static function (PageSlot $slot) use ($pageContentService): array {
                $markdown = $pageContentService->markdown($slot);
                $preview = Str::of(strip_tags(Str::markdown($markdown, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ])))->squish()->limit(220)->toString();

                return [
                    'slot' => $slot->value,
                    'section' => $slot->section(),
                    'label' => $slot->contentLabel(),
                    'description' => $slot->contentDescription(),
                    'preview' => $preview,
                    'is_custom' => $pageContentService->isCustom($slot),
                ];
            },
            PageSlot::contentSlotsForGroup($this->contentGroup()),
        );
    }

    public function changeImageAction(): Action
    {
        return Action::make('changeImage')
            ->label('Change Image')
            ->icon(Heroicon::OutlinedPhoto)
            ->modalWidth(Width::ThreeExtraLarge)
            ->modalHeading(function (array $arguments): string {
                $slot = $this->resolveImageSlot($arguments['slot'] ?? null);

                return $slot !== null ? "Change Image: {$slot->imageLabel()}" : 'Change Image';
            })
            ->modalDescription(function (array $arguments): ?string {
                return $this->resolveImageSlot($arguments['slot'] ?? null)?->imageDescription();
            })
            ->fillForm(function (array $arguments, PageImageService $pageImageService): array {
                $slot = $this->resolveImageSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return [];
                }

                $pageImage = $pageImageService->get($slot);

                return [
                    'existing_image' => $pageImage?->image_path,
                    'alt_text' => $pageImage?->alt_text,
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
                $slot = $this->resolveImageSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $uploadedImage = $data['uploaded_image'] ?? null;
                $existingImage = $data['existing_image'] ?? null;
                $altText = is_string($data['alt_text'] ?? null) ? $data['alt_text'] : null;

                $imagePath = $pageImageService->get($slot)?->image_path;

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
                    ->title("{$slot->imageLabel()} updated")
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
                $slot = $this->resolveImageSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return 'Remove Image';
                }

                return "Remove {$slot->imageLabel()} image?";
            })
            ->modalDescription('This will remove the custom image from this slot. The uploaded file will remain in Media > Files.')
            ->action(function (array $arguments, PageImageService $pageImageService): void {
                $slot = $this->resolveImageSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $pageImageService->reset($slot);

                Notification::make()
                    ->title("{$slot->imageLabel()} reset to default")
                    ->success()
                    ->send();
            });
    }

    public function editContentAction(): Action
    {
        return Action::make('editContent')
            ->label('Edit Content')
            ->icon(Heroicon::OutlinedPencilSquare)
            ->modalWidth(Width::ThreeExtraLarge)
            ->modalHeading(function (array $arguments): string {
                $slot = $this->resolveContentSlot($arguments['slot'] ?? null);

                return $slot !== null ? "Edit Content: {$slot->contentLabel()}" : 'Edit Content';
            })
            ->modalDescription(function (array $arguments): ?string {
                return $this->resolveContentSlot($arguments['slot'] ?? null)?->contentDescription();
            })
            ->fillForm(function (array $arguments, PageContentService $pageContentService): array {
                $slot = $this->resolveContentSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return [];
                }

                return [
                    'content' => $pageContentService->markdown($slot),
                ];
            })
            ->schema([
                MarkdownEditor::make('content')
                    ->label('Content (Markdown)')
                    ->required()
                    ->columnSpanFull(),
            ])
            ->action(function (
                array $data,
                array $arguments,
                PageContentService $pageContentService,
            ): void {
                $slot = $this->resolveContentSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $content = is_string($data['content'] ?? null) ? trim($data['content']) : '';

                if ($content === '') {
                    Notification::make()
                        ->title('Content cannot be empty')
                        ->warning()
                        ->send();

                    return;
                }

                $pageContentService->update($slot, $content);

                Notification::make()
                    ->title("{$slot->contentLabel()} updated")
                    ->success()
                    ->send();
            });
    }

    public function resetContentAction(): Action
    {
        return Action::make('resetContent')
            ->label('Reset to Default')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(function (array $arguments): string {
                $slot = $this->resolveContentSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return 'Reset Content';
                }

                return "Reset {$slot->contentLabel()} to default?";
            })
            ->modalDescription('This will replace your custom copy with the default club copy for this slot.')
            ->action(function (array $arguments, PageContentService $pageContentService): void {
                $slot = $this->resolveContentSlot($arguments['slot'] ?? null);

                if ($slot === null) {
                    return;
                }

                $pageContentService->reset($slot);

                Notification::make()
                    ->title("{$slot->contentLabel()} reset to default")
                    ->success()
                    ->send();
            });
    }

    protected function resolveImageSlot(mixed $slotValue): ?PageSlot
    {
        if (! is_string($slotValue)) {
            return null;
        }

        $slot = PageSlot::tryFrom($slotValue);

        if ($slot === null || ! $slot->hasImage() || $slot->group() !== $this->contentGroup()) {
            return null;
        }

        return $slot;
    }

    protected function resolveContentSlot(mixed $slotValue): ?PageSlot
    {
        if (! is_string($slotValue)) {
            return null;
        }

        $slot = PageSlot::tryFrom($slotValue);

        if ($slot === null || ! $slot->hasContent() || $slot->group() !== $this->contentGroup()) {
            return null;
        }

        return $slot;
    }
}
