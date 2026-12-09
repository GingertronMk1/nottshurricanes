@extends('layouts.app')
@section('title', 'Blog')
@section('content')
    <x-page-banner
        title="Club News"
        subtitle="Match reports, club announcements, and updates from the Nottinghamshire Hurricanes."
        :banner-slot="\App\Enums\PageImageSlot::BlogBanner"
    />

    <section class="mx-auto w-full max-w-7xl flex-1 px-4 py-12 sm:px-6 lg:px-8">
        @if ($posts->isEmpty())
            <p class="text-base text-neutral-600 dark:text-neutral-400">No posts have been published yet.</p>
        @else
            <div class="divide-y divide-neutral-200 dark:divide-neutral-800">
                @foreach ($posts as $post)
                    <article class="grid grid-cols-1 gap-4 py-8 first:pt-0 lg:grid-cols-12 lg:gap-8">
                        <div class="lg:col-span-3">
                            <time
                                datetime="{{ $post->created_at->toISOString() }}"
                                data-local-date
                                class="text-sm font-medium text-neutral-500 dark:text-neutral-400"
                            >{{ $post->created_at->format('d/m/Y') }}</time>
                        </div>
                        <div class="space-y-3 lg:col-span-9">
                            <h2 class="text-3xl leading-tight text-neutral-950 dark:text-white">
                                <a
                                    href="{{ route('blog.show', $post->slug) }}"
                                    wire:navigate
                                    class="hover:text-hurricanes-purple dark:hover:text-hurricanes-purple-light transition-colors"
                                >{{ $post->title }}</a>
                            </h2>
                            <div class="line-clamp-3 text-neutral-700 dark:text-neutral-300">
                                <x-markdown :markdown="$post->content" />
                            </div>
                            <div class="pt-1">
                                <a
                                    href="{{ route('blog.show', $post->slug) }}"
                                    wire:navigate
                                    class="font-hurricanes-header border-hurricanes-purple hover:text-hurricanes-purple dark:hover:text-hurricanes-purple-light inline-block border-b-2 pb-0.5 text-xl text-neutral-950 transition-colors dark:text-white"
                                >Read post &rarr;</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :pagination="$posts" />
        @endif
    </section>
@endsection
