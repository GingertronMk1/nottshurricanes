<?php

use App\Enums\PageImageSlot;
use App\Filament\Resources\CommitteeMembers\Pages\CreateCommitteeMember;
use App\Filament\Resources\CommitteeMembers\Pages\EditCommitteeMember;
use App\Models\CommitteeMember;
use App\Models\User;
use App\Services\FileUploadService;
use App\Services\PageImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
    $this->actingAs(User::factory()->create());
});

it('displays visual previews of uploaded images on the committee member form', function (): void {
    Storage::fake('public');

    $fileUploadService = new FileUploadService;
    $photoPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('chair.jpg'));
    $documentPath = $fileUploadService->uploadDocument(UploadedFile::fake()->create('minutes.pdf', 50, 'application/pdf'));

    $previewUrl = route('admin.files.show', ['path' => $photoPath]);

    Livewire::test(CreateCommitteeMember::class)
        ->assertSeeHtml('src="'.$previewUrl.'"')
        ->assertSee(basename($photoPath))
        ->assertDontSee(basename($documentPath));
});

it('allows an admin to upload a new image when creating a committee member and displays it on the committee page', function (): void {
    Storage::fake('public');

    $photo = UploadedFile::fake()->image('captain.jpg');

    Livewire::test(CreateCommitteeMember::class)
        ->fillForm([
            'role' => 'Club Captain',
            'name' => 'Alex Smith',
            'is_active' => true,
            'sort_order' => 1,
            'uploaded_image' => $photo,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $member = CommitteeMember::query()->where('name', 'Alex Smith')->first();

    expect($member)->not->toBeNull()
        ->and($member->image_path)->toStartWith('photos/');

    Storage::disk('public')->assertExists($member->image_path);

    $expectedUrl = (new FileUploadService)->getPublicUrl($member->image_path);

    $this->get(route('committee'))
        ->assertOk()
        ->assertSee('Alex Smith')
        ->assertSeeHtml('src="'.$expectedUrl.'"');
});

it('allows an admin to select an existing uploaded image and later clear it when editing a committee member', function (): void {
    Storage::fake('public');

    $fileUploadService = new FileUploadService;
    $existingPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('treasurer.jpg'));
    $clubLogoPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('logo.jpg'));

    app(PageImageService::class)->update(PageImageSlot::ClubLogo, $clubLogoPath);

    $member = CommitteeMember::factory()->create([
        'name' => 'Sam Taylor',
        'is_active' => true,
        'sort_order' => 1,
        'image_path' => null,
    ]);

    Livewire::test(EditCommitteeMember::class, ['record' => $member->id])
        ->fillForm([
            'image_path' => $existingPath,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $member->refresh();

    expect($member->image_path)->toBe($existingPath);

    $memberPhotoUrl = $fileUploadService->getPublicUrl($existingPath);
    $clubLogoUrl = $fileUploadService->getPublicUrl($clubLogoPath);

    $this->get(route('committee'))
        ->assertOk()
        ->assertSeeHtml('src="'.$memberPhotoUrl.'"');

    Livewire::test(EditCommitteeMember::class, ['record' => $member->id])
        ->fillForm([
            'image_path' => null,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $member->refresh();

    expect($member->image_path)->toBeNull();

    $this->get(route('committee'))
        ->assertOk()
        ->assertDontSeeHtml('src="'.$memberPhotoUrl.'"')
        ->assertSeeHtml('src="'.$clubLogoUrl.'"');
});

it('rejects a non-existent image_path when saving a committee member', function (): void {
    Storage::fake('public');

    $member = CommitteeMember::factory()->create([
        'image_path' => null,
    ]);

    Livewire::test(EditCommitteeMember::class, ['record' => $member->id])
        ->fillForm([
            'image_path' => 'photos/missing.jpg',
        ])
        ->call('save')
        ->assertHasFormErrors(['image_path']);

    expect($member->fresh()->image_path)->toBeNull();
});
