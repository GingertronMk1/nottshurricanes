@extends('layouts.app')
@section('title', 'Welcome')
@section('content')
    {{-- Full-bleed photographic club hero --}}
    <section class="bg-hurricanes-black relative overflow-hidden text-white">
        <img
            src="{{ $pageImages->url(\App\Enums\PageImageSlot::HomeHero) }}"
            alt="{{ $pageImages->alt(\App\Enums\PageImageSlot::HomeHero) }}"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-40"
        />
        <div class="absolute inset-0 bg-black/55" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 md:py-28 lg:px-8 lg:py-36">
            <div class="border-hurricanes-purple max-w-2xl border-l-4 pl-6">
                <h1 class="text-5xl leading-none text-white sm:text-6xl lg:text-7xl">Nottinghamshire Hurricanes</h1>
                <p class="mt-5 text-lg leading-7 text-neutral-200 sm:text-xl">
                    Nottingham's first and only LGBTQ+ inclusive rugby club. Touch rugby and rugby union for players of
                    all abilities, genders, and sexualities.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        href="{{ route('touch-rugby.training-sessions') }}"
                        wire:navigate
                        class="font-hurricanes-header bg-hurricanes-purple hover:bg-hurricanes-purple-dark px-6 py-3 text-2xl tracking-wide text-white transition-colors"
                    >
                        Come to Training
                    </a>
                    <a
                        href="{{ route('touch-rugby.fixtures.index') }}"
                        wire:navigate
                        class="font-hurricanes-header hover:text-hurricanes-black border-2 border-white px-6 py-3 text-2xl tracking-wide text-white transition-colors hover:bg-white"
                    >
                        View Fixtures
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Matchday strip (Super League / PREM / URC style fixture bar) --}}
    <section class="bg-hurricanes-surface border-b border-white/10 text-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <h2 class="text-3xl text-white">Matchday</h2>
                <div class="flex flex-wrap gap-5 text-sm font-medium">
                    <a
                        href="{{ route('touch-rugby.fixtures.index') }}"
                        wire:navigate
                        class="text-hurricanes-purple-light transition-colors hover:text-white"
                    >All Touch Fixtures &rarr;</a>
                    <a
                        href="{{ route('rugby-union.fixtures.index') }}"
                        wire:navigate
                        class="text-hurricanes-purple-light transition-colors hover:text-white"
                    >All Union Fixtures &rarr;</a>
                </div>
            </div>

            @if ($recentFixtures->isNotEmpty())
                <div class="mt-6 grid grid-cols-1 divide-y divide-white/10 border-y border-white/10 md:grid-cols-3 md:divide-x md:divide-y-0">
                    @foreach ($recentFixtures as $fixture)
                        @php
                            $fixtureRoute = $fixture->type === 'union'
                                ? route('rugby-union.fixtures.show', $fixture)
                                : route('touch-rugby.fixtures.show', $fixture);
                            $codeLabel = $fixture->type === 'union' ? 'Rugby Union' : 'Touch Rugby';
                        @endphp
                        <a
                            href="{{ $fixtureRoute }}"
                            wire:navigate
                            class="group flex flex-col justify-between gap-4 py-5 transition-colors hover:bg-white/5 md:px-6 md:first:pl-0 md:last:pr-0"
                        >
                            <div class="flex items-center justify-between gap-2 text-xs text-neutral-400">
                                <span class="text-hurricanes-purple-light font-semibold">{{ $codeLabel }}</span>
                                <time datetime="{{ $fixture->start->toISOString() }}" data-local-datetime>
                                    {{ $fixture->start->format('d/m/Y H:i') }}
                                </time>
                            </div>
                            <div class="flex items-baseline justify-between gap-4">
                                <span class="font-hurricanes-header group-hover:text-hurricanes-purple-light text-2xl text-white transition-colors">
                                    vs. {{ $fixture->opposition }}
                                </span>
                                @if ($fixture->has_happened && ! is_null($fixture->hurricanes_score) && ! is_null($fixture->opposition_score))
                                    <span class="font-hurricanes-header bg-hurricanes-purple shrink-0 px-2.5 py-0.5 text-xl text-white">
                                        {{ $fixture->hurricanes_score }} - {{ $fixture->opposition_score }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-neutral-400">{{ $fixture->location }}</p>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-5 flex flex-col justify-between gap-4 border-t border-white/10 pt-5 sm:flex-row sm:items-center">
                    <p class="text-sm text-neutral-300">
                        Check our Touch Rugby and Rugby Union schedules for upcoming matches and tournament dates.
                    </p>
                    <div class="flex gap-3">
                        <a
                            href="{{ route('touch-rugby.fixtures.index') }}"
                            wire:navigate
                            class="hover:border-hurricanes-purple hover:bg-hurricanes-purple border border-white/25 px-4 py-2 text-sm font-medium text-white transition-colors"
                        >Touch Schedule</a>
                        <a
                            href="{{ route('rugby-union.fixtures.index') }}"
                            wire:navigate
                            class="hover:border-hurricanes-purple hover:bg-hurricanes-purple border border-white/25 px-4 py-2 text-sm font-medium text-white transition-colors"
                        >Union Schedule</a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Who are we? --}}
    <section class="dark:bg-hurricanes-black bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:items-center lg:px-8 lg:py-20">
            <div class="space-y-4 lg:col-span-6">
                <h2 class="text-4xl text-neutral-950 sm:text-5xl dark:text-white">Who are we?</h2>
                <p class="text-base leading-7 text-neutral-700 dark:text-neutral-300">
                    We are the Nottinghamshire Hurricanes, Nottingham's first and only LGBTQ+ inclusive rugby club. We
                    compete in the IGR North league in touch rugby, as well as training for rugby union.
                </p>
                <p class="text-base leading-7 text-neutral-700 dark:text-neutral-300">
                    We welcome players of all abilities, genders, and sexualities for both touch and contact rugby. So
                    long as you're over 18, the risk assessments are a bugger otherwise.
                </p>
                <div class="pt-2">
                    <a
                        href="{{ route('about-us') }}"
                        wire:navigate
                        class="font-hurricanes-header border-hurricanes-purple hover:text-hurricanes-purple dark:hover:text-hurricanes-purple-light inline-block border-b-2 pb-1 text-2xl text-neutral-950 transition-colors dark:text-white"
                    >
                        More about the club &rarr;
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <img
                    src="{{ $pageImages->url(\App\Enums\PageImageSlot::HomeWhoAreWe) }}"
                    alt="{{ $pageImages->alt(\App\Enums\PageImageSlot::HomeWhoAreWe) }}"
                    class="aspect-4/3 w-full object-cover"
                />
            </div>
        </div>
    </section>

    {{-- We're a social club! (Full-bleed dark editorial band) --}}
    <section class="bg-hurricanes-black text-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:items-center lg:px-8 lg:py-20">
            <div class="order-2 lg:order-1 lg:col-span-6">
                <img
                    src="{{ $pageImages->url(\App\Enums\PageImageSlot::HomeSocialClub) }}"
                    alt="{{ $pageImages->alt(\App\Enums\PageImageSlot::HomeSocialClub) }}"
                    class="aspect-4/3 w-full object-cover"
                />
            </div>
            <div class="border-hurricanes-purple order-1 space-y-4 border-l-4 pl-6 lg:order-2 lg:col-span-6">
                <h2 class="text-4xl text-white sm:text-5xl">We're a social club!</h2>
                <p class="text-base leading-7 text-neutral-300">
                    Rugby is only one small part of what we do at the Hurricanes. Whether it is post-tournament socials,
                    board game cafe trips, or joint socials with other LGBTQIA+ groups in Nottingham, there's always
                    something to do that doesn't involve funny-shaped balls!
                </p>
                <div class="pt-2">
                    <a
                        href="{{ route('committee') }}"
                        wire:navigate
                        class="font-hurricanes-header border-hurricanes-purple hover:text-hurricanes-purple-light inline-block border-b-2 pb-1 text-2xl text-white transition-colors"
                    >
                        Meet our committee &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Latest News (when posts exist) --}}
    @if ($latestPosts->isNotEmpty())
        <section class="dark:bg-hurricanes-surface border-b border-neutral-200 bg-neutral-50 dark:border-neutral-800">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between gap-4 border-b border-neutral-300 pb-4 dark:border-neutral-700">
                    <h2 class="text-4xl text-neutral-950 dark:text-white">Club News</h2>
                    <a
                        href="{{ route('blog.index') }}"
                        wire:navigate
                        class="text-hurricanes-purple hover:text-hurricanes-purple-dark dark:text-hurricanes-purple-light text-sm font-semibold transition-colors"
                    >All posts &rarr;</a>
                </div>

                @php
                    $leadPost = $latestPosts->first();
                    $secondaryPosts = $latestPosts->slice(1);
                @endphp

                <div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-12">
                    <article class="space-y-4 lg:col-span-7">
                        <time
                            datetime="{{ $leadPost->created_at->toISOString() }}"
                            data-local-date
                            class="text-sm text-neutral-500 dark:text-neutral-400"
                        >{{ $leadPost->created_at->format('d/m/Y') }}</time>
                        <h3 class="text-3xl leading-tight text-neutral-950 sm:text-4xl dark:text-white">
                            <a
                                href="{{ route('blog.show', $leadPost->slug) }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple dark:hover:text-hurricanes-purple-light transition-colors"
                            >{{ $leadPost->title }}</a>
                        </h3>
                        <p class="line-clamp-3 text-base leading-7 text-neutral-700 dark:text-neutral-300">
                            {{ \Illuminate\Support\Str::of(strip_tags(\Illuminate\Support\Str::markdown($leadPost->content ?? '')))->squish()->limit(240) }}
                        </p>
                        <a
                            href="{{ route('blog.show', $leadPost->slug) }}"
                            wire:navigate
                            class="font-hurricanes-header bg-hurricanes-purple hover:bg-hurricanes-purple-dark inline-block px-5 py-2 text-xl text-white transition-colors"
                        >Read post</a>
                    </article>

                    @if ($secondaryPosts->isNotEmpty())
                        <div class="divide-y divide-neutral-200 border-t border-neutral-200 lg:col-span-5 lg:border-t-0 lg:border-l lg:pl-8 dark:divide-neutral-800 dark:border-neutral-800">
                            @foreach ($secondaryPosts as $post)
                                <article class="py-5 first:pt-0 last:pb-0">
                                    <time
                                        datetime="{{ $post->created_at->toISOString() }}"
                                        data-local-date
                                        class="text-xs text-neutral-500 dark:text-neutral-400"
                                    >{{ $post->created_at->format('d/m/Y') }}</time>
                                    <h3 class="mt-1 text-2xl text-neutral-950 dark:text-white">
                                        <a
                                            href="{{ route('blog.show', $post->slug) }}"
                                            wire:navigate
                                            class="hover:text-hurricanes-purple dark:hover:text-hurricanes-purple-light transition-colors"
                                        >{{ $post->title }}</a>
                                    </h3>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- So what are you waiting for? --}}
    <section class="dark:bg-hurricanes-black bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:items-center lg:px-8 lg:py-20">
            <div class="space-y-4 lg:col-span-6">
                <h2 class="text-4xl text-neutral-950 sm:text-5xl dark:text-white">So what are you waiting for?</h2>
                <p class="text-base leading-7 text-neutral-700 dark:text-neutral-300">
                    The first month is on the house, there's no experience required, and we have a range of players from
                    all walks of life. So come on down to one of our training sessions, or get in touch with us via our
                    social media channels to find out more!
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a
                        href="{{ route('rugby-union.training-sessions') }}"
                        wire:navigate
                        class="font-hurricanes-header bg-hurricanes-purple hover:bg-hurricanes-purple-dark px-6 py-3 text-2xl text-white transition-colors"
                    >
                        Training Details
                    </a>
                    <a
                        href="{{ route('external-links') }}"
                        wire:navigate
                        class="font-hurricanes-header dark:hover:text-hurricanes-black border-2 border-neutral-950 px-6 py-3 text-2xl text-neutral-950 transition-colors hover:bg-neutral-950 hover:text-white dark:border-white dark:text-white dark:hover:bg-white"
                    >
                        Find Us Online
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <img
                    src="{{ $pageImages->url(\App\Enums\PageImageSlot::HomeCallToAction) }}"
                    alt="{{ $pageImages->alt(\App\Enums\PageImageSlot::HomeCallToAction) }}"
                    class="aspect-4/3 w-full object-cover"
                />
            </div>
        </div>
    </section>
@endsection
