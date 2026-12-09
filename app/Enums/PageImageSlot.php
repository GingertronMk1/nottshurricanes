<?php

namespace App\Enums;

enum PageImageSlot: string
{
    case ClubLogo = 'site.club_logo';

    case HomeHero = 'home.hero';
    case HomeWhoAreWe = 'home.who_are_we';
    case HomeSocialClub = 'home.social_club';
    case HomeCallToAction = 'home.call_to_action';

    case AboutUsBanner = 'about_us.banner';
    case CommitteeBanner = 'committee.banner';
    case ExternalLinksBanner = 'external_links.banner';
    case BlogBanner = 'blog.banner';
    case TouchTrainingBanner = 'touch_rugby.training_banner';
    case TouchFixturesBanner = 'touch_rugby.fixtures_banner';
    case UnionTrainingBanner = 'rugby_union.training_banner';
    case UnionFixturesBanner = 'rugby_union.fixtures_banner';

    public function label(): string
    {
        return match ($this) {
            self::ClubLogo => 'Club Logo',
            self::HomeHero => 'Hero Background',
            self::HomeWhoAreWe => 'Who Are We?',
            self::HomeSocialClub => "We're a Social Club!",
            self::HomeCallToAction => 'So What Are You Waiting For?',
            self::AboutUsBanner => 'About Us Banner',
            self::CommitteeBanner => 'Our Committee Banner',
            self::ExternalLinksBanner => 'External Links Banner',
            self::BlogBanner => 'Blog Banner',
            self::TouchTrainingBanner => 'Touch Rugby Training Banner',
            self::TouchFixturesBanner => 'Touch Rugby Fixtures Banner',
            self::UnionTrainingBanner => 'Rugby Union Training Banner',
            self::UnionFixturesBanner => 'Rugby Union Fixtures Banner',
        };
    }

    public function group(): string
    {
        return match ($this) {
            self::ClubLogo => 'Site-wide',
            self::HomeHero,
            self::HomeWhoAreWe,
            self::HomeSocialClub,
            self::HomeCallToAction => 'Home Page',
            self::AboutUsBanner,
            self::CommitteeBanner,
            self::ExternalLinksBanner,
            self::BlogBanner,
            self::TouchTrainingBanner,
            self::TouchFixturesBanner,
            self::UnionTrainingBanner,
            self::UnionFixturesBanner => 'Page Banners',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ClubLogo => 'Shown in the site header, footer, and as the fallback committee photo.',
            self::HomeHero => 'Full-bleed background photo behind the hero on the home page.',
            self::HomeWhoAreWe => 'Photo alongside the "Who are we?" section on the home page.',
            self::HomeSocialClub => 'Photo alongside the "We\'re a social club!" section on the home page.',
            self::HomeCallToAction => 'Photo alongside the closing call-to-action on the home page.',
            self::AboutUsBanner => 'Optional background photo for the About Us page banner.',
            self::CommitteeBanner => 'Optional background photo for the Our Committee page banner.',
            self::ExternalLinksBanner => 'Optional background photo for the External Links page banner.',
            self::BlogBanner => 'Optional background photo for the Club News / Blog page banner.',
            self::TouchTrainingBanner => 'Optional background photo for the Touch Rugby Training page banner.',
            self::TouchFixturesBanner => 'Optional background photo for the Touch Rugby Fixtures page banner.',
            self::UnionTrainingBanner => 'Optional background photo for the Rugby Union Training page banner.',
            self::UnionFixturesBanner => 'Optional background photo for the Rugby Union Fixtures page banner.',
        };
    }

    public function defaultAsset(): ?string
    {
        return match ($this) {
            self::ClubLogo => 'resources/images/club_logo.jpg',
            self::HomeHero,
            self::HomeWhoAreWe,
            self::HomeSocialClub,
            self::HomeCallToAction,
            self::AboutUsBanner,
            self::CommitteeBanner,
            self::ExternalLinksBanner,
            self::BlogBanner,
            self::TouchTrainingBanner,
            self::TouchFixturesBanner,
            self::UnionTrainingBanner,
            self::UnionFixturesBanner => null,
        };
    }

    public function defaultAlt(): string
    {
        return match ($this) {
            self::ClubLogo => 'Nottinghamshire Hurricanes crest',
            self::HomeHero => 'Nottinghamshire Hurricanes playing rugby in Manchester',
            self::HomeWhoAreWe => 'Ro in Manchester',
            self::HomeSocialClub => 'Bas looking stern',
            self::HomeCallToAction => 'Jack at the Nottinghamshire Hurricanes',
            self::AboutUsBanner => 'About the Nottinghamshire Hurricanes',
            self::CommitteeBanner => 'Nottinghamshire Hurricanes committee',
            self::ExternalLinksBanner => 'Nottinghamshire Hurricanes external links',
            self::BlogBanner => 'Nottinghamshire Hurricanes club news',
            self::TouchTrainingBanner => 'Nottinghamshire Hurricanes touch rugby training',
            self::TouchFixturesBanner => 'Nottinghamshire Hurricanes touch rugby fixtures',
            self::UnionTrainingBanner => 'Nottinghamshire Hurricanes rugby union training',
            self::UnionFixturesBanner => 'Nottinghamshire Hurricanes rugby union fixtures',
        };
    }

    /**
     * Group all slots in display order.
     *
     * @return array<string, list<self>>
     */
    public static function grouped(): array
    {
        $grouped = [];

        foreach (self::cases() as $slot) {
            $grouped[$slot->group()][] = $slot;
        }

        return $grouped;
    }
}
