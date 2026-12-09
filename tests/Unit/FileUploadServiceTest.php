<?php

use App\Services\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class);

it('uploads a valid document to the default disk', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $file = UploadedFile::fake()->create('policy.pdf', 100, 'application/pdf');

    $path = $service->uploadDocument($file);

    expect($path)->toStartWith('documents/');
    Storage::disk()->assertExists($path);
});

it('uploads a valid photo to the default disk', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $file = UploadedFile::fake()->image('team.jpg');

    $path = $service->uploadPhoto($file);

    expect($path)->toStartWith('photos/');
    Storage::disk()->assertExists($path);
});

it('rejects an unsupported document mime type', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $file = UploadedFile::fake()->image('photo.png');

    expect(fn () => $service->uploadDocument($file))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects an unsupported photo mime type', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $file = UploadedFile::fake()->create('notes.pdf', 50, 'application/pdf');

    expect(fn () => $service->uploadPhoto($file))
        ->toThrow(InvalidArgumentException::class);
});

it('deletes an uploaded file from storage', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $file = UploadedFile::fake()->image('avatar.png');
    $path = $service->uploadPhoto($file);

    expect($service->delete($path))->toBeTrue();
    Storage::disk()->assertMissing($path);
});

it('lists uploaded files with metadata and public urls', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $docPath = $service->uploadDocument(UploadedFile::fake()->create('guide.pdf', 50, 'application/pdf'));
    $photoPath = $service->uploadPhoto(UploadedFile::fake()->image('hero.jpg'));

    $files = $service->listFiles();

    expect($files)->toHaveCount(2)
        ->and($files[md5($docPath)]['type'])->toBe('document')
        ->and($files[md5($docPath)]['url'])->toBe($service->getPublicUrl($docPath))
        ->and($files[md5($photoPath)]['type'])->toBe('photo')
        ->and($files[md5($photoPath)]['url'])->toBe($service->getPublicUrl($photoPath));
});

it('lists only image files with listImages', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $service->uploadDocument(UploadedFile::fake()->create('guide.pdf', 50, 'application/pdf'));
    $photoPath = $service->uploadPhoto(UploadedFile::fake()->image('hero.png'));

    $images = $service->listImages();

    expect($images)->toHaveCount(1)
        ->and($images)->toHaveKey(md5($photoPath));
});

it('ignores livewire temporary files when listing files', function (): void {
    Storage::fake();

    $service = new FileUploadService;
    $photoPath = $service->uploadPhoto(UploadedFile::fake()->image('hero.png'));
    Storage::disk()->put('livewire-tmp/temp-upload.bin', 'temporary');

    $files = $service->listFiles();

    expect($files)->toHaveCount(1)
        ->and($files)->toHaveKey(md5($photoPath));
});
