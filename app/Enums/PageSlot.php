<?php

namespace App\Enums;

enum PageSlot: string
{
    case HomeHero = 'home.hero';
    case HomeWhoAreWe = 'home.who_are_we';
    case HomeSocialClub = 'home.social_club';
    case HomeCallToAction = 'home.call_to_action';

    case AboutUsBanner = 'about_us.banner';
    case AboutUsIntro = 'about_us.intro';
    case AboutUsTouchRugby = 'about_us.touch_rugby';
    case AboutUsRugbyUnion = 'about_us.rugby_union';
    case AboutUsSocialCalendar = 'about_us.social_calendar';

    case TouchTrainingBanner = 'touch_rugby.training_banner';
    case TouchTraining = 'touch_rugby.training';
    case UnionTrainingBanner = 'rugby_union.training_banner';
    case UnionTraining = 'rugby_union.training';
    case WhereDoWeTrain = 'shared.where_do_we_train';

    case TouchFixturesBanner = 'touch_rugby.fixtures_banner';
    case UnionFixturesBanner = 'rugby_union.fixtures_banner';

    case CommitteeBanner = 'committee.banner';
    case CommitteeIntro = 'committee.intro';

    case ExternalLinksBanner = 'external_links.banner';
    case ExternalLinksIntro = 'external_links.intro';

    case BlogBanner = 'blog.banner';

    case FooterAbout = 'shared.footer_about';

    public function hasImage(): bool
    {
        return match ($this) {
            self::HomeHero,
            self::HomeWhoAreWe,
            self::HomeSocialClub,
            self::HomeCallToAction,
            self::AboutUsBanner,
            self::TouchTrainingBanner,
            self::UnionTrainingBanner,
            self::TouchFixturesBanner,
            self::UnionFixturesBanner,
            self::CommitteeBanner,
            self::ExternalLinksBanner,
            self::BlogBanner => true,
            default => false,
        };
    }

    public function hasContent(): bool
    {
        return match ($this) {
            self::HomeHero,
            self::HomeWhoAreWe,
            self::HomeSocialClub,
            self::HomeCallToAction,
            self::AboutUsIntro,
            self::AboutUsTouchRugby,
            self::AboutUsRugbyUnion,
            self::AboutUsSocialCalendar,
            self::TouchTraining,
            self::UnionTraining,
            self::WhereDoWeTrain,
            self::CommitteeIntro,
            self::ExternalLinksIntro,
            self::FooterAbout => true,
            default => false,
        };
    }

    public function group(): string
    {
        return match ($this) {
            self::HomeHero,
            self::HomeWhoAreWe,
            self::HomeSocialClub,
            self::HomeCallToAction => 'Home Page',
            self::AboutUsBanner,
            self::AboutUsIntro,
            self::AboutUsTouchRugby,
            self::AboutUsRugbyUnion,
            self::AboutUsSocialCalendar => 'About Us',
            self::TouchTrainingBanner,
            self::TouchTraining,
            self::UnionTrainingBanner,
            self::UnionTraining,
            self::WhereDoWeTrain => 'Training',
            self::TouchFixturesBanner,
            self::UnionFixturesBanner => 'Fixtures',
            self::CommitteeBanner,
            self::CommitteeIntro => 'Our Committee',
            self::ExternalLinksBanner,
            self::ExternalLinksIntro => 'External Links',
            self::BlogBanner => 'Blog',
            self::FooterAbout => 'Footer',
        };
    }

    public function section(): string
    {
        return match ($this) {
            self::HomeHero => 'Hero',
            self::HomeWhoAreWe => 'Who Are We?',
            self::HomeSocialClub => "We're a Social Club!",
            self::HomeCallToAction => 'So What Are You Waiting For?',
            self::AboutUsBanner,
            self::AboutUsIntro => 'About Us',
            self::AboutUsTouchRugby => 'Touch Rugby Summary',
            self::AboutUsRugbyUnion => 'Rugby Union Summary',
            self::AboutUsSocialCalendar => 'Social Calendar Summary',
            self::TouchTrainingBanner,
            self::TouchTraining => 'Touch Rugby Training',
            self::UnionTrainingBanner,
            self::UnionTraining => 'Rugby Union Training',
            self::WhereDoWeTrain => 'Where Do We Train?',
            self::TouchFixturesBanner => 'Touch Rugby Fixtures',
            self::UnionFixturesBanner => 'Rugby Union Fixtures',
            self::CommitteeBanner,
            self::CommitteeIntro => 'Our Committee',
            self::ExternalLinksBanner,
            self::ExternalLinksIntro => 'External Links',
            self::BlogBanner => 'Blog',
            self::FooterAbout => 'Footer Club Summary',
        };
    }

