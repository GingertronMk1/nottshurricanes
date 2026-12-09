<?php

namespace App\Filament\Resources\CommitteeMembers\Schemas;

use App\Models\User;
use App\Services\FileUploadService;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Http\UploadedFile;

class CommitteeMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(4)
            ->components([
                TextInput::make('role')
                    ->columnSpan(2)
                    ->required(),
                TextInput::make('name')
                    ->columnSpan(2)
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->columnSpan(1),
                TextInput::make('sort_order')
                    ->columnSpan(1)
                    ->numeric(),
                Select::make('user_id')
                    ->options(User::query()->pluck('name', 'id'))
                    ->columnSpan(1)
                    ->label('User (optional)'),
                Section::make('Profile Image')
                    ->description('Upload a new photo or select an existing image from the Media library.')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('uploaded_image')
                            ->label('Upload New Image')
                            ->helperText('Upload a new image (JPEG, PNG, WebP, GIF, or SVG). It will also be saved in Media > Files.')
                            ->storeFiles(false)
                            ->acceptedFileTypes(FileUploadService::PHOTO_MIME_TYPES),
                        ViewField::make('image_path')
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
                            ])
                            ->rule(static function (): Closure {
                                return static function (string $attribute, mixed $value, Closure $fail): void {
                                    if ($value === null || $value === '') {
                                        return;
                                    }

                                    $availablePaths = array_column(app(FileUploadService::class)->listImages(), 'path');

                                    if (! is_string($value) || ! in_array($value, $availablePaths, true)) {
                                        $fail('The selected image could not be found.');
                                    }
                                };
                            }),
                    ]),
            ]);
    }

    /**
     * Resolve an uploaded or selected image into the persisted image_path attribute.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function resolveImageData(array $data): array
    {
        $uploadedImage = $data['uploaded_image'] ?? null;
        unset($data['uploaded_image']);

        if ($uploadedImage instanceof UploadedFile) {
            $data['image_path'] = app(FileUploadService::class)->uploadPhoto($uploadedImage);
        } elseif (! is_string($data['image_path'] ?? null) || trim($data['image_path']) === '') {
            $data['image_path'] = null;
        }

        return $data;
    }
}
