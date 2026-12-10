@extends('layouts.app')
@php
    $isTouch = request()->routeIs('touch-rugby.*');
    $pageTitle = $isTouch ? 'Touch Rugby Training' : 'Rugby Union Training';
@endphp
@section('title', $pageTitle)
@section('content')
    <x-page-banner
        :title="$pageTitle"
        subtitle="Open to players of all abilities, genders, and sexualities aged 18 and over. Your first month is free."
        :banner-slot="$isTouch ? \App\Enums\PageImageSlot::TouchTrainingBanner : \App\Enums\PageImageSlot::UnionTrainingBanner"
    >
        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('touch-rugby.training-sessions') }}"
                wire:navigate
                @class([
                    'font-hurricanes-header px-4 py-2 text-xl transition-colors',
                    'bg-hurricanes-purple text-white' => $isTouch,
                    'border border-white/25 text-neutral-200 hover:border-hurricanes-purple hover:text-white' => ! $isTouch,
                ])
            >Touch Rugby</a>
            <a
                href="{{ route('rugby-union.training-sessions') }}"
                wire:navigate
                @class([
                    'font-hurricanes-header px-4 py-2 text-xl transition-colors',
                    'bg-hurricanes-purple text-white' => ! $isTouch,
                    'border border-white/25 text-neutral-200 hover:border-hurricanes-purple hover:text-white' => $isTouch,
                ])
            >Rugby Union</a>
        </div>
    </x-page-banner>

    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="max-w-3xl text-neutral-700 dark:text-neutral-300">
            <x-markdown :markdown="$pageContents->markdown($isTouch ? \App\Enums\PageContentSlot::TouchTraining : \App\Enums\PageContentSlot::UnionTraining)" />
        </div>
    </section>

    <x-where-do-we-train />
@endsection
