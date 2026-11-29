<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Anggota') }}
            <a href="{{ route('anggota.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Tambah Anggota

            </a>
            </div>
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">
                    {{ session('success') }}</span>
            </div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('anggota.index') }}">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <input type="text" name="search" placeholder="Cari anggota..." class="border rounded py-2 px-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Cari</button>
                    </div>
                </form>
                <div class="p-6 bg-white border-b border-gray-200">
                    <table class="table-auto w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">No anggota</th>
                                <th class="px-4 py-2">Nama Lengkap</th>
                                <th class="px-4 py-2">Kontak</th>
                                <th class="px-4 py-2">tgl daftar</th>
                                <th class="px-4 py-2">Status</th>
                                <th class="px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($anggota as $anggta)
                            <tr>
                                <td class="border px-4 py-2">{{ $anggta->nomor_anggota }}</td>
                                <td class="border px-4 py-2">{{ $anggta->nama }}</td>
                                <td class="border px-4 py-2">{{ $anggta->email }}</td>
                                <td class="border px-4 py-2">{{ $anggta->tanggal_daftar->format('d-M-Y') }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded-text-xs font-bold {{ $anggta->status == 'aktif' ? 'bg-green-100 text-green -800' : 'bg-red-100 text-red -800' }}">
                                        {{ ucfirst($anggta->status) }}
                                    </span>
                                </td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('anggtas.edit', $anggta->id) }}" class="text indigo -600 hover:underline text-sm">Edit</a>

                                    <form action="{{ route('anggtas.destroy', $anggta->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus anggota ini?')" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="border px-4 py-2 text-center">Tidak ada anggota ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $anggota->links() }}
                </div>
            </div>
        </div>


</x-app-layout>