<?php

use App\Enums\PageSlot;
use App\Filament\Pages\PageContent\AboutUsPageContent;
use App\Filament\Pages\PageContent\BlogPageContent;
use App\Filament\Pages\PageContent\CommitteePageContent;
use App\Filament\Pages\PageContent\ExternalLinksPageContent;
use App\Filament\Pages\PageContent\FixturesPageContent;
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
        ->and(FixturesPageContent::getNavigationGroup())->toBe('Page Content')
        ->and(CommitteePageContent::getNavigationGroup())->toBe('Page Content')
        ->and(ExternalLinksPageContent::getNavigationGroup())->toBe('Page Content')
        ->and(BlogPageContent::getNavigationGroup())->toBe('Page Content')
        ->and(FooterPageContent::getNavigationGroup())->toBe('Page Content');
});

it('renders each page content admin page with only its own content and image slots and redirects guests', function (
    string $pageClass,
    ?PageSlot $expectedContentSlot,
    PageSlot $otherContentSlot,
    ?PageSlot $expectedImageSlot,
    PageSlot $otherImageSlot,
): void {
    $response = $this->get($pageClass::getUrl())
        ->assertOk()
        ->assertDontSee($otherContentSlot->contentLabel())
        ->assertDontSee($otherImageSlot->imageLabel());

    if ($expectedContentSlot !== null) {
        $response->assertSee($expectedContentSlot->contentLabel());
    }

    if ($expectedImageSlot !== null) {
        $response->assertSee($expectedImageSlot->imageLabel());
    }

    auth()->logout();

    $this->get($pageClass::getUrl())->assertRedirect();
})->with([
    'home page' => [HomePageContent::class, PageSlot::HomeHero, PageSlot::AboutUsIntro, PageSlot::HomeHero, PageSlot::AboutUsBanner],
    'about us' => [AboutUsPageContent::class, PageSlot::AboutUsIntro, PageSlot::HomeHero, PageSlot::AboutUsBanner, PageSlot::HomeHero],
    'training' => [TrainingPageContent::class, PageSlot::TouchTraining, PageSlot::HomeHero, PageSlot::TouchTrainingBanner, PageSlot::HomeHero],
    'fixtures' => [FixturesPageContent::class, null, PageSlot::HomeHero, PageSlot::TouchFixturesBanner, PageSlot::HomeHero],
    'committee' => [CommitteePageContent::class, PageSlot::CommitteeIntro, PageSlot::HomeHero, PageSlot::CommitteeBanner, PageSlot::HomeHero],
    'external links' => [ExternalLinksPageContent::class, PageSlot::ExternalLinksIntro, PageSlot::HomeHero, PageSlot::ExternalLinksBanner, PageSlot::HomeHero],
    'blog' => [BlogPageContent::class, null, PageSlot::HomeHero, PageSlot::BlogBanner, PageSlot::HomeHero],
    'footer' => [FooterPageContent::class, PageSlot::FooterAbout, PageSlot::HomeHero, null, PageSlot::HomeHero],
]);

it('pairs matching image and content slots under the same section header', function (): void {
    $homeSections = collect((new HomePageContent)->getSections())->keyBy('heading');

    expect($homeSections->keys()->all())->toBe([
        'Hero',
        'Who Are We?',
        "We're a Social Club!",
        'So What Are You Waiting For?',
    ])
        ->and($homeSections->get('Who Are We?')['image']['slot'])->toBe(PageSlot::HomeWhoAreWe->value)
        ->and($homeSections->get('Who Are We?')['content']['slot'])->toBe(PageSlot::HomeWhoAreWe->value);

    $trainingSections = collect((new TrainingPageContent)->getSections())->keyBy('heading');

    expect($trainingSections->keys()->all())->toBe([
        'Touch Rugby Training',
        'Rugby Union Training',
        'Where Do We Train?',
    ])
        ->and($trainingSections->get('Touch Rugby Training')['image']['slot'])->toBe(PageSlot::TouchTrainingBanner->value)
        ->and($trainingSections->get('Touch Rugby Training')['content']['slot'])->toBe(PageSlot::TouchTraining->value)
        ->and($trainingSections->get('Where Do We Train?')['image'])->toBeNull()
        ->and($trainingSections->get('Where Do We Train?')['content']['slot'])->toBe(PageSlot::WhereDoWeTrain->value);
});

it('allows an admin to edit a content slot with markdown and renders it safely on the public page', function (): void {
    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('editContent')->arguments(['slot' => PageSlot::HomeWhoAreWe->value]),
            data: [
                'content' => "We are **Nottingham's inclusive rugby club**.\n\n<script>alert('xss')</script>\n\n[Visit us](https://example.com)",
            ],
        )
        ->assertHasNoActionErrors()
        ->assertNotified();

    $record = PageContent::query()->where('slot', PageSlot::HomeWhoAreWe->value)->first();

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
            TestAction::make('editContent')->arguments(['slot' => PageSlot::AboutUsIntro->value]),
            data: [
                'content' => 'Should not be saved from Home page.',
            ],
        );

    expect(PageContent::query()->count())->toBe(0);
});

