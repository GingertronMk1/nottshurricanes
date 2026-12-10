<?php

use App\Enums\PageSlot;
use App\Filament\Pages\ImageGallery;
use App\Filament\Pages\ManageFiles;
use App\Filament\Pages\PageContent\AboutUsPageContent;
use App\Filament\Pages\PageContent\BlogPageContent;
use App\Filament\Pages\PageContent\CommitteePageContent;
use App\Filament\Pages\PageContent\ExternalLinksPageContent;
use App\Filament\Pages\PageContent\FixturesPageContent;
use App\Filament\Pages\PageContent\HomePageContent;
use App\Filament\Pages\PageContent\TrainingPageContent;
use App\Models\PageImage;
use App\Models\User;
use App\Services\FileUploadService;
use App\Services\PageImageService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
    $this->freezeTime();
    $this->actingAs(User::factory()->create());
});

it('renders page images on their corresponding page content admin views and redirects guests', function (
    string $pageClass,
    PageSlot $expectedSlot,
    PageSlot $otherPageSlot,
): void {
    Storage::fake();

    $this->get($pageClass::getUrl())
        ->assertOk()
        ->assertDontSee('Club Logo')
        ->assertSee($expectedSlot->section())
        ->assertSee($expectedSlot->imageLabel())
        ->assertDontSee($otherPageSlot->imageLabel());

    auth()->logout();

    $this->get($pageClass::getUrl())->assertRedirect();
})->with([
    'home page' => [HomePageContent::class, PageSlot::HomeHero, PageSlot::AboutUsBanner],
    'about us' => [AboutUsPageContent::class, PageSlot::AboutUsBanner, PageSlot::HomeHero],
    'training' => [TrainingPageContent::class, PageSlot::TouchTrainingBanner, PageSlot::HomeHero],
    'fixtures' => [FixturesPageContent::class, PageSlot::TouchFixturesBanner, PageSlot::HomeHero],
    'committee' => [CommitteePageContent::class, PageSlot::CommitteeBanner, PageSlot::HomeHero],
    'external links' => [ExternalLinksPageContent::class, PageSlot::ExternalLinksBanner, PageSlot::HomeHero],
    'blog' => [BlogPageContent::class, PageSlot::BlogBanner, PageSlot::HomeHero],
]);

it('keeps image gallery and file management under the Media navigation group', function (): void {
    expect(ImageGallery::getNavigationGroup())->toBe('Media')
        ->and(ManageFiles::getNavigationGroup())->toBe('Media');
});

it('allows an admin to upload a new image and custom alt text for a page slot', function (): void {
    Storage::fake();

    $photo = UploadedFile::fake()->image('new-hero.jpg');

    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('changeImage')->arguments(['slot' => PageSlot::HomeHero->value]),
            data: [
                'uploaded_image' => $photo,
                'alt_text' => 'Hurricanes team huddle before kick-off',
            ],
        )
        ->assertHasNoActionErrors()
        ->assertNotified();

    $record = PageImage::query()->where('slot', PageSlot::HomeHero->value)->first();

    expect($record)->not->toBeNull()
        ->and($record->image_path)->toStartWith('photos/')
        ->and($record->alt_text)->toBe('Hurricanes team huddle before kick-off');

    Storage::disk()->assertExists($record->image_path);

    $expectedUrl = Storage::temporaryUrl($record->image_path, now()->addDay());

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeHtml('src="'.e($expectedUrl).'"')
        ->assertSeeHtml('alt="Hurricanes team huddle before kick-off"');
});

it('ignores attempts to edit or reset an image slot belonging to a different page', function (): void {
    Storage::fake();

    $fileUploadService = new FileUploadService;
    $existingPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('club-banner.jpg'));

    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('changeImage')->arguments(['slot' => PageSlot::AboutUsBanner->value]),
            data: [
                'existing_image' => $existingPath,
                'alt_text' => 'Should not be saved from Home page',
            ],
        );

    expect(PageImage::query()->count())->toBe(0);

    app(PageImageService::class)->update(PageSlot::AboutUsBanner, $existingPath, 'About Us banner');

    Livewire::test(HomePageContent::class)
        ->callAction(TestAction::make('resetImage')->arguments(['slot' => PageSlot::AboutUsBanner->value]));

    expect(PageImage::query()->where('slot', PageSlot::AboutUsBanner->value)->exists())->toBeTrue();
});

it('renders visual image previews for all uploaded images when opening the change image modal', function (): void {
    Storage::fake();

    $fileUploadService = new FileUploadService;
    $firstPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('first-photo.jpg'));
    $secondPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('second-photo.png'));
    $documentPath = $fileUploadService->uploadDocument(UploadedFile::fake()->create('policy.pdf', 50, 'application/pdf'));

    $firstPreview = route('admin.files.show', ['path' => $firstPath]);
    $secondPreview = route('admin.files.show', ['path' => $secondPath]);

    $component = Livewire::test(HomePageContent::class)
        ->mountAction(TestAction::make('changeImage')->arguments(['slot' => PageSlot::HomeHero->value]))
        ->assertActionMounted(TestAction::make('changeImage')->arguments(['slot' => PageSlot::HomeHero->value]));

    $modalHtml = implode('', $component->effects['partials'] ?? []);

    expect($modalHtml)
        ->toContain('src="'.$firstPreview.'"')
        ->toContain('src="'.$secondPreview.'"')
        ->toContain(basename($firstPath))
        ->toContain(basename($secondPath))
        ->not->toContain(basename($documentPath));
});

