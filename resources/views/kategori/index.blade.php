<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight tracking-tight">
                    {{ __('Kategori Buku') }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola daftar kategori konsol dan genre buku pemandu game Nintendo.
                </p>
            </div>
            <a href="{{ route('kategori.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold shadow-sm transition self-start sm:self-auto">
                <span>+ Tambah Kategori</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between shadow-sm" role="alert">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Solid Banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-800 via-slate-800 to-slate-700 text-white shadow-sm border border-slate-700">
                <img src="{{ asset('images/games/mario-guide.jpg') }}"
                     alt="Kategori Game Nintendo"
                     class="absolute inset-0 w-full h-full object-cover opacity-20">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-800/85 to-slate-800/60"></div>

                <div class="relative z-10 p-6 sm:p-7">
                    <div class="space-y-1 max-w-2xl">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 text-slate-100 text-[11px] font-semibold uppercase tracking-wider">
                            Direktori Konsol Nintendo
                        </span>
                        <h3 class="text-lg sm:text-xl font-bold text-white">
                            Total {{ $kategoris->total() }} Kategori Terdaftar
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-200">
                            Setiap kategori mengelompokkan koleksi buku pemandu game berdasarkan konsol Nintendo agar mudah dicari di halaman portal.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Solid Table Card with Eye-Friendly Search -->
            <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden"
                 x-data="{
                     search: @js($search ?? ''),
                     matchesRow(nama) {
                         const q = this.search.trim().toLowerCase();
                         return !q || nama.toLowerCase().includes(q);
                     }
                 }">
                <div class="px-6 py-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Daftar Kategori</h4>
                        <span class="text-xs text-slate-500">Menampilkan {{ $kategoris->count() }} dari {{ $kategoris->total() }} data</span>
                    </div>

                    <!-- Search Form (Instant Filter + Server Search on Enter) -->
                    <form method="GET" action="{{ route('kategori.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text"
                                   name="q"
                                   x-model="search"
                                   placeholder="Cari nama kategori..."
                                   class="w-full pl-9 pr-8 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:border-slate-400 focus:ring-1 focus:ring-slate-300 transition outline-none" />
                            <button type="button"
                                    x-show="search.length > 0"
                                    @click="search = ''; @if(!empty($search)) window.location.href = '{{ route('kategori.index') }}'; @endif"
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
                    <table class="min-w-full divide-y divide-stone-200">
                        <thead class="bg-stone-50">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider w-20">No</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Kategori</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jumlah Buku</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-stone-100">
                            @forelse ($kategoris as $index => $kat)
                                <tr x-show="matchesRow(@js($kat->nama_kategori))"
                                    x-transition.opacity.duration.150ms
                                    class="hover:bg-stone-50/80 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                        {{ $kategoris->firstItem() + $index }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center text-xs font-bold">
                                                {{ strtoupper(substr($kat->nama_kategori, 0, 1)) }}
                                            </span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $kat->nama_kategori }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium border border-slate-200">
                                            {{ $kat->bukus_count }} judul
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                                        <a href="{{ route('kategori.edit', $kat->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-200 transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold border border-rose-200 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                        @if (!empty($search))
                                            Kategori "<strong>{{ $search }}</strong>" tidak ditemukan.
                                            <a href="{{ route('kategori.index') }}" class="font-semibold text-slate-800 hover:underline ml-1">Tampilkan semua</a>.
                                        @else
                                            Belum ada kategori. <a href="{{ route('kategori.create') }}" class="font-semibold text-slate-800 hover:underline">Tambah kategori pertama</a>.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                            @if ($kategoris->count() > 0)
                                @php
                                    $kategoriNames = $kategoris->pluck('nama_kategori')->values();
                                @endphp
                                <tr x-show="{{ json_encode($kategoriNames) }}.filter(n => matchesRow(n)).length === 0" style="display: none;">
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                        Kategori "<span class="font-semibold text-slate-700" x-text="search"></span>" tidak ditemukan pada halaman ini.
                                        <button type="button" @click="search = ''" class="font-semibold text-slate-800 hover:underline ml-1">Reset</button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if ($kategoris->hasPages())
                    <div class="px-6 py-4 border-t border-stone-100 bg-stone-50/50">
                        {{ $kategoris->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