it('validates that content is required when editing a slot', function (): void {
    Livewire::test(HomePageContent::class)
        ->callAction(
            TestAction::make('editContent')->arguments(['slot' => PageSlot::HomeHero->value]),
            data: [
                'content' => '',
            ],
        )
        ->assertHasActionErrors(['content' => 'required']);

    expect(PageContent::query()->count())->toBe(0);
});

it('allows an admin to reset a customized slot back to its default copy', function (): void {
    $service = app(PageContentService::class);
    $service->update(PageSlot::AboutUsIntro, 'Custom **About Us** copy for testing.');

    expect($service->isCustom(PageSlot::AboutUsIntro))->toBeTrue();

    $this->get(route('about-us'))
        ->assertOk()
        ->assertSeeHtml('<strong>About Us</strong>');

    Livewire::test(AboutUsPageContent::class)
        ->callAction(TestAction::make('resetContent')->arguments(['slot' => PageSlot::AboutUsIntro->value]))
        ->assertHasNoActionErrors()
        ->assertNotified();

    expect(PageContent::query()->where('slot', PageSlot::AboutUsIntro->value)->exists())->toBeFalse()
        ->and($service->isCustom(PageSlot::AboutUsIntro))->toBeFalse();

    $this->get(route('about-us'))
        ->assertOk()
        ->assertDontSee('Custom')
        ->assertSee('Founded in 2019, the Nottinghamshire Hurricanes');
});

it('renders custom markdown content across all public pages for every slot', function (PageSlot $slot, string $routeName): void {
    $marker = "Custom **{$slot->name}** markdown copy";

    app(PageContentService::class)->update($slot, $marker);

    $this->get(route($routeName))
        ->assertOk()
        ->assertSeeHtml("<strong>{$slot->name}</strong>");
})->with([
    'home hero' => [PageSlot::HomeHero, 'home'],
    'home who are we' => [PageSlot::HomeWhoAreWe, 'home'],
    'home social club' => [PageSlot::HomeSocialClub, 'home'],
    'home call to action' => [PageSlot::HomeCallToAction, 'home'],
    'about us intro' => [PageSlot::AboutUsIntro, 'about-us'],
    'about us touch rugby' => [PageSlot::AboutUsTouchRugby, 'about-us'],
    'about us rugby union' => [PageSlot::AboutUsRugbyUnion, 'about-us'],
    'about us social calendar' => [PageSlot::AboutUsSocialCalendar, 'about-us'],
    'touch training' => [PageSlot::TouchTraining, 'touch-rugby.training-sessions'],
    'union training' => [PageSlot::UnionTraining, 'rugby-union.training-sessions'],
    'where do we train' => [PageSlot::WhereDoWeTrain, 'about-us'],
    'external links intro' => [PageSlot::ExternalLinksIntro, 'external-links'],
    'committee intro' => [PageSlot::CommitteeIntro, 'committee'],
    'footer about' => [PageSlot::FooterAbout, 'home'],
]);

it('hydrates cached page content safely when using a serialized cache store', function (): void {
    config()->set('cache.default', 'database');

    $service = app(PageContentService::class);
    $service->update(PageSlot::HomeHero, 'Cached **hero** markdown');

    $first = $service->get(PageSlot::HomeHero);
    $second = $service->get(PageSlot::HomeHero);

    expect($first)->toBeInstanceOf(PageContent::class)
        ->and($second)->toBeInstanceOf(PageContent::class)
        ->and($second?->content)->toBe('Cached **hero** markdown')
        ->and($service->markdown(PageSlot::HomeHero))->toBe('Cached **hero** markdown');
});

it('falls back to default content when no database record exists for a slot', function (): void {
    $service = app(PageContentService::class);

    expect($service->get(PageSlot::HomeHero))->toBeNull()
        ->and($service->isCustom(PageSlot::HomeHero))->toBeFalse()
        ->and($service->markdown(PageSlot::HomeHero))->toBe(PageSlot::HomeHero->defaultContent());
});

it('seeds all page content slots idempotently without overwriting customized content', function (): void {
    $service = app(PageContentService::class);
    $service->update(PageSlot::TouchTraining, 'Custom touch training schedule.');

    $this->seed(PageContentSeeder::class);

    expect(PageContent::query()->count())->toBe(count(PageSlot::contentCases()))
        ->and($service->markdown(PageSlot::TouchTraining))->toBe('Custom touch training schedule.')
        ->and($service->isCustom(PageSlot::TouchTraining))->toBeTrue()
        ->and($service->isCustom(PageSlot::UnionTraining))->toBeFalse();

    $this->seed(PageContentSeeder::class);

    expect(PageContent::query()->count())->toBe(count(PageSlot::contentCases()));
});
