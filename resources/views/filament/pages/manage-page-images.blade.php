<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 2rem">
        @foreach ($this->getGroupedSlots() as $groupName => $slots)
            <div style="display: flex; flex-direction: column; gap: 1rem">
                <h2 class="text-lg font-semibold text-gray-950 dark:text-white" style="margin: 0">{{ $groupName }}</h2>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(18rem, 1fr)); gap: 1rem">
                    @foreach ($slots as $slot)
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
                                        {{ $slot['label'] }}
                                    </h3>
                                    <x-filament::badge :color="$slot['is_custom'] ? 'success' : 'gray'">
                                        {{ $slot['is_custom'] ? 'Custom' : ($slot['has_default'] ? 'Default' : 'None') }}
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
                                    @if ($slot['preview_url'])
                                        <img
                                            src="{{ $slot['preview_url'] }}"
                                            alt="{{ $slot['alt'] }}"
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
                                    {{ $slot['description'] }}
                                </p>

                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; padding-top: 0.25rem">
                                    <x-filament::button
                                        type="button"
                                        size="sm"
                                        icon="heroicon-o-photo"
                                        wire:click="mountAction('changeImage', { slot: '{{ $slot['slot'] }}' })"
                                    >
                                        {{ $slot['preview_url'] ? 'Change Image' : 'Set Image' }}
                                    </x-filament::button>

                                    @if ($slot['is_custom'])
                                        <x-filament::button
                                            type="button"
                                            size="sm"
                                            color="danger"
                                            outlined
                                            icon="heroicon-o-arrow-uturn-left"
                                            wire:click="mountAction('resetImage', { slot: '{{ $slot['slot'] }}' })"
                                        >
                                            {{ $slot['has_default'] ? 'Reset' : 'Remove' }}
                                        </x-filament::button>
                                    @endif
                                </div>
                            </div>
                        </x-filament::section>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
