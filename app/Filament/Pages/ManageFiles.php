<?php

namespace App\Filament\Pages;

use App\Services\FileUploadService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Number;
use UnitEnum;

class ManageFiles extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $navigationLabel = 'Files';

    protected static ?string $title = 'Files';

    protected static ?string $slug = 'files';

    protected string $view = 'filament.pages.manage-files';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('uploadFile')
                ->label('Upload File')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->schema([
                    FileUpload::make('file')
                        ->label('File')
                        ->required()
                        ->storeFiles(false)
                        ->acceptedFileTypes([
                            ...FileUploadService::DOCUMENT_MIME_TYPES,
                            ...FileUploadService::PHOTO_MIME_TYPES,
                        ]),
                ])
                ->action(function (array $data, FileUploadService $fileUploadService): void {
                    /** @var UploadedFile $uploadedFile */
                    $uploadedFile = $data['file'];
                    $mimeType = $uploadedFile->getMimeType();
                    $isPhoto = in_array($mimeType, FileUploadService::PHOTO_MIME_TYPES, true);

                    if ($isPhoto) {
                        $fileUploadService->uploadPhoto($uploadedFile);
                    } else {
                        $fileUploadService->uploadDocument($uploadedFile);
                    }

                    Notification::make()
                        ->title('File uploaded successfully')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (FileUploadService $fileUploadService): array => $fileUploadService->listFiles())
            ->columns([
                TextColumn::make('filename')
                    ->label('File'),
                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'photo' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('url')
                    ->label('Public URL')
                    ->url(
                        fn (array $record): ?string => is_string($record['path'] ?? null)
                            ? route('admin.files.show', ['path' => $record['path']])
                            : null,
                        shouldOpenInNewTab: true,
                    ),
                TextColumn::make('size')
                    ->label('Size')
                    ->formatStateUsing(fn (int $state): string => Number::fileSize($state)),
                TextColumn::make('last_modified')
                    ->label('Uploaded')
                    ->dateTime(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Open')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(
                        fn (array $record): ?string => is_string($record['path'] ?? null)
                            ? route('admin.files.show', ['path' => $record['path']])
                            : null,
                        shouldOpenInNewTab: true,
                    ),
                Action::make('delete')
                    ->label('Delete')
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (array $record, FileUploadService $fileUploadService): void {
                        if (! is_string($record['path'] ?? null)) {
                            return;
                        }

                        $fileUploadService->delete($record['path']);

                        Notification::make()
                            ->title('File deleted')
                            ->success()
                            ->send();
                    }),
            ])
            ->emptyStateHeading('No files uploaded yet');
    }
}
