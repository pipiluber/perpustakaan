<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight tracking-tight">
                    {{ __('Data Buku') }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola koleksi buku pemandu game Nintendo, kode buku, kategori konsol, dan stok.
                </p>
            </div>
            <a href="{{ route('buku.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold shadow-sm transition self-start sm:self-auto">
                <span>+ Tambah Buku</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-xl bg-emerald-50/95 backdrop-blur-sm border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium shadow-sm" role="alert">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Light Frosted Glass Info Card (No Dark Blue Background) -->
            <div class="relative overflow-hidden rounded-2xl bg-white/75 backdrop-blur-md text-slate-800 shadow-sm border border-white/80">
                <div class="relative z-10 p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1 max-w-2xl">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-stone-100 border border-stone-200 text-slate-600 text-[11px] font-semibold uppercase tracking-wider">
                            Katalog Pemandu Game
                        </span>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">
                            Total {{ $bukus->total() }} Judul Buku Terdaftar
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600">
                            Pantau ketersediaan stok, kode referensi, penulis, serta kategori konsol dari setiap buku panduan game.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Subtle Translucent Table Card -->
            <div class="bg-white/85 backdrop-blur-md rounded-2xl border border-white/70 shadow-sm overflow-hidden"
                 x-data="{
                     search: @js($search ?? ''),
                     matchesRow(kode, judul, kategori, penulis) {
                         const q = this.search.trim().toLowerCase();
                         if (!q) return true;
                         return kode.toLowerCase().includes(q)
                             || judul.toLowerCase().includes(q)
                             || kategori.toLowerCase().includes(q)
                             || penulis.toLowerCase().includes(q);
                     }
                 }">
                <div class="px-6 py-4 border-b border-stone-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Daftar Buku</h4>
                        <span class="text-xs text-slate-500">Menampilkan {{ $bukus->count() }} dari {{ $bukus->total() }} data</span>
                    </div>

                    <!-- Search Form -->
                    <form method="GET" action="{{ route('buku.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text"
                                   name="q"
                                   x-model="search"
                                   placeholder="Cari judul, kode, penulis, konsol..."
                                   class="w-full pl-9 pr-8 py-2 rounded-xl border border-stone-200 bg-white/90 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:border-slate-400 focus:ring-1 focus:ring-slate-300 transition outline-none" />
                            <button type="button"
                                    x-show="search.length > 0"
                                    @click="search = ''; @if(!empty($search)) window.location.href = '{{ route('buku.index') }}'; @endif"
                                    style="display: none;"
                                    title="Hapus pencarian"
                                    class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <button type="submit"
                                class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition shrink-0">
                            Cari
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200/70">
                        <thead class="bg-stone-50/80">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                                <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode</th>
                                <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Judul Buku</th>
                                <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori</th>
                                <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Penulis</th>
                                <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tahun</th>
                                <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok</th>
                                <th scope="col" class="px-5 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-transparent divide-y divide-stone-200/60">
                            @forelse ($bukus as $index => $buku)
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
                                    $katNama = $buku->kategori->nama_kategori ?? 'Umum';
                                @endphp
                                <tr x-show="matchesRow(@js($buku->kode_buku), @js($buku->judul), @js($katNama), @js($buku->penulis))"
                                    x-transition.opacity.duration.150ms
                                    class="hover:bg-white/60 transition">
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-slate-500">
                                        {{ $bukus->firstItem() + $index }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded bg-stone-100 text-slate-700 border border-stone-200 text-xs font-mono font-semibold">
                                            {{ $buku->kode_buku }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3 min-w-[220px]">
                                            <img src="{{ $coverUrl }}" alt="{{ $buku->judul }}" class="w-10 h-12 rounded-lg object-cover border border-stone-200 shrink-0 shadow-sm">
                                            <span class="text-sm font-semibold text-slate-800 leading-snug">{{ $buku->judul }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium border border-slate-200">
                                            {{ $katNama }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-slate-700">
                                        {{ $buku->penulis }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-slate-600">
                                        {{ $buku->tahun_terbit }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $buku->stok > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                            {{ number_format($buku->stok) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-right text-sm">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a href="{{ route('buku.edit', $buku->id) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-200 transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold border border-rose-200 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">
                                        @if (!empty($search))
                                            Buku "<strong>{{ $search }}</strong>" tidak ditemukan.
                                            <a href="{{ route('buku.index') }}" class="font-semibold text-slate-800 hover:underline ml-1">Tampilkan semua</a>.
                                        @else
                                            Belum ada data buku. <a href="{{ route('buku.create') }}" class="font-semibold text-slate-800 hover:underline">Tambah buku pertama</a>.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                            @if ($bukus->count() > 0)
                                @php
                                    $searchableRows = $bukus->map(fn($b) => [
                                        'kode' => $b->kode_buku,
                                        'judul' => $b->judul,
                                        'kategori' => $b->kategori->nama_kategori ?? 'Umum',
                                        'penulis' => $b->penulis,
                                    ])->values();
                                @endphp
                                <tr x-show="{{ json_encode($searchableRows) }}.filter(r => matchesRow(r.kode, r.judul, r.kategori, r.penulis)).length === 0" style="display: none;">
                                    <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">
                                        Buku "<span class="font-semibold text-slate-700" x-text="search"></span>" tidak ditemukan pada halaman ini.
                                        <button type="button" @click="search = ''" class="font-semibold text-slate-800 hover:underline ml-1">Reset</button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if ($bukus->hasPages())
                    <div class="px-6 py-4 border-t border-stone-200/70 bg-stone-50/60">
                        {{ $bukus->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
