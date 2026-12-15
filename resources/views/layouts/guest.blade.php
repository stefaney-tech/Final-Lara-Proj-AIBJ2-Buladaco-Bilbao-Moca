<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Lately Café') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="moss-glass-canvas relative min-h-[100dvh] overflow-x-hidden font-['Plus_Jakarta_Sans',sans-serif] text-[#141512] antialiased">

    {{-- Frosted-glass backdrop (decorative only) --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-10 top-[10%] h-56 w-56 rounded-full bg-[#A3C680]/40 blur-3xl sm:h-80 sm:w-80"></div>
        <div class="absolute -right-10 bottom-[8%] h-64 w-64 rounded-full bg-[#88B063]/30 blur-3xl sm:h-96 sm:w-96"></div>
        <div class="absolute left-[45%] top-[2%] h-40 w-40 rounded-full bg-[#F4F7F0]/15 blur-3xl sm:h-64 sm:w-64"></div>

    </div>

    <main class="relative z-10 flex min-h-[100dvh] items-center justify-center px-4 py-8 pb-[max(2rem,env(safe-area-inset-bottom))] pt-[max(2rem,env(safe-area-inset-top))] sm:px-6">

        {{-- One unified frosted-glass card --}}
        <div class="grid w-full max-w-md overflow-hidden rounded-[2.25rem] border border-white/25 bg-white/[0.12] shadow-[0_30px_80px_-15px_rgba(14,18,11,0.55)] backdrop-blur-2xl sm:max-w-xl lg:max-w-5xl lg:grid-cols-2">

            {{-- LEFT / TOP: Brand column --}}
            <section class="flex flex-col items-center justify-center border-b border-white/15 p-8 text-center text-white sm:p-10 lg:border-b-0 lg:border-r lg:px-14 lg:py-12">

                <x-lately-logo size="h-24 w-24 sm:h-28 sm:w-28 lg:h-36 lg:w-36" />

                <p class="mt-5 pl-[0.22em] text-3xl font-bold uppercase tracking-[0.16em] text-white lg:mt-5 lg:text-[3.25rem] lg:leading-none">Lately</p>
                <p class="mt-1.5 pl-[0.3em] text-[11px] font-medium uppercase tracking-[0.2em] text-white/90 lg:text-sm">Café Inventory &amp; Management</p>
            </section>

            {{-- RIGHT / BOTTOM: Form column --}}
            <section class="flex flex-col justify-center p-8 sm:p-10 lg:px-12 lg:py-12">
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </section>

        </div>
    </main>
</body>

</html>
