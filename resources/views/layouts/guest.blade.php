<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Nintendo — Portal Pustaka Game</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-neutral-900 antialiased bg-white selection:bg-neutral-900 selection:text-white">
        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

            <!-- Left Side: Game Artwork & Showcase -->
            <div class="hidden lg:flex lg:col-span-6 xl:col-span-7 relative bg-neutral-950 overflow-hidden flex-col justify-between p-10 xl:p-14 text-white">
                <img src="{{ asset('images/games/zelda-guide.jpg') }}"
                     alt="Ilustrasi Dunia Game Nintendo"
                     class="absolute inset-0 w-full h-full object-cover opacity-75">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-black/40"></div>

                <!-- Top Brand -->
                <div class="relative z-10">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-xl bg-white text-neutral-950 flex items-center justify-center shadow-lg group-hover:scale-105 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block text-xl font-bold tracking-tight text-white">Nintendo</span>
                            <span class="block text-[11px] uppercase tracking-widest text-neutral-300">Portal Pustaka Game</span>
                        </div>
                    </a>
                </div>

                <!-- Bottom Game Showcase Info -->
                <div class="relative z-10 max-w-xl space-y-6">
                    <div class="space-y-3">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-xs font-semibold uppercase tracking-wider text-white">
                            Koleksi Pemandu Game
                        </span>
                        <h2 class="text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight text-white">
                            Panduan Strategi &amp; Walkthrough Game Favorit Anda
                        </h2>
                        <p class="text-sm text-neutral-300 leading-relaxed">
                            Akses katalog buku panduan resmi Nintendo, peta eksplorasi lengkap, dan layanan keanggotaan dalam satu portal terpadu.
                        </p>
                    </div>

                    <!-- Mini Game Cover Thumbnails -->
                    <div class="flex items-center gap-3 pt-2">
                        <img src="{{ asset('images/games/zelda-guide.jpg') }}" alt="Zelda Guide" class="w-14 h-20 object-cover rounded-lg border-2 border-white/40 shadow-md">
                        <img src="{{ asset('images/games/mario-guide.jpg') }}" alt="Mario Guide" class="w-14 h-20 object-cover rounded-lg border-2 border-white/40 shadow-md">
                        <img src="{{ asset('images/games/elden-guide.jpg') }}" alt="RPG Guide" class="w-14 h-20 object-cover rounded-lg border-2 border-white/40 shadow-md">
                        <img src="{{ asset('images/games/default-game-guide.jpg') }}" alt="Game Guide" class="w-14 h-20 object-cover rounded-lg border-2 border-white/40 shadow-md">
                    </div>
                </div>
            </div>

            <!-- Right Side: Clean Black & White Auth Form -->
            <div class="lg:col-span-6 xl:col-span-5 flex flex-col justify-center items-center px-6 py-12 sm:px-12 bg-white">
                <!-- Mobile Brand Header -->
                <div class="lg:hidden mb-8 text-center">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-neutral-950 text-white flex items-center justify-center shadow">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div class="text-left leading-tight">
                            <span class="block text-lg font-bold text-neutral-950">Nintendo</span>
                            <span class="block text-[10px] uppercase tracking-widest text-neutral-500">Portal Pustaka Game</span>
                        </div>
                    </a>
                </div>

                <!-- Form Container -->
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>

                <!-- Back to Home -->
                <div class="mt-8 w-full max-w-md text-center">
                    <a href="{{ url('/') }}" class="text-xs font-medium text-neutral-500 hover:text-neutral-950 transition inline-flex items-center gap-1.5">
                        <span>&larr;</span>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>

        </div>
    </body>
</html>
