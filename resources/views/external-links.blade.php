@extends('layouts.app')
@section('title', 'External Links')
@section('content')
    <x-page-banner
        title="External Links"
        subtitle="Official club shop and social media channels for the Nottinghamshire Hurricanes."
        :banner-slot="\App\Enums\PageImageSlot::ExternalLinksBanner"
    />

    <section class="mx-auto w-full max-w-7xl flex-1 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 max-w-3xl text-neutral-700 dark:text-neutral-300">
            <x-markdown :markdown="$pageContents->markdown(\App\Enums\PageContentSlot::ExternalLinksIntro)" />
        </div>

        @if (empty($links))
            <p class="text-base text-neutral-600 dark:text-neutral-400">No external links are currently listed.</p>
        @else
            <div class="divide-y divide-neutral-200 border-y border-neutral-200 dark:divide-neutral-800 dark:border-neutral-800">
                @foreach ($links as $link)
                    <a
                        href="{{ $link['href'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group dark:hover:bg-hurricanes-surface flex flex-col justify-between gap-2 py-5 transition-colors hover:bg-neutral-50 sm:flex-row sm:items-center sm:px-4"
                    >
                        <div>
                            <h2 class="group-hover:text-hurricanes-purple dark:group-hover:text-hurricanes-purple-light text-2xl text-neutral-950 transition-colors sm:text-3xl dark:text-white">
                                {{ $link['name'] }}
                            </h2>
                            <p class="mt-0.5 text-sm text-neutral-500 dark:text-neutral-400">{{ $link['href'] }}</p>
                        </div>
                        <span class="font-hurricanes-header text-hurricanes-purple dark:text-hurricanes-purple-light shrink-0 text-xl">
                            Visit &rarr;
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
