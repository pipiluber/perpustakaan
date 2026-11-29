<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal Perpustakaan Digital — Jelajahi katalog buku, kategori pustaka, dan layanan keanggotaan perpustakaan modern.">

    <title>Nintendo — Portal Pustaka Game</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-neutral-800 selection:bg-red-600 selection:text-white pt-20"
      x-data="{
          mobileMenuOpen: false,
          activeSection: 'beranda',
          updateActiveSection() {
              const sections = ['beranda', 'tentang', 'katalog', 'kategori', 'berita', 'kontak'];
              const scrollPos = window.scrollY + 140;
              if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 40) {
                  this.activeSection = 'kontak';
                  return;
              }
              for (let i = sections.length - 1; i >= 0; i--) {
                  const el = document.getElementById(sections[i]);
                  if (el && el.offsetTop <= scrollPos) {
                      this.activeSection = sections[i];
                      break;
                  }
              }
          }
      }"
      x-init="updateActiveSection()"
      @scroll.window.throttle.100ms="updateActiveSection()">

    <!-- Top Navigation Bar (Fixed at top while scrolling) -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-b from-neutral-900 via-neutral-800 to-neutral-700/95 text-white shadow-md backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <!-- Brand Logo -->
                <a href="#beranda" class="flex items-center gap-3 group shrink-0">
                    <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center shadow-md group-hover:bg-red-500 transition">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <span class="block text-lg font-bold tracking-tight text-white">
                            Nintendo
                        </span>
                        <span class="block text-[11px] uppercase tracking-widest text-neutral-300">
                            Portal Pustaka Game
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
                    <a href="#beranda"
                       @click="activeSection = 'beranda'"
                       :class="activeSection === 'beranda' ? 'border-b-2 border-red-600 text-red-400' : 'text-neutral-200 hover:text-white border-b-2 border-transparent'"
                       class="py-2 transition">
                        Beranda
                    </a>
                    <a href="#tentang"
                       @click="activeSection = 'tentang'"
                       :class="activeSection === 'tentang' ? 'border-b-2 border-red-600 text-red-400' : 'text-neutral-200 hover:text-white border-b-2 border-transparent'"
                       class="py-2 transition">
                        Tentang Kami
                    </a>
                    <a href="#katalog"
                       @click="activeSection = 'katalog'"
                       :class="activeSection === 'katalog' ? 'border-b-2 border-red-600 text-red-400' : 'text-neutral-200 hover:text-white border-b-2 border-transparent'"
                       class="py-2 transition">
                        Katalog Buku
                    </a>

                    <!-- Layanan Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button"
                                @click="open = !open"
                                class="flex items-center gap-1 py-2 text-neutral-200 hover:text-white transition border-b-2 border-transparent">
                            <span>Layanan</span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition
                             style="display: none;"
                             class="absolute left-0 mt-1 w-52 rounded-lg bg-neutral-900 border border-neutral-700 shadow-xl py-2 z-50">
                            <a href="#layanan" @click="open = false" class="block px-4 py-2 text-sm text-neutral-200 hover:bg-red-600 hover:text-white transition">
                                Peminjaman &amp; Sirkulasi
                            </a>
                            <a href="#layanan" @click="open = false" class="block px-4 py-2 text-sm text-neutral-200 hover:bg-red-600 hover:text-white transition">
                                Pendaftaran Anggota
                            </a>
                            <a href="#kategori" @click="open = false" class="block px-4 py-2 text-sm text-neutral-200 hover:bg-red-600 hover:text-white transition">
                                Direktori Kategori
                            </a>
                        </div>
                    </div>

                    <a href="#kategori"
                       @click="activeSection = 'kategori'"
                       :class="activeSection === 'kategori' ? 'border-b-2 border-red-600 text-red-400' : 'text-neutral-200 hover:text-white border-b-2 border-transparent'"
                       class="py-2 transition">
                        Kategori
                    </a>
                    <a href="#berita"
                       @click="activeSection = 'berita'"
                       :class="activeSection === 'berita' ? 'border-b-2 border-red-600 text-red-400' : 'text-neutral-200 hover:text-white border-b-2 border-transparent'"
                       class="py-2 transition">
                        Berita
                    </a>
                    <a href="#kontak"
                       @click="activeSection = 'kontak'"
                       :class="activeSection === 'kontak' ? 'border-b-2 border-red-600 text-red-400' : 'text-neutral-200 hover:text-white border-b-2 border-transparent'"
                       class="py-2 transition">
                        Hubungi Kami
                    </a>
                </nav>

                <!-- Auth Buttons & Mobile Toggle -->
                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        <div class="hidden sm:flex items-center gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                   class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 text-white text-sm font-semibold shadow transition">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="px-4 py-2 rounded-md text-sm font-medium text-neutral-200 hover:text-white hover:bg-white/10 transition">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 text-white text-sm font-semibold shadow transition">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif

                    <!-- Mobile Menu Button -->
                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-neutral-200 hover:text-white hover:bg-white/10 focus:outline-none"
                            aria-label="Toggle Menu">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div x-show="mobileMenuOpen"
             x-transition
             style="display: none;"
             class="lg:hidden bg-neutral-900 border-t border-neutral-700 px-4 pt-3 pb-5 space-y-2">
            <a href="#beranda" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-sm font-medium text-white bg-red-600/20 border-l-4 border-red-600">Beranda</a>
            <a href="#tentang" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-sm font-medium text-neutral-200 hover:bg-white/10">Tentang Kami</a>
            <a href="#katalog" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-sm font-medium text-neutral-200 hover:bg-white/10">Katalog Buku</a>
            <a href="#layanan" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-sm font-medium text-neutral-200 hover:bg-white/10">Layanan</a>
            <a href="#kategori" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-sm font-medium text-neutral-200 hover:bg-white/10">Kategori</a>
            <a href="#berita" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-sm font-medium text-neutral-200 hover:bg-white/10">Berita</a>
            <a href="#kontak" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-sm font-medium text-neutral-200 hover:bg-white/10">Hubungi Kami</a>

            @if (Route::has('login'))
                <div class="pt-3 border-t border-neutral-800 flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="flex-1 text-center px-4 py-2 rounded-md bg-red-600 text-white text-sm font-semibold">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-md border border-neutral-600 text-neutral-200 text-sm font-medium">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-md bg-red-600 text-white text-sm font-semibold">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </header>

    <!-- Floating Social / Quick-Action Sidebar (Right Edge) -->
    <aside aria-label="Tautan Cepat Sosial" class="fixed right-0 top-1/3 z-40 hidden sm:flex flex-col bg-red-600 text-white shadow-xl rounded-l-md overflow-hidden">
        <a href="#beranda" title="Bagikan di Facebook" class="p-3 hover:bg-red-700 transition border-b border-red-500/50">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
        </a>
        <a href="#katalog" title="Bagikan di X" class="p-3 hover:bg-red-700 transition border-b border-red-500/50">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>
        <a href="#kontak" title="Hubungi via WhatsApp" class="p-3 hover:bg-red-700 transition border-b border-red-500/50">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-1.984 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.344-5.141-4.547-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375h.578c.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.641.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
        </a>
        <a href="mailto:perpustakaan@example.com" title="Email Kami" class="p-3 hover:bg-red-700 transition border-b border-red-500/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </a>
        <button type="button" onclick="window.print()" title="Cetak Halaman" class="p-3 hover:bg-red-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        </button>
    </aside>

    <!-- Hero Section -->
    <section id="beranda" class="scroll-mt-20 relative overflow-hidden bg-slate-100 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Hero Text -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 border border-red-200 text-red-700 text-xs font-semibold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                        Sistem Informasi Perpustakaan Terpadu
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-extrabold text-neutral-900 tracking-tight leading-tight">
                        Jelajahi Dunia <span class="text-red-600">Pengetahuan</span> &amp; Literasi Tanpa Batas
                    </h1>

                    <p class="text-lg text-neutral-600 leading-relaxed max-w-2xl">
                        Temukan ribuan koleksi buku berkualitas, kelola keanggotaan dengan mudah, dan nikmati akses layanan perpustakaan yang cepat, modern, serta terintegrasi.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="#katalog"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold shadow-md hover:shadow-lg transition">
                            <span>Jelajahi Katalog</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>

                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-neutral-900 hover:bg-neutral-800 text-white font-semibold shadow transition">
                                Buka Dashboard
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-neutral-300 bg-white hover:bg-neutral-50 text-neutral-800 font-semibold transition">
                                    Daftar Anggota
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Hero Visual / Live Stats Panel -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl shadow-xl border border-neutral-200 p-6 sm:p-8 space-y-6">
                        <div class="flex items-center justify-between border-b border-neutral-100 pb-4">
                            <div>
                                <h2 class="text-base font-bold text-neutral-900">Ringkasan Koleksi</h2>
                                <p class="text-xs text-neutral-500">Data terkini portal perpustakaan</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                Aktif
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-100">
                                <div class="text-xs font-medium text-neutral-500 uppercase tracking-wider">Koleksi Buku</div>
                                <div class="mt-2 text-3xl font-extrabold text-neutral-900">{{ number_format($stats['buku']) }}</div>
                                <div class="mt-1 text-xs text-red-600 font-medium">Judul terdaftar</div>
                            </div>

                            <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-100">
                                <div class="text-xs font-medium text-neutral-500 uppercase tracking-wider">Kategori</div>
                                <div class="mt-2 text-3xl font-extrabold text-neutral-900">{{ number_format($stats['kategori']) }}</div>
                                <div class="mt-1 text-xs text-red-600 font-medium">Bidang ilmu</div>
                            </div>

                            <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-100">
                                <div class="text-xs font-medium text-neutral-500 uppercase tracking-wider">Anggota</div>
                                <div class="mt-2 text-3xl font-extrabold text-neutral-900">{{ number_format($stats['anggota']) }}</div>
                                <div class="mt-1 text-xs text-red-600 font-medium">Pembaca aktif</div>
                            </div>

                            <div class="p-4 rounded-xl bg-red-600 text-white">
                                <div class="text-xs font-medium text-red-100 uppercase tracking-wider">Jam Layanan</div>
                                <div class="mt-2 text-2xl font-extrabold">08:00 - 17:00</div>
                                <div class="mt-1 text-xs text-red-100">Senin s/d Sabtu</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Tentang Kami & Layanan Nintendo Game Guide -->
    <section id="tentang" class="scroll-mt-20 py-16 lg:py-20 bg-neutral-900 border-b border-neutral-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="layanan" class="text-center max-w-3xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-red-400">Tentang Kami &amp; Layanan</span>
                <h2 class="mt-2 text-3xl font-extrabold text-white sm:text-4xl">
                    Pustaka Resmi Panduan Game <span class="text-red-500">Nintendo</span>
                </h2>
                <p class="mt-4 text-neutral-300 leading-relaxed">
                    Kami adalah perpustakaan khusus yang menghadirkan koleksi buku pemandu, walkthrough lengkap, artbook, dan ensiklopedia dunia game Nintendo—mulai dari seri klasik hingga Nintendo Switch terbaru seperti <em>The Legend of Zelda</em>, <em>Super Mario</em>, dan <em>Pokémon</em>.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-7 rounded-2xl border border-neutral-200 bg-white hover:shadow-lg hover:border-red-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900">Walkthrough &amp; Peta Eksplorasi</h3>
                    <p class="mt-2 text-sm text-neutral-600 leading-relaxed">
                        Panduan langkah demi langkah untuk menaklukkan dungeon, menemukan shrine, Korok Seed, hingga Power Moon tersembunyi di berbagai judul game Nintendo.
                    </p>
                </div>

                <div class="p-7 rounded-2xl border border-neutral-200 bg-white hover:shadow-lg hover:border-red-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900">Lore, Artbook &amp; Ensiklopedia</h3>
                    <p class="mt-2 text-sm text-neutral-600 leading-relaxed">
                        Koleksi buku sejarah karakter, ilustrasi konsep resmi, serta catatan lore Hyrule, Mushroom Kingdom, dan semesta Nintendo lainnya.
                    </p>
                </div>

                <div class="p-7 rounded-2xl border border-neutral-200 bg-white hover:shadow-lg hover:border-red-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900">Keanggotaan Komunitas Gamer</h3>
                    <p class="mt-2 text-sm text-neutral-600 leading-relaxed">
                        Daftar sebagai anggota untuk meminjam buku strategi fisik maupun digital, serta mengikuti agenda diskusi dan mabar komunitas Nintendo.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Buku Pemandu Game -->
    <section id="katalog" class="scroll-mt-20 py-16 lg:py-20 bg-slate-100 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-red-600">Koleksi Pemandu Game</span>
                    <h2 class="mt-2 text-3xl font-extrabold text-neutral-900">Katalog Buku Pemandu Game</h2>
                    <p class="mt-2 text-sm text-neutral-600 max-w-2xl">
                        Panduan strategi, walkthrough lengkap, peta eksplorasi, dan rahasia tersembunyi untuk berbagai judul game populer.
                    </p>
                </div>
                @auth
                    <a href="{{ route('buku.index') }}" class="text-sm font-semibold text-red-600 hover:text-red-700 inline-flex items-center gap-1 shrink-0">
                        Kelola Semua Buku
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-red-600 hover:text-red-700 inline-flex items-center gap-1 shrink-0">
                        Masuk untuk Pinjam Buku
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endauth
            </div>

            @php
                $featuredGuides = collect([
                    (object) [
                        'judul' => 'Elden Ring: Shadow of the Erdtree — Official Strategy Guide',
                        'penulis' => 'Future Press',
                        'penerbit' => 'Bandai Namco / Future Press',
                        'tahun_terbit' => 2024,
                        'kode_buku' => 'GDE-002',
                        'stok' => 12,
                        'kategori_nama' => 'Action RPG',
                        'gambar' => asset('images/games/elden-guide.jpg'),
                        'is_sample' => true,
                    ],
                    (object) [
                        'judul' => 'Super Mario Odyssey: Power Moon & Kingdom Atlas',
                        'penulis' => 'Prima Games',
                        'penerbit' => 'Nintendo / Prima',
                        'tahun_terbit' => 2023,
                        'kode_buku' => 'GDE-003',
                        'stok' => 8,
                        'kategori_nama' => 'Nintendo Switch',
                        'gambar' => asset('images/games/mario-guide.jpg'),
                        'is_sample' => true,
                    ],
                ]);
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach ($bukus as $buku)
                    @php
                        $judulLower = strtolower($buku->judul);
                        if (!empty($buku->gambar)) {
                            $coverUrl = asset($buku->gambar);
                        } elseif (\Illuminate\Support\Str::contains($judulLower, ['zelda', 'breath', 'hyrule', 'tears'])) {
                            $coverUrl = asset('images/games/zelda-guide.jpg');
                        } elseif (\Illuminate\Support\Str::contains($judulLower, ['elden', 'souls', 'dark', 'rpg', 'knight'])) {
                            $coverUrl = asset('images/games/elden-guide.jpg');
                        } elseif (\Illuminate\Support\Str::contains($judulLower, ['mario', 'odyssey', 'sonic', 'platform'])) {
                            $coverUrl = asset('images/games/mario-guide.jpg');
                        } else {
                            $coverUrl = asset('images/games/default-game-guide.jpg');
                        }
                    @endphp

                    <article class="group bg-white rounded-2xl border border-neutral-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-red-200 transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-72 w-full overflow-hidden bg-neutral-900">
                                <img src="{{ $coverUrl }}"
                                     alt="Sampul {{ $buku->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 rounded-md bg-red-600 text-white text-xs font-semibold shadow">
                                        {{ $buku->kategori->nama_kategori ?? 'Pemandu Game' }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded bg-black/60 backdrop-blur-sm text-xs font-mono text-neutral-200">
                                        {{ $buku->kode_buku }}
                                    </span>
                                </div>
                                <div class="absolute bottom-3 left-4 right-4">
                                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-red-300">
                                        Official Game Guide
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 pb-4">
                                <h3 class="text-lg font-bold text-neutral-900 line-clamp-2 group-hover:text-red-600 transition">
                                    {{ $buku->judul }}
                                </h3>
                                <p class="mt-2 text-sm text-neutral-600">
                                    Penulis: <span class="font-medium text-neutral-800">{{ $buku->penulis }}</span>
                                </p>
                                <p class="text-xs text-neutral-500 mt-1">
                                    {{ $buku->penerbit }} &bull; {{ $buku->tahun_terbit }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-neutral-100 flex items-center justify-between bg-neutral-50/60">
                            <span class="text-xs font-semibold {{ $buku->stok > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $buku->stok > 0 ? 'Tersedia (' . number_format($buku->stok) . ' eks)' : 'Stok Habis' }}
                            </span>
                            <a href="{{ Auth::check() ? route('buku.index') : route('login') }}"
                               class="text-xs font-semibold text-neutral-800 hover:text-red-600 transition">
                                Detail &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach

                @if ($bukus->count() < 3)
                    @foreach ($featuredGuides->take(3 - $bukus->count()) as $guide)
                        <article class="group bg-white rounded-2xl border border-neutral-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-red-200 transition flex flex-col justify-between">
                            <div>
                                <div class="relative h-72 w-full overflow-hidden bg-neutral-900">
                                    <img src="{{ $guide->gambar }}"
                                         alt="Sampul {{ $guide->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                        <span class="px-2.5 py-1 rounded-md bg-red-600 text-white text-xs font-semibold shadow">
                                            {{ $guide->kategori_nama }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded bg-black/60 backdrop-blur-sm text-xs font-mono text-neutral-200">
                                            {{ $guide->kode_buku }}
                                        </span>
                                    </div>
                                    <div class="absolute bottom-3 left-4 right-4">
                                        <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-amber-300">
                                            Rekomendasi Pilihan
                                        </span>
                                    </div>
                                </div>

                                <div class="p-6 pb-4">
                                    <h3 class="text-lg font-bold text-neutral-900 line-clamp-2 group-hover:text-red-600 transition">
                                        {{ $guide->judul }}
                                    </h3>
                                    <p class="mt-2 text-sm text-neutral-600">
                                        Penulis: <span class="font-medium text-neutral-800">{{ $guide->penulis }}</span>
                                    </p>
                                    <p class="text-xs text-neutral-500 mt-1">
                                        {{ $guide->penerbit }} &bull; {{ $guide->tahun_terbit }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 py-4 border-t border-neutral-100 flex items-center justify-between bg-neutral-50/60">
                                <span class="text-xs font-semibold text-emerald-600">
                                    Tersedia ({{ $guide->stok }} eks)
                                </span>
                                <a href="{{ Auth::check() ? route('buku.create') : route('login') }}"
                                   class="text-xs font-semibold text-neutral-800 hover:text-red-600 transition">
                                    Detail &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Kategori Pustaka -->
    <section id="kategori" class="scroll-mt-20 py-16 lg:py-20 bg-neutral-900 border-b border-neutral-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-red-400">Direktori Konsol &amp; Genre</span>
                <h2 class="mt-2 text-3xl font-extrabold text-white">Kategori Koleksi Nintendo</h2>
                <p class="mt-3 text-sm text-neutral-300">
                    Jelajahi buku panduan strategi, walkthrough, dan ensiklopedia berdasarkan konsol serta genre game favorit Anda.
                </p>
            </div>

            @php
                $curatedCategories = collect([
                    (object) [
                        'nama' => 'Action & Adventure',
                        'deskripsi' => 'Zelda, Metroid, & eksplorasi dunia terbuka',
                        'jumlah' => 14,
                        'badge' => 'Genre Populer',
                    ],
                    (object) [
                        'nama' => 'Platformer & Party',
                        'deskripsi' => 'Super Mario, Kirby, & Mario Kart',
                        'jumlah' => 11,
                        'badge' => 'Keluarga',
                    ],
                    (object) [
                        'nama' => 'RPG & Strategi',
                        'deskripsi' => 'Pokémon, Fire Emblem, & Xenoblade',
                        'jumlah' => 9,
                        'badge' => 'Taktik',
                    ],
                    (object) [
                        'nama' => 'Retro & Klasik',
                        'deskripsi' => 'NES, SNES, Game Boy, & Nintendo 64',
                        'jumlah' => 7,
                        'badge' => 'Arsip Klasik',
                    ],
                ]);
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($kategoris as $kategori)
                    <div class="group p-6 rounded-2xl border border-amber-200 bg-white shadow-md hover:border-red-400 hover:shadow-xl transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-11 h-11 rounded-xl bg-red-600 text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                    </svg>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                    {{ $kategori->bukus_count }} Buku
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-neutral-900 group-hover:text-red-600 transition">
                                {{ $kategori->nama_kategori }}
                            </h3>
                            <p class="mt-1.5 text-xs text-neutral-500 leading-relaxed">
                                Koleksi panduan resmi &amp; walkthrough terdaftar di katalog.
                            </p>
                        </div>

                        <div class="mt-5 pt-3 border-t border-neutral-200/70 flex items-center justify-between text-xs">
                            <span class="font-semibold text-emerald-600">Tersedia</span>
                            <a href="#katalog" class="font-semibold text-neutral-700 hover:text-red-600 transition">
                                Lihat Koleksi &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach

                @if ($kategoris->count() < 4)
                    @foreach ($curatedCategories->take(4 - $kategoris->count()) as $item)
                        <div class="group p-6 rounded-2xl border border-amber-200 bg-white shadow-md hover:border-red-400 hover:shadow-xl transition flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-11 h-11 rounded-xl bg-neutral-800 text-white flex items-center justify-center shadow-sm group-hover:bg-red-600 transition">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-neutral-200/80 text-neutral-700 text-xs font-semibold">
                                        {{ $item->badge }}
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-neutral-900 group-hover:text-red-600 transition">
                                    {{ $item->nama }}
                                </h3>
                                <p class="mt-1.5 text-xs text-neutral-500 leading-relaxed">
                                    {{ $item->deskripsi }}
                                </p>
                            </div>

                            <div class="mt-5 pt-3 border-t border-neutral-200/70 flex items-center justify-between text-xs">
                                <span class="font-medium text-neutral-500">{{ $item->jumlah }} Referensi</span>
                                <a href="#katalog" class="font-semibold text-neutral-700 hover:text-red-600 transition">
                                    Jelajahi &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Berita & Agenda Nintendo -->
    <section id="berita" class="scroll-mt-20 py-16 lg:py-20 bg-slate-100 border-b border-slate-200"
             x-data="{ activeNews: null }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-red-600">Informasi Terkini</span>
                    <h2 class="mt-2 text-3xl font-extrabold text-neutral-900">Berita &amp; Agenda Nintendo</h2>
                    <p class="mt-2 text-sm text-neutral-600 max-w-2xl">
                        Kabar terbaru seputar rilis buku panduan game Nintendo, jadwal mabar komunitas, dan pembaruan koleksi pustaka.
                    </p>
                </div>
                <a href="#katalog" class="text-sm font-semibold text-red-600 hover:text-red-700 inline-flex items-center gap-1 shrink-0">
                    Lihat Katalog Terkait
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @php
                $newsItems = [
                    [
                        'id' => 1,
                        'kategori' => 'Koleksi Baru',
                        'tanggal' => '28 Nov 2026',
                        'judul' => 'Edisi Lengkap Panduan Zelda: Breath of the Wild Kini Tersedia',
                        'ringkasan' => 'Panduan lengkap peta Hyrule, lokasi 120 Shrine, resep masakan, hingga strategi mengalahkan Calamity Ganon siap dipinjam oleh seluruh anggota.',
                        'isi' => 'Perpustakaan Nintendo resmi menghadirkan buku panduan lengkap The Legend of Zelda: Breath of the Wild karya Akihito Toda. Buku ini memuat peta detail seluruh wilayah Hyrule, solusi 120 Shrine, lokasi 900 Korok Seed, daftar armor beserta upgrade-nya, serta tips bertarung melawan Guardian dan Boss utama. Anggota dapat meminjam buku ini langsung melalui portal atau membaca di ruang pustaka setiap Senin–Sabtu.',
                        'gambar' => asset('images/games/zelda-guide.jpg'),
                        'meta' => 'Admin Pustaka • 3 menit baca',
                    ],
                    [
                        'id' => 2,
                        'kategori' => 'Agenda Komunitas',
                        'tanggal' => '24 Nov 2026',
                        'judul' => 'Mabar & Bedah Strategi Nintendo Switch Akhir Pekan',
                        'ringkasan' => 'Bergabunglah bersama komunitas Nintendo untuk sesi diskusi walkthrough, berburu Power Moon, dan turnamen persahabatan Mario Kart.',
                        'isi' => 'Setiap hari Sabtu pukul 13.00–16.00 WIB, kami mengadakan agenda rutin Mabar & Bedah Strategi Nintendo Switch di area komunitas perpustakaan. Pengunjung dapat berdiskusi seputar trik eksplorasi Super Mario Odyssey, berbagi tips membangun tim Pokémon, serta mengikuti mini turnamen Mario Kart 8 Deluxe. Terbuka gratis untuk seluruh anggota terdaftar.',
                        'gambar' => asset('images/games/mario-guide.jpg'),
                        'meta' => 'Sabtu, 13.00 WIB • Ruang Komunitas',
                    ],
                    [
                        'id' => 3,
                        'kategori' => 'Pengumuman',
                        'tanggal' => '20 Nov 2026',
                        'judul' => 'Pendaftaran Anggota Digital & Layanan Peminjaman Online',
                        'ringkasan' => 'Daftar akun secara online untuk mengakses katalog buku pemandu game Nintendo, memantau stok buku, dan menikmati layanan peminjaman cepat.',
                        'isi' => 'Portal Pustaka Game Nintendo kini mempermudah proses pendaftaran anggota secara online. Setelah mendaftar dan masuk ke Dashboard, anggota dapat melihat ketersediaan stok buku panduan secara real-time, mengelola riwayat peminjaman, dan mendapatkan notifikasi setiap kali ada edisi panduan game Nintendo terbaru yang masuk ke katalog.',
                        'gambar' => asset('images/games/default-game-guide.jpg'),
                        'meta' => 'Layanan Anggota • Portal Online',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach ($newsItems as $news)
                    <article class="group bg-white rounded-2xl border border-neutral-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-red-200 transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-48 w-full overflow-hidden bg-neutral-900">
                                <img src="{{ $news['gambar'] }}"
                                     alt="{{ $news['judul'] }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 rounded-md bg-red-600 text-white text-xs font-semibold shadow">
                                        {{ $news['kategori'] }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-md bg-black/60 backdrop-blur-sm text-neutral-100 text-xs font-medium">
                                        {{ $news['tanggal'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 pb-4">
                                <h3 class="text-lg font-bold text-neutral-900 leading-snug group-hover:text-red-600 transition">
                                    {{ $news['judul'] }}
                                </h3>
                                <p class="mt-2.5 text-sm text-neutral-600 leading-relaxed line-clamp-3">
                                    {{ $news['ringkasan'] }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/60 flex items-center justify-between text-xs">
                            <span class="text-neutral-500 font-medium">{{ $news['meta'] }}</span>
                            <button type="button"
                                    @click='activeNews = @json($news)'
                                    class="font-semibold text-red-600 hover:text-red-700 transition">
                                Baca &rarr;
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <!-- Modal Detail Berita -->
        <div x-show="activeNews !== null"
             x-transition.opacity
             style="display: none;"
             @keydown.escape.window="activeNews = null"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
            <div @click.away="activeNews = null"
                 class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-neutral-200">
                <template x-if="activeNews">
                    <div>
                        <div class="relative h-48 bg-neutral-900">
                            <img :src="activeNews.gambar" :alt="activeNews.judul" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                            <button type="button"
                                    @click="activeNews = null"
                                    class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/60 text-white hover:bg-red-600 flex items-center justify-center transition"
                                    aria-label="Tutup">
                                &times;
                            </button>
                            <div class="absolute bottom-3 left-5 right-5 flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded bg-red-600 text-white text-xs font-semibold" x-text="activeNews.kategori"></span>
                                <span class="text-xs text-neutral-200" x-text="activeNews.tanggal"></span>
                            </div>
                        </div>
                        <div class="p-6 space-y-3">
                            <h3 class="text-xl font-bold text-neutral-900" x-text="activeNews.judul"></h3>
                            <p class="text-xs font-medium text-neutral-500" x-text="activeNews.meta"></p>
                            <p class="text-sm text-neutral-700 leading-relaxed pt-2" x-text="activeNews.isi"></p>
                            <div class="pt-4 flex justify-end">
                                <button type="button"
                                        @click="activeNews = null"
                                        class="px-4 py-2 rounded-lg bg-neutral-900 hover:bg-red-600 text-white text-xs font-semibold transition">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- Footer & Hubungi Kami -->
    <footer id="kontak" class="scroll-mt-20 bg-neutral-900 text-neutral-300 pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10 border-b border-neutral-800">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-red-600 flex items-center justify-center text-white font-bold">
                            N
                        </div>
                        <span class="text-lg font-bold text-white">Nintendo</span>
                    </div>
                    <p class="text-sm text-neutral-400 leading-relaxed">
                        Portal Pustaka Game Nintendo untuk pengelolaan koleksi buku panduan, kategori game, dan layanan keanggotaan secara modern.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#beranda" class="hover:text-red-400 transition">Beranda</a></li>
                        <li><a href="#tentang" class="hover:text-red-400 transition">Tentang Kami</a></li>
                        <li><a href="#katalog" class="hover:text-red-400 transition">Katalog Buku</a></li>
                        <li><a href="#kategori" class="hover:text-red-400 transition">Kategori</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Hubungi Kami</h4>
                    <ul class="space-y-2 text-sm text-neutral-400">
                        <li>Jl. Pendidikan No. 10, Indonesia</li>
                        <li>Email: perpustakaan@example.com</li>
                        <li>Senin – Sabtu: 08.00 – 17.00 WIB</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-neutral-500">
                <p>&copy; {{ date('Y') }} Nintendo. Seluruh hak cipta dilindungi.</p>

                <!-- Language Indicator Pill (Inspired by reference screenshot) -->
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-neutral-800 border border-neutral-700 text-neutral-200">
                    <span class="inline-block w-3.5 h-2.5 rounded-sm bg-gradient-to-b from-red-600 from-50% to-white to-50%"></span>
                    <span>Indonesian</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
