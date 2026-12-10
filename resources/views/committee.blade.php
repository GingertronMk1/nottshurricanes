@extends('layouts.app')
@section('title', 'Our Committee')
@section('content')
    <x-page-banner
        title="Our Committee"
        subtitle="The volunteers who run the Nottinghamshire Hurricanes on and off the pitch."
        :banner-slot="\App\Enums\PageImageSlot::CommitteeBanner"
    />

    <section class="mx-auto w-full max-w-7xl flex-1 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 max-w-3xl text-neutral-700 dark:text-neutral-300">
            <x-markdown :markdown="$pageContents->markdown(\App\Enums\PageContentSlot::CommitteeIntro)" />
        </div>

        @if ($committee_members->isEmpty())
            <p class="text-base text-neutral-600 dark:text-neutral-400">Committee details will be updated soon.</p>
        @else
            <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($committee_members as $member)
                    <article class="flex flex-col">
                        <div class="bg-hurricanes-black relative overflow-hidden">
                            <img
                                src="{{ $member->profile_picture_url ?? Vite::asset('resources/images/club_logo.jpg') }}"
                                alt="{{ $member->name }}"
                                class="aspect-square w-full object-cover"
                            />
                            <div class="bg-hurricanes-purple h-1.5 w-full"></div>
                        </div>
                        <div class="mt-4 space-y-1.5">
                            <p class="text-hurricanes-purple dark:text-hurricanes-purple-light text-xs font-semibold tracking-wider uppercase">
                                {{ $member->role }}
                            </p>
                            <h2 class="text-2xl leading-tight text-neutral-950 dark:text-white">
                                {{ $member->name }}
                                @if ($member->pronouns)
                                    <span class="font-hurricanes-body text-sm font-normal text-neutral-500 dark:text-neutral-400">
                                        ({{ $member->pronouns }})
                                    </span>
                                @endif
                            </h2>
                            @if ($member->description)
                                <p class="pt-1 text-sm leading-6 text-neutral-700 dark:text-neutral-300">
                                    {{ $member->description }}
                                </p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
