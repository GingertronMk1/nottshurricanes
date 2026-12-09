<?php

use App\Filament\Pages\ImageGallery;
use App\Filament\Pages\ManageFiles;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Js;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->actingAs(User::factory()->create());
});

it('renders the image gallery page for an authenticated administrator', function (): void {
    Storage::fake('public');

    $this->get(ImageGallery::getUrl())
        ->assertOk()
        ->assertSee('No images uploaded yet.');
});

it('displays previews and copy url buttons only for uploaded images', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $photoPath = $service->uploadPhoto(UploadedFile::fake()->image('match-day.jpg'));
    $documentPath = $service->uploadDocument(UploadedFile::fake()->create('minutes.pdf', 50, 'application/pdf'));

    $previewUrl = route('admin.files.show', ['path' => $photoPath]);
    $publicUrl = $service->getPublicUrl($photoPath);

    Livewire::test(ImageGallery::class)
        ->assertSeeHtml('src="'.$previewUrl.'"')
        ->assertSee('Copy URL')
        ->assertSee('URL copied to clipboard')
        ->assertSee('Failed to copy URL to clipboard')
        ->assertSee('execCommand', false)
        ->assertSeeHtml(Js::from($publicUrl)->toHtml())
        ->assertDontSee(basename($documentPath));
});

it('groups the images and files pages under the same navigation group', function (): void {
    expect(ImageGallery::getNavigationGroup())->toBe('Media')
        ->and(ManageFiles::getNavigationGroup())->toBe('Media');
});
