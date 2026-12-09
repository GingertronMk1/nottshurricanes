@props(['pagination'])

@if ($pagination->hasPages())
    <nav class="mt-10 flex flex-wrap items-center gap-1.5" aria-label="Pagination">
        @foreach ($pagination->linkCollection() as $link)
            @if ($link['url'])
                <a
                    href="{{ $link['url'] }}"
                    wire:navigate
                    @if ($link['active']) aria-current="page" @endif
                    @class([
                        'font-hurricanes-header inline-flex min-w-10 items-center justify-center px-3 py-1.5 text-lg tracking-wide transition-colors',
                        'bg-hurricanes-purple text-white' => $link['active'],
                        'border border-neutral-300 bg-white text-neutral-900 hover:border-hurricanes-purple hover:text-hurricanes-purple dark:border-neutral-700 dark:bg-hurricanes-surface dark:text-neutral-100 dark:hover:border-hurricanes-purple-light dark:hover:text-hurricanes-purple-light' => ! $link['active'],
                    ])
                >
                    <span class="whitespace-nowrap">{!! $link['label'] !!}</span>
                </a>
            @else
                <span
                    aria-disabled="true"
                    class="font-hurricanes-header inline-flex min-w-10 cursor-not-allowed items-center justify-center border border-neutral-200 bg-neutral-100 px-3 py-1.5 text-lg tracking-wide text-neutral-400 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-600"
                >
                    <span class="whitespace-nowrap">{!! $link['label'] !!}</span>
                </span>
            @endif
        @endforeach
    </nav>
@endif
