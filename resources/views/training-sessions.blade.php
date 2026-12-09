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
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="border-hurricanes-purple border-t-2 pt-4">
                <h2 class="text-2xl text-neutral-950 dark:text-white">No experience needed</h2>
                <p class="mt-2 text-sm leading-6 text-neutral-700 dark:text-neutral-300">
                    Complete beginners and seasoned players train together. Bring boots or trainers, comfortable sports
                    kit, and a bottle of water.
                </p>
            </div>
            <div class="border-hurricanes-purple border-t-2 pt-4">
                <h2 class="text-2xl text-neutral-950 dark:text-white">First month free</h2>
                <p class="mt-2 text-sm leading-6 text-neutral-700 dark:text-neutral-300">
                    Try training for a month with no commitment before deciding whether to join as a full member.
                </p>
            </div>
            <div class="border-hurricanes-purple border-t-2 pt-4">
                <h2 class="text-2xl text-neutral-950 dark:text-white">18 and over</h2>
                <p class="mt-2 text-sm leading-6 text-neutral-700 dark:text-neutral-300">
                    Sessions are open to adults aged 18+. Get in touch via our social channels if you have any questions
                    before coming down.
                </p>
            </div>
        </div>
    </section>

    <x-where-do-we-train />
@endsection
