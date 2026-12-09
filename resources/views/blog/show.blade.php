@extends('layouts.app')
@section('title', $post->title)
@section('content')
    <section class="bg-hurricanes-black border-b border-white/10 text-white">
        <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <a
                href="{{ route('blog.index') }}"
                wire:navigate
                class="text-hurricanes-purple-light text-sm font-medium transition-colors hover:text-white"
            >&larr; Back to Club News</a>
            <h1 class="mt-4 text-4xl leading-tight text-white sm:text-5xl">{{ $post->title }}</h1>
            <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 border-t border-white/10 pt-4 text-sm text-neutral-400">
                <span>
                    First posted
                    <time
                        datetime="{{ $post->created_at->toISOString() }}"
                        data-local-date
                        class="text-neutral-200"
                    >{{ $post->created_at->format('d/m/Y') }}</time>
                </span>
                <span>
                    Last updated
                    <time
                        datetime="{{ $post->updated_at->toISOString() }}"
                        data-local-date
                        class="text-neutral-200"
                    >{{ $post->updated_at->format('d/m/Y') }}</time>
                </span>
            </div>
        </div>
    </section>

    <article class="mx-auto w-full max-w-4xl flex-1 px-4 py-12 text-neutral-800 sm:px-6 lg:px-8 dark:text-neutral-200">
        <x-markdown :markdown="$post->content" />
    </article>
@endsection
