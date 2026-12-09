@props(['title', 'subtitle' => null])

<section class="bg-hurricanes-black border-b border-white/10 text-white">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="border-hurricanes-purple border-l-4 pl-5">
            <h1 class="text-4xl leading-none text-white sm:text-5xl lg:text-6xl">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-3 max-w-2xl text-base leading-6 text-neutral-300">{{ $subtitle }}</p>
            @endif
        </div>
        @if ($slot->isNotEmpty())
            <div class="mt-6">{{ $slot }}</div>
        @endif
    </div>
</section>
