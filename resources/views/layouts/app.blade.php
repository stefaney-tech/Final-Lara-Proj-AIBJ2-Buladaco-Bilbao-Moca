<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Lately Café') }}</title>

    <!-- Fonts: Playfair Display (headings) + Plus Jakarta Sans (interface) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700,400i|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="moss-glass-canvas min-h-screen font-sans text-[#1B1613] antialiased">

    {{-- Shared top navigation --}}
    @include('layouts.navigation')

    {{-- Optional page heading: shown as a mist-cream bento card --}}
    @isset($header)
        <header class="mx-auto max-w-[1200px] px-4 pt-5 sm:px-6">
            <div class="rounded-2xl border border-white/45 bg-[#F4F7F0]/[0.90] px-6 py-5 text-[#1B1613] shadow-[0_16px_40px_-24px_rgba(14,18,11,0.45)] backdrop-blur-xl">
                {{ $header }}
            </div>
        </header>
    @endisset

    {{-- Page content --}}
    <main class="pb-8">
        {{ $slot }}
    </main>

</body>
</html>