    public function imageLabel(): string
    {
        return match ($this) {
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
            default => $this->section(),
        };
    }

    public function contentLabel(): string
    {
        return match ($this) {
            self::HomeHero => 'Hero Introduction',
            self::HomeWhoAreWe => 'Who Are We?',
            self::HomeSocialClub => "We're a Social Club!",
            self::HomeCallToAction => 'So What Are You Waiting For?',
            self::AboutUsIntro => 'Club Introduction',
            self::AboutUsTouchRugby => 'Touch Rugby Summary',
            self::AboutUsRugbyUnion => 'Rugby Union Summary',
            self::AboutUsSocialCalendar => 'Social Calendar Summary',
            self::TouchTraining => 'Touch Rugby Training',
            self::UnionTraining => 'Rugby Union Training',
            self::WhereDoWeTrain => 'Where Do We Train?',
            self::ExternalLinksIntro => 'External Links Introduction',
            self::CommitteeIntro => 'Our Committee Introduction',
            self::FooterAbout => 'Footer Club Summary',
            default => $this->section(),
        };
    }

    public function imageDescription(): string
    {
        return match ($this) {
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
            default => '',
        };
    }

    public function contentDescription(): string
    {
        return match ($this) {
            self::HomeHero => 'Introductory text displayed in the hero banner on the home page.',
            self::HomeWhoAreWe => 'Body copy for the "Who are we?" section on the home page.',
            self::HomeSocialClub => 'Body copy for the "We\'re a social club!" section on the home page.',
            self::HomeCallToAction => 'Closing call-to-action copy near the bottom of the home page.',
            self::AboutUsIntro => 'Main introductory text on the About Us page.',
            self::AboutUsTouchRugby => 'Short Touch Rugby overview shown in the About Us highlights list.',
            self::AboutUsRugbyUnion => 'Short Rugby Union overview shown in the About Us highlights list.',
            self::AboutUsSocialCalendar => 'Short Social Calendar overview shown in the About Us highlights list.',
            self::TouchTraining => 'Main details and guidance shown on the Touch Rugby Training page.',
            self::UnionTraining => 'Main details and guidance shown on the Rugby Union Training page.',
            self::WhereDoWeTrain => 'Training ground description and address shared across About Us and Training pages.',
            self::ExternalLinksIntro => 'Introductory text shown above the links list on the External Links page.',
            self::CommitteeIntro => 'Introductory text shown above the committee members on the Our Committee page.',
            self::FooterAbout => 'Short club description displayed in the site footer.',
            default => '',
        };
    }

    public function defaultAlt(): string
    {
        return match ($this) {
            self::HomeHero => 'Nottinghamshire Hurricanes playing rugby in Manchester',
            self::HomeWhoAreWe => 'Who we are',
            self::HomeSocialClub => 'A social club',
            self::HomeCallToAction => 'Join us!',
            self::AboutUsBanner => 'About the Nottinghamshire Hurricanes',
            self::CommitteeBanner => 'Nottinghamshire Hurricanes committee',
            self::ExternalLinksBanner => 'Nottinghamshire Hurricanes external links',
            self::BlogBanner => 'Nottinghamshire Hurricanes club news',
            self::TouchTrainingBanner => 'Nottinghamshire Hurricanes touch rugby training',
            self::TouchFixturesBanner => 'Nottinghamshire Hurricanes touch rugby fixtures',
            self::UnionTrainingBanner => 'Nottinghamshire Hurricanes rugby union training',
            self::UnionFixturesBanner => 'Nottinghamshire Hurricanes rugby union fixtures',
            default => '',
        };
    }

