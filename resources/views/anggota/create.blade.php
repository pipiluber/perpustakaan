<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}

        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('anggota.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 font-bold mb-2">Nama:</label>
                            <input type="text" name="nama" id="nama" class="form-input w-full @error('nama') border-red-500 @enderror" value="{{ old('nama') }}">
                            @error('nama')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">Alamat:</label>
                            <input type="text" name="alamat" id="alamat" class="form-input w-full @error('alamat') border-red-500 @enderror" value="{{ old('alamat') }}">
                            @error('alamat')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-gray-700 font-bold mb-2">Email:</label>
                            <input type="email" name="email" id="email" class="form-input w-full @error('email') border-red-500 @enderror" value="{{ old('email') }}">
                            @error('email')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <div class="mb-4">
                                <label for="no_hp" class="block text-gray-700 font-bold mb-2">No HP:</label>
                                <input type="text" name="no_hp" id="no_hp" class="form-input w-full @error('no_hp') border-red-500 @enderror" value="{{ old('no_hp') }}">
                                @error('no_hp')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">domisili</label>
                                <textarea name="alamat" rows="3" class="w-full border-gray-300 rounded-md shadow-sm @error('alamat') border-red-500 @enderror">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2">Tanggal pendaftaran</label>
                                    <input type="date" name="tanggal_pendaftaran" class="form-input w-full @error('tanggal_pendaftaran') border-red-500 @enderror" value="{{ old('tanggal_pendaftaran') }}">
                                    @error('tanggal_pendaftaran')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-bold mb-2"> status keanggotaan</label>
                                    <select name="status" class="form-input w-full @error('status') border-red-500 @enderror" value="{{ old('status') }}">
                                        <option value="">Pilih Status</option>
                                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                    @error('status')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end space-x-2">
                                <a href="{{ route('anggota.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                            </div>
                    </form>

                </div>
            </div>
        </div>
</x-app-layout>