it('allows an admin to assign an existing uploaded image to a page slot', function (): void {
    Storage::fake();

    $fileUploadService = new FileUploadService;
    $existingPath = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('club-banner.jpg'));

    Livewire::test(AboutUsPageContent::class)
        ->callAction(
            TestAction::make('changeImage')->arguments(['slot' => PageSlot::AboutUsBanner->value]),
            data: [
                'existing_image' => $existingPath,
                'alt_text' => 'Hurricanes training pitch',
            ],
        )
        ->assertHasNoActionErrors()
        ->assertNotified();

    $expectedUrl = Storage::temporaryUrl($existingPath, now()->addDay());

    $this->get(route('about-us'))
        ->assertOk()
        ->assertSeeHtml('src="'.e($expectedUrl).'"')
        ->assertSeeHtml('alt="Hurricanes training pitch"');
});

it('rejects a non-existent existing_image path and warns when nothing is provided', function (): void {
    Storage::fake();

    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('changeImage')->arguments(['slot' => PageSlot::HomeHero->value]),
            data: [
                'existing_image' => 'photos/does-not-exist.jpg',
            ],
        );

    expect(PageImage::query()->count())->toBe(0);

    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('changeImage')->arguments(['slot' => PageSlot::HomeHero->value]),
            data: [
                'existing_image' => null,
                'alt_text' => '',
            ],
        );

    expect(PageImage::query()->count())->toBe(0);
});

it('allows an admin to reset a slot to default without deleting the uploaded file', function (): void {
    Storage::fake();

    $fileUploadService = new FileUploadService;
    $path = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('about-banner.jpg'));

    app(PageImageService::class)->update(PageSlot::AboutUsBanner, $path, 'Custom banner alt');

    $expectedUrl = Storage::temporaryUrl($path, now()->addDay());

    $this->get(route('about-us'))
        ->assertOk()
        ->assertSeeHtml('src="'.e($expectedUrl).'"');

    Livewire::test(AboutUsPageContent::class)
        ->callAction(TestAction::make('resetImage')->arguments(['slot' => PageSlot::AboutUsBanner->value]))
        ->assertHasNoActionErrors()
        ->assertNotified();

    expect(PageImage::query()->where('slot', PageSlot::AboutUsBanner->value)->exists())->toBeFalse();
    Storage::disk()->assertExists($path);

    $this->get(route('about-us'))
        ->assertOk()
        ->assertDontSeeHtml('src="'.e($expectedUrl).'"');
});

it('renders custom images across all currently specified public pages', function (PageSlot $slot, string $routeName): void {
    Storage::fake();

    $fileUploadService = new FileUploadService;
    $path = $fileUploadService->uploadPhoto(UploadedFile::fake()->image($slot->name.'.jpg'));

    app(PageImageService::class)->update($slot, $path, "Custom alt for {$slot->name}");

    $expectedUrl = Storage::temporaryUrl($path, now()->addDay());

    $this->get(route($routeName))
        ->assertOk()
        ->assertSeeHtml('src="'.e($expectedUrl).'"');
})->with([
    'home hero' => [PageSlot::HomeHero, 'home'],
    'home who are we' => [PageSlot::HomeWhoAreWe, 'home'],
    'home social club' => [PageSlot::HomeSocialClub, 'home'],
    'home call to action' => [PageSlot::HomeCallToAction, 'home'],
    'about us banner' => [PageSlot::AboutUsBanner, 'about-us'],
    'committee banner' => [PageSlot::CommitteeBanner, 'committee'],
    'external links banner' => [PageSlot::ExternalLinksBanner, 'external-links'],
    'blog banner' => [PageSlot::BlogBanner, 'blog.index'],
    'touch training banner' => [PageSlot::TouchTrainingBanner, 'touch-rugby.training-sessions'],
    'touch fixtures banner' => [PageSlot::TouchFixturesBanner, 'touch-rugby.fixtures.index'],
    'union training banner' => [PageSlot::UnionTrainingBanner, 'rugby-union.training-sessions'],
    'union fixtures banner' => [PageSlot::UnionFixturesBanner, 'rugby-union.fixtures.index'],
]);

it('hydrates cached page images safely when using a serialized cache store', function (): void {
    config()->set('cache.default', 'database');

    Storage::fake();

    $fileUploadService = new FileUploadService;
    $path = $fileUploadService->uploadPhoto(UploadedFile::fake()->image('cached-hero.jpg'));

    $service = app(PageImageService::class);
    $service->update(PageSlot::HomeHero, $path, 'Cached hero alt');

    // First call populates the serialized database cache; second call reads and unserializes it.
    $first = $service->get(PageSlot::HomeHero);
    $second = $service->get(PageSlot::HomeHero);

    expect($first)->toBeInstanceOf(PageImage::class)
        ->and($second)->toBeInstanceOf(PageImage::class)
        ->and($second?->image_path)->toBe($path)
        ->and($second?->alt_text)->toBe('Cached hero alt')
        ->and($service->url(PageSlot::HomeHero))->toBe(Storage::temporaryUrl($path, now()->addDay()));
});

it('falls back to a base64-encoded transparent png when a page image slot has no image set', function (): void {
    Storage::fake();

    $service = app(PageImageService::class);

    expect($service->url(PageSlot::HomeHero))->toBe(PageImageService::PLACEHOLDER_IMAGE);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeHtml('src="'.PageImageService::PLACEHOLDER_IMAGE.'"');
});
