<?php

use App\Enums\PageContentSlot;
use App\Filament\Pages\PageContent\AboutUsPageContent;
use App\Filament\Pages\PageContent\CommitteePageContent;
use App\Filament\Pages\PageContent\ExternalLinksPageContent;
use App\Filament\Pages\PageContent\FooterPageContent;
use App\Filament\Pages\PageContent\HomePageContent;
use App\Filament\Pages\PageContent\TrainingPageContent;
use App\Models\PageContent;
use App\Models\User;
use App\Services\PageContentService;
use Database\Seeders\PageContentSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
    $this->actingAs(User::factory()->create());
});

it('groups all page content admin pages under the Page Content navigation group', function (): void {
    expect(HomePageContent::getNavigationGroup())->toBe('Page Content')
        ->and(AboutUsPageContent::getNavigationGroup())->toBe('Page Content')
        ->and(TrainingPageContent::getNavigationGroup())->toBe('Page Content')
        ->and(CommitteePageContent::getNavigationGroup())->toBe('Page Content')
        ->and(ExternalLinksPageContent::getNavigationGroup())->toBe('Page Content')
        ->and(FooterPageContent::getNavigationGroup())->toBe('Page Content');
});

it('renders each page content admin page with only its own slots and redirects guests', function (
    string $pageClass,
    PageContentSlot $expectedSlot,
    PageContentSlot $otherPageSlot,
): void {
    $this->get($pageClass::getUrl())
        ->assertOk()
        ->assertSee($expectedSlot->label())
        ->assertDontSee($otherPageSlot->label());

    auth()->logout();

    $this->get($pageClass::getUrl())->assertRedirect();
})->with([
    'home page' => [HomePageContent::class, PageContentSlot::HomeHero, PageContentSlot::AboutUsIntro],
    'about us' => [AboutUsPageContent::class, PageContentSlot::AboutUsIntro, PageContentSlot::HomeHero],
    'training' => [TrainingPageContent::class, PageContentSlot::TouchTraining, PageContentSlot::HomeHero],
    'committee' => [CommitteePageContent::class, PageContentSlot::CommitteeIntro, PageContentSlot::HomeHero],
    'external links' => [ExternalLinksPageContent::class, PageContentSlot::ExternalLinksIntro, PageContentSlot::HomeHero],
    'footer' => [FooterPageContent::class, PageContentSlot::FooterAbout, PageContentSlot::HomeHero],
]);

it('allows an admin to edit a content slot with markdown and renders it safely on the public page', function (): void {
    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('editContent')->arguments(['slot' => PageContentSlot::HomeWhoAreWe->value]),
            data: [
                'content' => "We are **Nottingham's inclusive rugby club**.\n\n<script>alert('xss')</script>\n\n[Visit us](https://example.com)",
            ],
        )
        ->assertHasNoActionErrors()
        ->assertNotified();

    $record = PageContent::query()->where('slot', PageContentSlot::HomeWhoAreWe->value)->first();

    expect($record)->not->toBeNull()
        ->and($record->content)->toContain("**Nottingham's inclusive rugby club**");

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeHtml("<strong>Nottingham's inclusive rugby club</strong>")
        ->assertSeeHtml('<a href="https://example.com">Visit us</a>')
        ->assertDontSeeHtml("<script>alert('xss')</script>");
});

it('ignores attempts to edit a slot belonging to a different page', function (): void {
    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('editContent')->arguments(['slot' => PageContentSlot::AboutUsIntro->value]),
            data: [
                'content' => 'Should not be saved from Home page.',
            ],
        );

    expect(PageContent::query()->count())->toBe(0);
});

it('validates that content is required when editing a slot', function (): void {
    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('editContent')->arguments(['slot' => PageContentSlot::HomeHero->value]),
            data: [
                'content' => '',
            ],
        )
        ->assertHasActionErrors(['content' => 'required']);

    expect(PageContent::query()->count())->toBe(0);
});

