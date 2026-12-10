<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 2rem">
        @foreach ($this->getSections() as $section)
            <div style="display: flex; flex-direction: column; gap: 1rem">
                <h2 class="text-lg font-semibold text-gray-950 dark:text-white" style="margin: 0">
                    {{ $section['heading'] }}
                </h2>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr)); gap: 1rem">
                    @if ($section['image'] !== null)
                        @php($image = $section['image'])
                        <x-filament::section>
                            <div style="display: flex; flex-direction: column; gap: 0.75rem; height: 100%">
                                <div
                                    style="
                                        display: flex;
                                        align-items: flex-start;
                                        justify-content: space-between;
                                        gap: 0.5rem;
                                    "
                                >
                                    <h3 class="text-sm font-semibold text-gray-950 dark:text-white" style="margin: 0">
                                        {{ $image['label'] }}
                                    </h3>
                                    <x-filament::badge :color="$image['is_custom'] ? 'success' : 'gray'">
                                        {{ $image['is_custom'] ? 'Custom' : 'None' }}
                                    </x-filament::badge>
                                </div>

                                <div
                                    style="
                                        aspect-ratio: 16 / 9;
                                        overflow: hidden;
                                        border-radius: 0.5rem;
                                        background-color: #0c0c0e;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                    "
                                >
                                    @if ($image['preview_url'])
                                        <img
                                            src="{{ $image['preview_url'] }}"
                                            alt="{{ $image['alt'] }}"
                                            loading="lazy"
                                            style="width: 100%; height: 100%; object-fit: cover; display: block"
                                        />
                                    @else
                                        <span class="text-xs text-gray-400" style="padding: 0 1rem; text-align: center">
                                            Solid dark banner (no image set)
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-500 dark:text-gray-400" style="margin: 0; flex-grow: 1">
                                    {{ $image['description'] }}
                                </p>

                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; padding-top: 0.25rem">
                                    <x-filament::button
                                        type="button"
                                        size="sm"
                                        icon="heroicon-o-photo"
                                        wire:click="mountAction('changeImage', { slot: '{{ $image['slot'] }}' })"
                                    >
                                        {{ $image['preview_url'] ? 'Change Image' : 'Set Image' }}
                                    </x-filament::button>

                                    @if ($image['is_custom'])
                                        <x-filament::button
                                            type="button"
                                            size="sm"
                                            color="danger"
                                            outlined
                                            icon="heroicon-o-arrow-uturn-left"
                                            wire:click="mountAction('resetImage', { slot: '{{ $image['slot'] }}' })"
                                        >
                                            Remove
                                        </x-filament::button>
                                    @endif
                                </div>
                            </div>
                        </x-filament::section>
                    @endif

                    @if ($section['content'] !== null)
                        @php($content = $section['content'])
                        <x-filament::section>
                            <div style="display: flex; flex-direction: column; gap: 0.75rem; height: 100%">
                                <div
                                    style="
                                        display: flex;
                                        align-items: flex-start;
                                        justify-content: space-between;
                                        gap: 0.5rem;
                                    "
                                >
                                    <h3 class="text-sm font-semibold text-gray-950 dark:text-white" style="margin: 0">
                                        {{ $content['label'] }}
                                    </h3>
                                    <x-filament::badge :color="$content['is_custom'] ? 'success' : 'gray'">
                                        {{ $content['is_custom'] ? 'Custom' : 'Default' }}
                                    </x-filament::badge>
                                </div>

                                <p class="text-xs text-gray-500 dark:text-gray-400" style="margin: 0">
                                    {{ $content['description'] }}
                                </p>

                                <hr
                                    class="border-gray-200 dark:border-white/10"
                                    style="margin: 0; border-width: 0; border-top-width: 1px; border-style: solid"
                                />

                                <div
                                    class="rounded-lg bg-gray-50 p-3 text-xs leading-relaxed text-gray-700 dark:bg-white/5 dark:text-gray-300"
                                    style="flex-grow: 1"
                                >
                                    {{ $content['preview'] }}
                                </div>

                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; padding-top: 0.25rem">
                                    <x-filament::button
                                        type="button"
                                        size="sm"
                                        icon="heroicon-o-pencil-square"
                                        wire:click="mountAction('editContent', { slot: '{{ $content['slot'] }}' })"
                                    >
                                        Edit Content
                                    </x-filament::button>

                                    @if ($content['is_custom'])
                                        <x-filament::button
                                            type="button"
                                            size="sm"
                                            color="danger"
                                            outlined
                                            icon="heroicon-o-arrow-uturn-left"
                                            wire:click="mountAction('resetContent', { slot: '{{ $content['slot'] }}' })"
                                        >
                                            Reset
                                        </x-filament::button>
                                    @endif
                                </div>
                            </div>
                        </x-filament::section>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
