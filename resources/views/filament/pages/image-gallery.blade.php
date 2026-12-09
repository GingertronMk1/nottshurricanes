<x-filament-panels::page>
    @php($images = $this->getImages())

    @if (count($images) === 0)
        <x-filament::section>
            <p class="text-sm text-gray-500 dark:text-gray-400">No images uploaded yet.</p>
        </x-filament::section>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr)); gap: 1rem">
            @foreach ($images as $image)
                <x-filament::section>
                    <div
                        x-data="{
                            copied: false,
                            url: @js($image['url']),
                            notifySuccess() {
                                new window.FilamentNotification()
                                    .title('URL copied to clipboard')
                                    .success()
                                    .send();
                                this.copied = true;
                                setTimeout(() => {
                                    this.copied = false;
                                }, 2000);
                            },
                            notifyError() {
                                new window.FilamentNotification()
                                    .title('Failed to copy URL to clipboard')
                                    .danger()
                                    .send();
                            },
                            fallbackCopy() {
                                try {
                                    const textarea = document.createElement('textarea');
                                    textarea.value = this.url;
                                    textarea.setAttribute('readonly', '');
                                    textarea.style.position = 'fixed';
                                    textarea.style.opacity = '0';
                                    document.body.appendChild(textarea);
                                    textarea.select();
                                    const succeeded = document.execCommand('copy');
                                    document.body.removeChild(textarea);
                                    if (succeeded) {
                                        this.notifySuccess();
                                    } else {
                                        this.notifyError();
                                    }
                                } catch {
                                    this.notifyError();
                                }
                            },
                            copy() {
                                if (window.navigator.clipboard && window.isSecureContext) {
                                    window.navigator.clipboard
                                        .writeText(this.url)
                                        .then(() => this.notifySuccess())
                                        .catch(() => this.fallbackCopy());
                                } else {
                                    this.fallbackCopy();
                                }
                            },
                        }"
                        style="display: flex; flex-direction: column; gap: 0.75rem"
                    >
                        <div
                            style="
                                aspect-ratio: 4 / 3;
                                overflow: hidden;
                                border-radius: 0.5rem;
                                background-color: rgba(128, 128, 128, 0.1);
                            "
                        >
                            <img
                                src="{{ $image['preview_url'] }}"
                                alt="{{ $image['filename'] }}"
                                loading="lazy"
                                style="width: 100%; height: 100%; object-fit: cover; display: block"
                            />
                        </div>

                        <p
                            class="text-xs text-gray-500 dark:text-gray-400"
                            style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin: 0"
                            title="{{ $image['filename'] }}"
                        >
                            {{ $image['filename'] }}
                        </p>

                        <x-filament::button
                            type="button"
                            color="gray"
                            icon="heroicon-o-clipboard-document"
                            x-on:click="copy()"
                        >
                            <span x-show="! copied">Copy URL</span>
                            <span x-show="copied" x-cloak>Copied!</span>
                        </x-filament::button>
                    </div>
                </x-filament::section>
            @endforeach
        </div>
    @endif
</x-filament-panels::page>
