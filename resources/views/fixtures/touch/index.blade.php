@extends('layouts.app')
@section('title', 'Touch Fixtures')
@section('content')
    <x-page-banner
        title="Touch Rugby Fixtures"
        subtitle="Upcoming matches and results for the Nottinghamshire Hurricanes touch squad."
        :banner-slot="\App\Enums\PageImageSlot::TouchFixturesBanner"
    >
        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('touch-rugby.fixtures.index') }}"
                wire:navigate
                class="font-hurricanes-header bg-hurricanes-purple px-4 py-2 text-xl text-white"
            >Touch Rugby</a>
            <a
                href="{{ route('rugby-union.fixtures.index') }}"
                wire:navigate
                class="font-hurricanes-header hover:border-hurricanes-purple border border-white/25 px-4 py-2 text-xl text-neutral-200 transition-colors hover:text-white"
            >Rugby Union</a>
        </div>
    </x-page-banner>

    <section class="mx-auto w-full max-w-7xl flex-1 px-4 py-12 sm:px-6 lg:px-8">
        @if ($fixtures->isEmpty())
            <p class="text-base text-neutral-600 dark:text-neutral-400">
                No touch rugby fixtures are currently scheduled.
            </p>
        @else
            <div class="divide-y divide-neutral-200 border-y border-neutral-200 dark:divide-neutral-800 dark:border-neutral-800">
                @foreach ($fixtures as $fixture)
                    <a
                        href="{{ route('touch-rugby.fixtures.show', $fixture) }}"
                        wire:navigate
                        class="group dark:hover:bg-hurricanes-surface grid grid-cols-1 gap-3 py-5 transition-colors hover:bg-neutral-50 md:grid-cols-12 md:items-center md:gap-6 md:px-4"
                    >
                        <div class="text-sm text-neutral-600 md:col-span-3 dark:text-neutral-400">
                            <time
                                datetime="{{ $fixture->start->toISOString() }}"
                                data-local-datetime
                                class="font-medium text-neutral-900 dark:text-neutral-200"
                            >{{ $fixture->start->format('d/m/Y H:i:s') }}</time>
                            <p class="mt-0.5 text-neutral-500 dark:text-neutral-400">{{ $fixture->location }}</p>
                        </div>

                        <div class="flex items-center justify-between gap-4 md:col-span-6">
                            <h2 class="group-hover:text-hurricanes-purple dark:group-hover:text-hurricanes-purple-light text-2xl text-neutral-950 transition-colors sm:text-3xl dark:text-white">
                                vs. {{ $fixture->opposition }}
                            </h2>
                            @if ($fixture->has_happened && ! is_null($fixture->hurricanes_score) && ! is_null($fixture->opposition_score))
                                <span class="font-hurricanes-header bg-hurricanes-black dark:bg-hurricanes-purple shrink-0 px-3 py-1 text-2xl text-white">
                                    {{ $fixture->hurricanes_score }} - {{ $fixture->opposition_score }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center md:col-span-3 md:justify-end">
                            <span class="font-hurricanes-header text-hurricanes-purple group-hover:text-hurricanes-purple-dark dark:text-hurricanes-purple-light text-lg transition-colors">
                                {{ $fixture->has_happened ? 'Match report' : 'Match details' }} &rarr;
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <x-pagination :pagination="$fixtures" />
        @endif
    </section>
@endsection
