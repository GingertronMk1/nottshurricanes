@props(['markdown' => null])
@if ($markdown)
    <div {{ $attributes->merge(['class' => 'markdown-renderer']) }}>
        {!! \Illuminate\Support\Str::markdown($markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
    </div>
@endif
