@extends('layouts.app')
@section('title', 'vs '.$fixture->opposition)
@section('content')
    <section class="border-hurricanes-purple bg-hurricanes-black border-b-4 text-white">
        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <a
                href="{{ route('touch-rugby.fixtures.index') }}"
                wire:navigate
                class="text-hurricanes-purple-light text-sm font-medium transition-colors hover:text-white"
            >&larr; All Touch Fixtures</a>

            <div class="mt-5">
                <p class="text-hurricanes-purple-light text-sm font-semibold">Touch Rugby</p>
                <h1 class="mt-1 text-4xl leading-none text-white sm:text-5xl lg:text-6xl">
                    vs {{ $fixture->opposition }}
                </h1>
            </div>

            <div class="mt-6 flex flex-wrap gap-x-8 gap-y-2 border-t border-white/10 pt-5 text-sm text-neutral-300">
                <p>
                    Tapping off at
                    <time
                        datetime="{{ $fixture->start->toISOString() }}"
                        data-local-datetime
                        class="font-semibold text-white"
                    >{{ $fixture->start->format('d/m/Y H:i:s') }}</time>
                </p>
                @if ($fixture->location)
                    <p>Venue: <span class="font-semibold text-white">{{ $fixture->location }}</span></p>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-5xl flex-1 px-4 py-12 sm:px-6 lg:px-8">
        @if ($fixture->has_happened)
            <div class="dark:bg-hurricanes-surface mb-10 border border-neutral-200 bg-neutral-50 p-6 sm:p-8 dark:border-neutral-800">
                <h2 class="text-center text-2xl text-neutral-600 dark:text-neutral-400">Final Score</h2>
                <div class="mt-4 grid grid-cols-1 items-center gap-4 text-center sm:grid-cols-3">
                    <div>
                        <p class="font-hurricanes-header text-2xl text-neutral-950 dark:text-white">Hurricanes</p>
                        <p class="font-hurricanes-header text-hurricanes-purple dark:text-hurricanes-purple-light mt-1 text-5xl">
                            {{ $fixture->hurricanes_score }}
                        </p>
                    </div>
                    <div class="font-hurricanes-header text-3xl text-neutral-400">&ndash;</div>
                    <div>
                        <p class="font-hurricanes-header text-2xl text-neutral-950 dark:text-white">
                            {{ $fixture->opposition }}
                        </p>
                        <p class="font-hurricanes-header mt-1 text-5xl text-neutral-950 dark:text-white">
                            {{ $fixture->opposition_score }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($fixture->report)
                <div class="mx-auto max-w-3xl text-neutral-800 dark:text-neutral-200">
                    <h2 class="mb-4 text-3xl text-neutral-950 dark:text-white">Match Report</h2>
                    <x-markdown :markdown="$fixture->report" />
                </div>
            @endif
        @else
            <div class="border-hurricanes-purple border-l-4 pl-5">
                <h2 class="text-3xl text-neutral-950 dark:text-white">Upcoming Match</h2>
                <p class="mt-2 text-base leading-7 text-neutral-700 dark:text-neutral-300">
                    The final score and match report will be published here after the game.
                </p>
            </div>
        @endif
    </section>
@endsection
