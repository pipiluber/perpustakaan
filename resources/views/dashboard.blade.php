<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight tracking-tight">
                    Dashboard Portal Nintendo
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pusat pengelolaan katalog buku pemandu game, kategori, dan keanggotaan.
                </p>
            </div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Sistem Aktif
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7">

            <!-- Hero Welcome Banner: Solid Split Layout (Crisp BOTW Image, Zero Transparency/Blur) -->
            <div class="overflow-hidden rounded-2xl bg-slate-950 text-white shadow-md border border-slate-800 grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-7 p-7 sm:p-10 flex flex-col justify-center space-y-5">
                    <div class="space-y-2.5">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/15 border border-white/25 text-white text-[11px] font-semibold uppercase tracking-widest">
                            The Legend of Zelda &bull; Nintendo
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                            Selamat Datang di Pustaka Hyrule, {{ Auth::user()->name }}
                        </h3>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            Atur koleksi buku panduan game, kategori konsol Nintendo, dan data anggota dengan rapi dalam satu tempat.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('buku.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-stone-100 text-slate-900 text-sm font-semibold shadow-sm transition">
                            <span>+ Tambah Buku</span>
                        </a>
                        <a href="{{ route('kategori.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600 text-white text-sm font-medium transition">
                            <span>+ Tambah Kategori</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 relative h-60 lg:h-72 bg-slate-900">
                    <img src="{{ asset('images/games/real/botw.jpg') }}"
                         alt="The Legend of Zelda: Breath of the Wild"
                         class="w-full h-full object-cover object-[center_22%]">
                </div>
            </div>

            <!-- 3 Soft, Eye-Friendly Stat Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <a href="{{ route('buku.index') }}"
                   class="group rounded-2xl p-6 bg-white text-slate-800 shadow-sm hover:shadow-md border border-stone-200 hover:border-slate-300 transition flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Buku Pemandu</span>
                        <div class="mt-2 text-3xl font-bold text-slate-900">
                            {{ number_format($stats['buku'] ?? 0) }}
                        </div>
                        <span class="mt-1 inline-block text-xs font-medium text-slate-600 group-hover:text-slate-900 group-hover:underline">Kelola Data Buku &rarr;</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-700 border border-rose-100 flex items-center justify-center group-hover:bg-rose-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </a>

                <a href="{{ route('kategori.index') }}"
                   class="group rounded-2xl p-6 bg-white text-slate-800 shadow-sm hover:shadow-md border border-stone-200 hover:border-slate-300 transition flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori Konsol &amp; Genre</span>
                        <div class="mt-2 text-3xl font-bold text-slate-900">
                            {{ number_format($stats['kategori'] ?? 0) }}
                        </div>
                        <span class="mt-1 inline-block text-xs font-medium text-slate-600 group-hover:text-slate-900 group-hover:underline">Kelola Kategori &rarr;</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center group-hover:bg-slate-200 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                </a>

                <a href="{{ route('anggota.index') }}"
                   class="group rounded-2xl p-6 bg-white text-slate-800 shadow-sm hover:shadow-md border border-stone-200 hover:border-slate-300 transition flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Anggota Terdaftar</span>
                        <div class="mt-2 text-3xl font-bold text-slate-900">
                            {{ number_format($stats['anggota'] ?? 0) }}
                        </div>
                        <span class="mt-1 inline-block text-xs font-medium text-slate-600 group-hover:text-slate-900 group-hover:underline">Kelola Anggota &rarr;</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-700 border border-teal-100 flex items-center justify-center group-hover:bg-teal-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </a>
            </div>

            <!-- Recent Game Guide Books -->
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h4 class="text-base font-bold text-slate-800">Koleksi Pemandu Game Terbaru</h4>
                        <p class="text-xs text-slate-500">Daftar buku panduan yang baru ditambahkan ke katalog</p>
                    </div>
                    <a href="{{ route('buku.index') }}" class="text-xs font-semibold text-slate-700 hover:text-slate-950 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                @if (isset($recentBukus) && $recentBukus->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 p-6">
                        @foreach ($recentBukus as $buku)
                            @php
                                $judulLower = strtolower($buku->judul);
                                if (\Illuminate\Support\Str::contains($judulLower, ['zelda', 'breath', 'hyrule', 'tears'])) {
                                    $coverUrl = asset('images/games/real/botw.jpg');
                                } elseif (\Illuminate\Support\Str::contains($judulLower, ['smash', 'bros'])) {
                                    $coverUrl = asset('images/games/real/ssbu.jpg');
                                } elseif (\Illuminate\Support\Str::contains($judulLower, ['kart'])) {
                                    $coverUrl = asset('images/games/real/mk8.jpg');
                                } elseif (\Illuminate\Support\Str::contains($judulLower, ['mario', 'odyssey', 'oddssey'])) {
                                    $coverUrl = asset('images/games/real/odyssey.jpg');
                                } else {
                                    $coverUrl = asset('images/games/real/mk8.jpg');
                                }
                            @endphp
                            <div class="group rounded-xl border border-stone-200 overflow-hidden bg-stone-50/70 hover:bg-white hover:border-slate-300 hover:shadow-md transition">
                                <div class="h-40 overflow-hidden bg-slate-800 relative">
                                    <img src="{{ $coverUrl }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded bg-slate-900/80 backdrop-blur-sm text-white text-[11px] font-medium">
                                        {{ $buku->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h5 class="text-sm font-bold text-slate-800 line-clamp-1">{{ $buku->judul }}</h5>
                                    <p class="text-xs text-slate-500 mt-1">{{ $buku->penulis }}</p>
                                    <div class="mt-3 flex items-center justify-between text-xs pt-2 border-t border-stone-200/70">
                                        <span class="font-medium text-slate-600">
                                            Stok: {{ number_format($buku->stok) }}
                                        </span>
                                        <a href="{{ route('buku.edit', $buku) }}" class="font-semibold text-slate-700 hover:text-slate-950 hover:underline">
                                            Edit &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-sm text-slate-500">
                        Belum ada buku di katalog. <a href="{{ route('buku.create') }}" class="font-semibold text-slate-800 hover:underline">Tambah buku pertama</a>.
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
