@php
    $navigation = [
        [
            'title' => 'Blog',
            'url' => route('blog.index'),
            'active' => request()->routeIs('blog.*'),
        ],
        [
            'title' => 'Touch Rugby',
            'active' => request()->routeIs('touch-rugby.*'),
            'links' => [
                ['title' => 'Fixtures', 'url' => route('touch-rugby.fixtures.index'), 'active' => request()->routeIs('touch-rugby.fixtures.*')],
                ['title' => 'Training Sessions', 'url' => route('touch-rugby.training-sessions'), 'active' => request()->routeIs('touch-rugby.training-sessions')],
            ],
        ],
        [
            'title' => 'Rugby Union',
            'active' => request()->routeIs('rugby-union.*'),
            'links' => [
                ['title' => 'Fixtures', 'url' => route('rugby-union.fixtures.index'), 'active' => request()->routeIs('rugby-union.fixtures.*')],
                ['title' => 'Training Sessions', 'url' => route('rugby-union.training-sessions'), 'active' => request()->routeIs('rugby-union.training-sessions')],
            ],
        ],
        [
            'title' => 'Club',
            'active' => request()->routeIs('about-us', 'committee', 'external-links'),
            'links' => [
                ['title' => 'About Us', 'url' => route('about-us'), 'active' => request()->routeIs('about-us')],
                ['title' => 'Our Committee', 'url' => route('committee'), 'active' => request()->routeIs('committee')],
                ['title' => 'External Links', 'url' => route('external-links'), 'active' => request()->routeIs('external-links')],
            ],
        ],
    ];
    $utilityLinks = config('external_links.links', []);
@endphp

<header class="bg-hurricanes-black sticky top-0 z-40 w-full text-white" x-data="{ mobileOpen: false }">
    @if (! empty($utilityLinks))
        <div class="hidden border-b border-white/10 bg-black text-xs text-neutral-300 md:block">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-1.5 sm:px-6 lg:px-8">
                <span class="text-neutral-400">Nottinghamshire's LGBTQ+ Inclusive Rugby Club</span>
                <div class="flex items-center gap-5">
                    @foreach ($utilityLinks as $utilityLink)
                        <a
                            href="{{ $utilityLink['href'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="hover:text-hurricanes-purple-light transition-colors"
                        >{{ $utilityLink['name'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="border-hurricanes-purple border-b-4">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" wire:navigate class="group flex items-center gap-3">
                <img
                    src="{{ $pageImages->url(\App\Enums\PageImageSlot::ClubLogo) }}"
                    alt="{{ $pageImages->alt(\App\Enums\PageImageSlot::ClubLogo) }}"
                    class="h-11 w-11 shrink-0 object-cover ring-1 ring-white/20 sm:h-12 sm:w-12"
                />
                <span class="font-hurricanes-header group-hover:text-hurricanes-purple-light text-2xl leading-none tracking-wide text-white transition-colors sm:text-3xl">
                    Nottinghamshire Hurricanes
                </span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Main navigation">
                @foreach ($navigation as $section)
                    @if (isset($section['url']))
                        <a
                            href="{{ $section['url'] }}"
                            wire:navigate
                            @class([
                                'font-hurricanes-header px-4 py-2 text-xl tracking-wide transition-colors',
                                'bg-hurricanes-purple text-white' => $section['active'],
                                'text-white hover:bg-white/10 hover:text-hurricanes-purple-light' => ! $section['active'],
                            ])
                        >{{ $section['title'] }}</a>
                    @else
                        <div
                            class="relative"
                            x-data="{ open: false }"
                            @mouseenter="open = true"
                            @mouseleave="open = false"
                            @focusin="open = true"
                            @focusout="if (! $el.contains($event.relatedTarget)) open = false;"
                        >
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                @class([
                                    'font-hurricanes-header flex cursor-pointer items-center gap-1 px-4 py-2 text-xl tracking-wide transition-colors',
                                    'bg-hurricanes-purple text-white' => $section['active'],
                                    'text-white hover:bg-white/10 hover:text-hurricanes-purple-light' => ! $section['active'],
                                ])
                            >
                                <span>{{ $section['title'] }}</span>
                                <span
                                    class="material-icons text-base!"
                                    aria-hidden="true"
                                    x-text="open ? 'expand_less' : 'expand_more'"
                                >expand_more</span>
                            </button>
                            <div
                                x-cloak
                                x-show="open"
                                class="border-hurricanes-purple bg-hurricanes-surface absolute right-0 z-50 min-w-52 border-t-2 shadow-xl ring-1 ring-white/10"
                            >
                                <div class="flex flex-col divide-y divide-white/10">
                                    @foreach ($section['links'] as $link)
                                        <a
                                            href="{{ $link['url'] }}"
                                            wire:navigate
                                            @class([
                                                'px-4 py-3 text-sm font-medium transition-colors',
                                                'bg-hurricanes-purple text-white' => $link['active'],
                                                'text-neutral-200 hover:bg-white/10 hover:text-white' => ! $link['active'],
                                            ])
                                        >{{ $link['title'] }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>

            <button
                type="button"
                class="flex h-10 w-10 cursor-pointer items-center justify-center text-white transition-colors hover:bg-white/10 md:hidden"
                @click="mobileOpen = ! mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-label="Toggle navigation"
            >
                <span class="material-icons" aria-hidden="true" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <nav
        x-cloak
        x-show="mobileOpen"
        class="border-hurricanes-purple bg-hurricanes-surface border-b-4 md:hidden"
        aria-label="Mobile navigation"
    >
        <div class="flex flex-col divide-y divide-white/10 px-4 py-2">
            @foreach ($navigation as $section)
                @if (isset($section['url']))
                    <a
                        href="{{ $section['url'] }}"
                        wire:navigate
                        @click="mobileOpen = false"
                        @class([
                            'font-hurricanes-header py-3 text-2xl tracking-wide',
                            'text-hurricanes-purple-light' => $section['active'],
                            'text-white' => ! $section['active'],
                        ])
                    >{{ $section['title'] }}</a>
                @else
                    <div x-data="{ expanded: {{ $section['active'] ? 'true' : 'false' }} }" class="py-1">
                        <button
                            type="button"
                            @click="expanded = ! expanded"
                            :aria-expanded="expanded.toString()"
                            class="font-hurricanes-header flex w-full cursor-pointer items-center justify-between py-2 text-2xl tracking-wide text-white"
                        >
                            <span>{{ $section['title'] }}</span>
                            <span
                                class="material-icons text-xl!"
                                aria-hidden="true"
                                x-text="expanded ? 'expand_less' : 'expand_more'"
                            >expand_more</span>
                        </button>
                        <div
                            x-cloak
                            x-show="expanded"
                            class="border-hurricanes-purple mb-2 flex flex-col border-l-2 pl-4"
                        >
                            @foreach ($section['links'] as $link)
                                <a
                                    href="{{ $link['url'] }}"
                                    wire:navigate
                                    @click="mobileOpen = false"
                                    @class([
                                        'py-2 text-base font-medium',
                                        'text-hurricanes-purple-light' => $link['active'],
                                        'text-neutral-200 hover:text-white' => ! $link['active'],
                                    ])
                                >{{ $link['title'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            @if (! empty($utilityLinks))
                <div class="flex flex-wrap gap-x-5 gap-y-2 py-3 text-sm text-neutral-300">
                    @foreach ($utilityLinks as $utilityLink)
                        <a
                            href="{{ $utilityLink['href'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="hover:text-hurricanes-purple-light"
                        >{{ $utilityLink['name'] }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </nav>
</header>
