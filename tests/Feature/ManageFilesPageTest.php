<?php

use App\Filament\Pages\ManageFiles;
use App\Models\User;
use App\Services\FileUploadService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->actingAs(User::factory()->create());
});

it('renders the files page for an authenticated administrator', function (): void {
    Storage::fake('public');

    $this->get(ManageFiles::getUrl())->assertOk();
});

it('uploads files via the filament action and lists them with their public urls', function (): void {
    Storage::fake('public');

    $photo = UploadedFile::fake()->image('team-photo.jpg');
    $document = UploadedFile::fake()->create('club-policy.pdf', 100, 'application/pdf');

    Livewire::test(ManageFiles::class)
        ->callAction('uploadFile', data: ['file' => $photo])
        ->assertHasNoActionErrors()
        ->callAction('uploadFile', data: ['file' => $document])
        ->assertHasNoActionErrors();

    $files = (new FileUploadService)->listFiles();

    expect($files)->toHaveCount(2);

    $urls = array_column($files, 'url');

    $component = Livewire::test(ManageFiles::class);

    foreach ($urls as $url) {
        $component->assertSee($url);
    }
});

it('deletes an uploaded file via the table delete action', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $path = $service->uploadPhoto(UploadedFile::fake()->image('banner.png'));
    $recordKey = md5($path);

    Storage::disk('public')->assertExists($path);

    Livewire::test(ManageFiles::class)
        ->callAction(TestAction::make('delete')->table($recordKey))
        ->assertHasNoActionErrors();

    Storage::disk('public')->assertMissing($path);
});

it('links each file to open in a new tab and allows admin panel users to view it', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $path = $service->uploadPhoto(UploadedFile::fake()->image('team.jpg'));
    $viewUrl = route('admin.files.show', ['path' => $path]);

    Livewire::test(ManageFiles::class)
        ->assertSeeHtml('href="'.$viewUrl.'"')
        ->assertSeeHtml('target="_blank"');

    $this->get($viewUrl)->assertOk();
});

it('redirects guests trying to view an uploaded file and returns 404 for missing files', function (): void {
    Storage::fake('public');

    $service = new FileUploadService;
    $path = $service->uploadDocument(UploadedFile::fake()->create('rules.pdf', 10, 'application/pdf'));

    $this->get(route('admin.files.show', ['path' => 'documents/missing.pdf']))
        ->assertNotFound();

    auth()->logout();

    $this->get(route('admin.files.show', ['path' => $path]))
        ->assertRedirect();
});
