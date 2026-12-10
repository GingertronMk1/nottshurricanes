<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 2rem">
        @foreach ($this->getGroupedSlots() as $groupName => $slots)
            <div style="display: flex; flex-direction: column; gap: 1rem">
                <h2 class="text-lg font-semibold text-gray-950 dark:text-white" style="margin: 0">{{ $groupName }}</h2>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(20rem, 1fr)); gap: 1rem">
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
                                        {{ $slot['is_custom'] ? 'Custom' : 'Default' }}
                                    </x-filament::badge>
                                </div>

                                <p class="text-xs text-gray-500 dark:text-gray-400" style="margin: 0">
                                    {{ $slot['description'] }}
                                </p>

                                <div
                                    class="rounded-lg bg-gray-50 p-3 text-xs leading-relaxed text-gray-700 dark:bg-white/5 dark:text-gray-300"
                                    style="flex-grow: 1"
                                >
                                    {{ $slot['preview'] }}
                                </div>

                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; padding-top: 0.25rem">
                                    <x-filament::button
                                        type="button"
                                        size="sm"
                                        icon="heroicon-o-pencil-square"
                                        wire:click="mountAction('editContent', { slot: '{{ $slot['slot'] }}' })"
                                    >
                                        Edit Content
                                    </x-filament::button>

                                    @if ($slot['is_custom'])
                                        <x-filament::button
                                            type="button"
                                            size="sm"
                                            color="danger"
                                            outlined
                                            icon="heroicon-o-arrow-uturn-left"
                                            wire:click="mountAction('resetContent', { slot: '{{ $slot['slot'] }}' })"
                                        >
                                            Reset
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
