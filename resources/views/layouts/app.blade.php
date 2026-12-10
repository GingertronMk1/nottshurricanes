<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="/favicon.ico" sizes="any" />
    <link rel="icon" href="/favicon.svg" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <title>
        @hasSection('title')
            @yield('title')
            |
        @endif
        {{ config('app.name', 'Nottinghamshire Hurricanes') }}
    </title>
</head>
<body class="font-hurricanes-body dark:bg-hurricanes-black bg-white text-neutral-950 antialiased dark:text-neutral-100">
    <div id="app" class="flex min-h-screen flex-col">
        @include('components.header')
        <main class="flex flex-1 flex-col">
            @yield('content')
        </main>
        @include('components.footer')
    </div>
    @livewireScripts
</body>
</html>
