<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Nintendo — Dashboard Pustaka Game</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-200 text-slate-800">
        <!-- Official Nintendo Video Game Translucent Background -->
        <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden bg-slate-200">
            <div class="grid grid-cols-3 h-full w-full opacity-35">
                <img src="{{ asset('images/games/real/botw.jpg') }}" alt="The Legend of Zelda: Breath of the Wild" class="w-full h-full object-cover">
                <img src="{{ asset('images/games/real/odyssey.jpg') }}" alt="Super Mario Odyssey" class="w-full h-full object-cover">
                <img src="{{ asset('images/games/real/mk8.jpg') }}" alt="Mario Kart 8" class="w-full h-full object-cover">
            </div>
            <!-- Soft Light Wash for Comfortable Readability -->
            <div class="absolute inset-0 bg-gradient-to-b from-white/60 via-stone-100/55 to-slate-200/70"></div>
        </div>

        <div class="min-h-screen relative">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-stone-200 shadow-sm">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
