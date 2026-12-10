<?php

use App\Filament\Resources\CommitteeMembers\Pages\CreateCommitteeMember;
use App\Filament\Resources\CommitteeMembers\Pages\EditCommitteeMember;
use App\Models\CommitteeMember;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
    $this->freezeTime();
    $this->actingAs(User::factory()->create());
});

it('displays visual previews of uploaded images on the committee member form', function (): void {
    Storage::fake();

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
    Storage::fake();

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

    Storage::disk()->assertExists($member->image_path);

    $expectedUrl = Storage::temporaryUrl($member->image_path, now()->addDay());

    $this->get(route('committee'))
        ->assertOk()
        ->assertSee('Alex Smith')
        ->assertSeeHtml('src="'.e($expectedUrl).'"');
});

it('allows an admin to select an existing uploaded image and later clear it when editing a committee member', function (): void {
    Storage::fake();

    $fileUploadService = new FileUploadService;
    $existingPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('treasurer.jpg'));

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

    $memberPhotoUrl = Storage::temporaryUrl($existingPath, now()->addDay());

    $this->get(route('committee'))
        ->assertOk()
        ->assertSeeHtml('src="'.e($memberPhotoUrl).'"');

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
        ->assertDontSeeHtml('src="'.e($memberPhotoUrl).'"')
        ->assertSeeHtml('src="'.Vite::asset('resources/images/club_logo.jpg').'"');
});

it('rejects a non-existent image_path when saving a committee member', function (): void {
    Storage::fake();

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
