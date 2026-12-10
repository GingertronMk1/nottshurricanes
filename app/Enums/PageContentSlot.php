<?php

namespace App\Enums;

enum PageContentSlot: string
{
    case HomeHero = 'home.hero';
    case HomeWhoAreWe = 'home.who_are_we';
    case HomeSocialClub = 'home.social_club';
    case HomeCallToAction = 'home.call_to_action';

    case AboutUsIntro = 'about_us.intro';
    case AboutUsTouchRugby = 'about_us.touch_rugby';
    case AboutUsRugbyUnion = 'about_us.rugby_union';
    case AboutUsSocialCalendar = 'about_us.social_calendar';

    case TouchTraining = 'touch_rugby.training';
    case UnionTraining = 'rugby_union.training';
    case WhereDoWeTrain = 'shared.where_do_we_train';

    case ExternalLinksIntro = 'external_links.intro';
    case CommitteeIntro = 'committee.intro';
    case FooterAbout = 'shared.footer_about';

    public function label(): string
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
        };
    }

    public function group(): string
    {
        return match ($this) {
            self::HomeHero,
            self::HomeWhoAreWe,
            self::HomeSocialClub,
            self::HomeCallToAction => 'Home Page',
            self::AboutUsIntro,
            self::AboutUsTouchRugby,
            self::AboutUsRugbyUnion,
            self::AboutUsSocialCalendar => 'About Us',
            self::TouchTraining,
            self::UnionTraining,
            self::WhereDoWeTrain => 'Training',
            self::CommitteeIntro => 'Our Committee',
            self::ExternalLinksIntro => 'External Links',
            self::FooterAbout => 'Footer',
        };
    }

    public function description(): string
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
        };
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
