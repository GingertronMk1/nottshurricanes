@php
    $externalLinks = config('external_links.links', []);
@endphp

<footer class="border-hurricanes-purple bg-hurricanes-black border-t-4 text-neutral-300">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
            <div class="flex flex-col gap-4 md:col-span-5">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                    <img
                        src="{{ $pageImages->url(\App\Enums\PageImageSlot::ClubLogo) }}"
                        alt="{{ $pageImages->alt(\App\Enums\PageImageSlot::ClubLogo) }}"
                        class="h-12 w-12 shrink-0 object-cover ring-1 ring-white/20"
                    />
                    <span class="font-hurricanes-header text-3xl leading-none text-white">
                        Nottinghamshire Hurricanes
                    </span>
                </a>
                <p class="max-w-md text-sm leading-6 text-neutral-400">
                    Nottingham's first and only LGBTQ+ inclusive rugby club. Welcoming players of all abilities,
                    genders, and sexualities for touch rugby and rugby union.
                </p>
                <div class="text-sm text-neutral-400">
                    <p class="font-semibold text-white">Home Ground</p>
                    <p>Nottingham Casuals RFC, Canal Side, Beeston, Nottingham, NG9 1NG</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 md:col-span-7">
                <div>
                    <h3 class="text-xl text-white">Rugby</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li>
                            <a
                                href="{{ route('touch-rugby.fixtures.index') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                Touch Fixtures
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('touch-rugby.training-sessions') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                Touch Training
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('rugby-union.fixtures.index') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                Union Fixtures
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('rugby-union.training-sessions') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                Union Training
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl text-white">Club</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li>
                            <a
                                href="{{ route('blog.index') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                Blog
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('about-us') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                About Us
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('committee') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                Our Committee
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('external-links') }}"
                                wire:navigate
                                class="hover:text-hurricanes-purple-light transition-colors"
                            >
                                External Links
                            </a>
                        </li>
                    </ul>
                </div>

                @if (! empty($externalLinks))
                    <div>
                        <h3 class="text-xl text-white">Follow &amp; Shop</h3>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($externalLinks as $link)
                                <li>
                                    <a
                                        href="{{ $link['href'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="hover:text-hurricanes-purple-light transition-colors"
                                    >{{ $link['name'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-10 flex flex-col items-start justify-between gap-2 border-t border-white/10 pt-6 text-xs text-neutral-500 sm:flex-row sm:items-center">
            <p>&copy; {{ now()->year }} Nottinghamshire Hurricanes RFC</p>
            <p>Established 2019 &middot; Nottingham, UK</p>
        </div>
    </div>
</footer>