it('allows an admin to reset a customized slot back to its default copy', function (): void {
    $service = app(PageContentService::class);
    $service->update(PageContentSlot::AboutUsIntro, 'Custom **About Us** copy for testing.');

    expect($service->isCustom(PageContentSlot::AboutUsIntro))->toBeTrue();

    $this->get(route('about-us'))
        ->assertOk()
        ->assertSeeHtml('<strong>About Us</strong>');

    Livewire::test(AboutUsPageContent::class)
        ->callAction(TestAction::make('resetContent')->arguments(['slot' => PageContentSlot::AboutUsIntro->value]))
        ->assertHasNoActionErrors()
        ->assertNotified();

    expect(PageContent::query()->where('slot', PageContentSlot::AboutUsIntro->value)->exists())->toBeFalse()
        ->and($service->isCustom(PageContentSlot::AboutUsIntro))->toBeFalse();

    $this->get(route('about-us'))
        ->assertOk()
        ->assertDontSee('Custom')
        ->assertSee('Founded in 2019, the Nottinghamshire Hurricanes');
});

it('renders custom markdown content across all public pages for every slot', function (PageContentSlot $slot, string $routeName): void {
    $marker = "Custom **{$slot->name}** markdown copy";

    app(PageContentService::class)->update($slot, $marker);

    $this->get(route($routeName))
        ->assertOk()
        ->assertSeeHtml("<strong>{$slot->name}</strong>");
})->with([
    'home hero' => [PageContentSlot::HomeHero, 'home'],
    'home who are we' => [PageContentSlot::HomeWhoAreWe, 'home'],
    'home social club' => [PageContentSlot::HomeSocialClub, 'home'],
    'home call to action' => [PageContentSlot::HomeCallToAction, 'home'],
    'about us intro' => [PageContentSlot::AboutUsIntro, 'about-us'],
    'about us touch rugby' => [PageContentSlot::AboutUsTouchRugby, 'about-us'],
    'about us rugby union' => [PageContentSlot::AboutUsRugbyUnion, 'about-us'],
    'about us social calendar' => [PageContentSlot::AboutUsSocialCalendar, 'about-us'],
    'touch training' => [PageContentSlot::TouchTraining, 'touch-rugby.training-sessions'],
    'union training' => [PageContentSlot::UnionTraining, 'rugby-union.training-sessions'],
    'where do we train' => [PageContentSlot::WhereDoWeTrain, 'about-us'],
    'external links intro' => [PageContentSlot::ExternalLinksIntro, 'external-links'],
    'committee intro' => [PageContentSlot::CommitteeIntro, 'committee'],
    'footer about' => [PageContentSlot::FooterAbout, 'home'],
]);

it('hydrates cached page content safely when using a serialized cache store', function (): void {
    config()->set('cache.default', 'database');

    $service = app(PageContentService::class);
    $service->update(PageContentSlot::HomeHero, 'Cached **hero** markdown');

    $first = $service->get(PageContentSlot::HomeHero);
    $second = $service->get(PageContentSlot::HomeHero);

    expect($first)->toBeInstanceOf(PageContent::class)
        ->and($second)->toBeInstanceOf(PageContent::class)
        ->and($second?->content)->toBe('Cached **hero** markdown')
        ->and($service->markdown(PageContentSlot::HomeHero))->toBe('Cached **hero** markdown');
});

it('falls back to default content when no database record exists for a slot', function (): void {
    $service = app(PageContentService::class);

    expect($service->get(PageContentSlot::HomeHero))->toBeNull()
        ->and($service->isCustom(PageContentSlot::HomeHero))->toBeFalse()
        ->and($service->markdown(PageContentSlot::HomeHero))->toBe(PageContentSlot::HomeHero->defaultContent());
});

it('seeds all page content slots idempotently without overwriting customized content', function (): void {
    $service = app(PageContentService::class);
    $service->update(PageContentSlot::TouchTraining, 'Custom touch training schedule.');

    $this->seed(PageContentSeeder::class);

    expect(PageContent::query()->count())->toBe(count(PageContentSlot::cases()))
        ->and($service->markdown(PageContentSlot::TouchTraining))->toBe('Custom touch training schedule.')
        ->and($service->isCustom(PageContentSlot::TouchTraining))->toBeTrue()
        ->and($service->isCustom(PageContentSlot::UnionTraining))->toBeFalse();

    $this->seed(PageContentSeeder::class);

    expect(PageContent::query()->count())->toBe(count(PageContentSlot::cases()));
});
