<?php

use App\Services\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class);

it('uploads a valid document to the public disk', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $file = UploadedFile::fake()->create('policy.pdf', 100, 'application/pdf');

    $path = $service->uploadDocument($file);

    expect($path)->toStartWith('documents/');
    Storage::disk('public')->assertExists($path);
});

it('uploads a valid photo to the public disk', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $file = UploadedFile::fake()->image('team.jpg');

    $path = $service->uploadPhoto($file);

    expect($path)->toStartWith('photos/');
    Storage::disk('public')->assertExists($path);
});

it('rejects an unsupported document mime type', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $file = UploadedFile::fake()->image('photo.png');

    expect(fn () => $service->uploadDocument($file))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects an unsupported photo mime type', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $file = UploadedFile::fake()->create('notes.pdf', 50, 'application/pdf');

    expect(fn () => $service->uploadPhoto($file))
        ->toThrow(InvalidArgumentException::class);
});

it('deletes an uploaded file from storage', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $file = UploadedFile::fake()->image('avatar.png');
    $path = $service->uploadPhoto($file);

    expect($service->delete($path))->toBeTrue();
    Storage::disk('public')->assertMissing($path);
});
