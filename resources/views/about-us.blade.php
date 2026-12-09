@extends('layouts.app')
@section('title', 'About Us')
@section('content')
    <x-page-banner
        title="About Us"
        subtitle="Nottinghamshire's first and only LGBTQ+ inclusive rugby club. Established 2019."
        :banner-slot="\App\Enums\PageImageSlot::AboutUsBanner"
    />

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-start">
            <div class="space-y-5 lg:col-span-7">
                <h2 class="text-4xl text-neutral-950 dark:text-white">Inclusive rugby in Nottinghamshire</h2>
                <p class="text-base leading-7 text-neutral-700 dark:text-neutral-300">
                    Founded in 2019, the Nottinghamshire Hurricanes are Nottinghamshire's first and only LGBTQ+
                    inclusive rugby club. We compete in the IGR North league in touch rugby and train for rugby union.
                </p>
                <p class="text-base leading-7 text-neutral-700 dark:text-neutral-300">
                    We welcome players of all abilities, genders, and sexualities aged 18 and over. Whether you have
                    played rugby for years or have never picked up a ball before, your first month of training is free.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a
                        href="{{ route('committee') }}"
                        wire:navigate
                        class="font-hurricanes-header bg-hurricanes-purple hover:bg-hurricanes-purple-dark px-5 py-2.5 text-xl text-white transition-colors"
                    >Meet Our Committee</a>
                    <a
                        href="{{ route('external-links') }}"
                        wire:navigate
                        class="font-hurricanes-header dark:hover:text-hurricanes-black border-2 border-neutral-950 px-5 py-2.5 text-xl text-neutral-950 transition-colors hover:bg-neutral-950 hover:text-white dark:border-white dark:text-white dark:hover:bg-white"
                    >Club Shop &amp; Socials</a>
                </div>
            </div>

            <div class="divide-y divide-neutral-200 border-y border-neutral-200 lg:col-span-5 dark:divide-neutral-800 dark:border-neutral-800">
                <div class="py-4">
                    <h3 class="text-2xl text-neutral-950 dark:text-white">Touch Rugby</h3>
                    <p class="mt-1 text-sm leading-6 text-neutral-600 dark:text-neutral-400">
                        Competitive IGR North touch rugby alongside welcoming weekly training sessions.
                    </p>
                </div>
                <div class="py-4">
                    <h3 class="text-2xl text-neutral-950 dark:text-white">Rugby Union</h3>
                    <p class="mt-1 text-sm leading-6 text-neutral-600 dark:text-neutral-400">
                        Contact rugby training and fixtures for new and experienced players alike.
                    </p>
                </div>
                <div class="py-4">
                    <h3 class="text-2xl text-neutral-950 dark:text-white">Social Calendar</h3>
                    <p class="mt-1 text-sm leading-6 text-neutral-600 dark:text-neutral-400">
                        Post-tournament socials, board game cafes, and events with Nottingham's LGBTQIA+ community.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <x-where-do-we-train />
@endsection
