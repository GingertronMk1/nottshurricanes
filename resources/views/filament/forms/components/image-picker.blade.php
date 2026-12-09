<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{ state: $wire.$entangle('{{ $getStatePath() }}') }">
        @if (count($images) === 0)
            <div class="rounded-lg border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">
                No images uploaded yet. Upload a new image above or add photos in Media &gt; Files.
            </div>
        @else
            <div
                style="
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(9rem, 1fr));
                    gap: 0.75rem;
                    max-height: 20rem;
                    overflow-y: auto;
                    padding: 0.25rem;
                "
            >
                @foreach ($images as $image)
                    <button
                        type="button"
                        x-on:click="state = state === @js($image['path']) ? null : @js($image['path'])"
                        x-bind:aria-pressed="(state === @js($image['path'])).toString()"
                        x-bind:style="
                            state === @js($image['path'])
                                ? 'border: 2px solid #f59e0b; box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.25);'
                                : 'border: 1px solid rgba(128, 128, 128, 0.25);'
                        "
                        class="bg-white text-left transition dark:bg-gray-900"
                        style="
                            display: flex;
                            flex-direction: column;
                            gap: 0.375rem;
                            padding: 0.375rem;
                            border-radius: 0.5rem;
                            cursor: pointer;
                        "
                    >
                        <div
                            style="
                                position: relative;
                                aspect-ratio: 4 / 3;
                                width: 100%;
                                overflow: hidden;
                                border-radius: 0.375rem;
                                background-color: rgba(128, 128, 128, 0.1);
                            "
                        >
                            <img
                                src="{{ $image['preview_url'] }}"
                                alt="{{ $image['filename'] }}"
                                loading="lazy"
                                style="width: 100%; height: 100%; object-fit: cover; display: block"
                            />
                            <span
                                x-show="state === @js($image['path'])"
                                x-cloak
                                style="
                                    position: absolute;
                                    top: 0.375rem;
                                    right: 0.375rem;
                                    background-color: #f59e0b;
                                    color: #ffffff;
                                    font-size: 0.6875rem;
                                    font-weight: 600;
                                    line-height: 1;
                                    padding: 0.25rem 0.4rem;
                                    border-radius: 9999px;
                                "
                            >
                                Selected
                            </span>
                        </div>
                        <span
                            class="text-xs text-gray-600 dark:text-gray-300"
                            style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block"
                            title="{{ $image['filename'] }}"
                        >
                            {{ $image['filename'] }}
                        </span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</x-dynamic-component>
