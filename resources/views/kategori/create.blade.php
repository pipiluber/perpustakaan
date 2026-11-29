<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight tracking-tight">
                    {{ __('Tambah Kategori') }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tambahkan kategori konsol Nintendo baru ke dalam direktori pustaka.
                </p>
            </div>
            <a href="{{ route('kategori.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition self-start sm:self-auto">
                <span>&larr;</span>
                <span>Kembali ke Daftar Kategori</span>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md rounded-2xl border border-white/70 shadow-xl overflow-hidden">
                <!-- Card Header -->
                <div class="px-6 py-5 border-b border-stone-200/70 bg-white/50 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-800 text-white flex items-center justify-center shadow-sm shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Form Kategori Baru</h3>
                        <p class="text-xs text-slate-500">Pastikan nama konsol belum terdaftar sebelumnya.</p>
                    </div>
                </div>

                <!-- Form Body -->
                <form action="{{ route('kategori.store') }}" method="POST" class="p-6 sm:p-7 space-y-6">
                    @csrf

                    <div>
                        <label for="nama_kategori" class="block text-sm font-semibold text-slate-700 mb-2">
                            Nama Kategori
                        </label>
                        <input type="text"
                               name="nama_kategori"
                               id="nama_kategori"
                               value="{{ old('nama_kategori') }}"
                               placeholder="Contoh: Nintendo Switch 2, Game Boy Micro"
                               required
                               autofocus
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 bg-white/90 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:border-slate-600 focus:ring-1 focus:ring-slate-400 transition outline-none" />
                        @error('nama_kategori')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-stone-200/70 flex items-center justify-end gap-3">
                        <a href="{{ route('kategori.index') }}"
                           class="px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-slate-700 text-sm font-semibold border border-stone-200 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold shadow-sm transition">
                            Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