    public function defaultContent(): string
    {
        return match ($this) {
            self::HomeHero => "Nottingham's first and only LGBTQ+ inclusive rugby club. Touch rugby and rugby union for players of all abilities, genders, and sexualities.",
            self::HomeWhoAreWe => <<<'MARKDOWN'
We are the Nottinghamshire Hurricanes, Nottingham's first and only LGBTQ+ inclusive rugby club. We compete in the IGR North league in touch rugby, as well as training for rugby union.

We welcome players of all abilities, genders, and sexualities for both touch and contact rugby. So long as you're over 18, the risk assessments are a bugger otherwise.
MARKDOWN,
            self::HomeSocialClub => "Rugby is only one small part of what we do at the Hurricanes. Whether it is post-tournament socials, board game cafe trips, or joint socials with other LGBTQIA+ groups in Nottingham, there's always something to do that doesn't involve funny-shaped balls!",
            self::HomeCallToAction => "The first month is on the house, there's no experience required, and we have a range of players from all walks of life. So come on down to one of our training sessions, or get in touch with us via our social media channels to find out more!",
            self::AboutUsIntro => <<<'MARKDOWN'
Founded in 2019, the Nottinghamshire Hurricanes are Nottinghamshire's first and only LGBTQ+ inclusive rugby club. We compete in the IGR North league in touch rugby and train for rugby union.

We welcome players of all abilities, genders, and sexualities aged 18 and over. Whether you have played rugby for years or have never picked up a ball before, your first month of training is free.
MARKDOWN,
            self::AboutUsTouchRugby => 'Competitive IGR North touch rugby alongside welcoming weekly training sessions.',
            self::AboutUsRugbyUnion => 'Contact rugby training and fixtures for new and experienced players alike.',
            self::AboutUsSocialCalendar => "Post-tournament socials, board game cafes, and events with Nottingham's LGBTQIA+ community.",
            self::TouchTraining => <<<'MARKDOWN'
Complete beginners and seasoned players train together in our weekly touch rugby sessions. Bring boots or trainers, comfortable sports kit, and a bottle of water.

Your **first month is free** with no commitment before deciding whether to join as a full member. Sessions are open to adults aged **18 and over** — get in touch via our social channels if you have any questions before coming down.
MARKDOWN,
            self::UnionTraining => <<<'MARKDOWN'
Complete beginners and seasoned players train together in our rugby union sessions, building confidence in contact and teamwork. Bring boots, a gumshield, comfortable sports kit, and a bottle of water.

Your **first month is free** with no commitment before deciding whether to join as a full member. Sessions are open to adults aged **18 and over** — get in touch via our social channels if you have any questions before coming down.
MARKDOWN,
            self::WhereDoWeTrain => <<<'MARKDOWN'
We train at Nottingham Casuals in Beeston. Players of all experience levels are welcome, and your first month is free.

> **Nottingham Casuals Rugby Club**
> Canal Side, Beeston, Nottingham, NG9 1NG
MARKDOWN,
            self::ExternalLinksIntro => 'Find our official club shop and social media channels below — they are the best way to keep up to date with training, fixtures, and socials.',
            self::CommitteeIntro => 'Meet the volunteers who keep the Nottinghamshire Hurricanes running on and off the pitch.',
            self::FooterAbout => "Nottingham's first and only LGBTQ+ inclusive rugby club. Welcoming players of all abilities, genders, and sexualities for touch rugby and rugby union.",
            default => '',
        };
    }

    /**
     * Retrieve all slots that support an image.
     *
     * @return list<self>
     */
    public static function imageCases(): array
    {
        return array_values(array_filter(
            self::cases(),
            static fn (self $slot): bool => $slot->hasImage(),
        ));
    }

    /**
     * Retrieve all slots that support Markdown content.
     *
     * @return list<self>
     */
    public static function contentCases(): array
    {
        return array_values(array_filter(
            self::cases(),
            static fn (self $slot): bool => $slot->hasContent(),
        ));
    }

    /**
     * Retrieve all slots belonging to a given group in display order.
     *
     * @return list<self>
     */
    public static function forGroup(string $group): array
    {
        return array_values(array_filter(
            self::cases(),
            static fn (self $slot): bool => $slot->group() === $group,
        ));
    }

    /**
     * Retrieve all image-capable slots belonging to a given group in display order.
     *
     * @return list<self>
     */
    public static function imageSlotsForGroup(string $group): array
    {
        return array_values(array_filter(
            self::forGroup($group),
            static fn (self $slot): bool => $slot->hasImage(),
        ));
    }

    /**
     * Retrieve all content-capable slots belonging to a given group in display order.
     *
     * @return list<self>
     */
    public static function contentSlotsForGroup(string $group): array
    {
        return array_values(array_filter(
            self::forGroup($group),
            static fn (self $slot): bool => $slot->hasContent(),
        ));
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
