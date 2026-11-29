<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Anggota') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                       <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Nomor Anggota</label>
                            <input type="text" name="nomor_anggota" class="form-input w-full @error('nomor_anggota') border-red-500 @enderror" value="{{ old('nomor_anggota', $anggota->nomor_anggota) }}">
                            @error('nomor_anggota')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror

                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <label class="block text-gray-700 font-bold mb-2">Nama</label>
                            <input type="text" name="nama" class="form-input w-full @error('nama') border-red-500 @enderror" value="{{ old('nama', $anggota->nama) }}">
                            @error('nama')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                       </div>
                       </div>

                       <div class="grid grid-cols-2 gap-4 mb-6">
                            <label class="block text-gray-700 font-bold mb-2">Email</label>
                            <input type="email" name="email" class="form-input w-full @error('email') border-red-500 @enderror" value="{{ old('email', $anggota->email) }}">
                            @error('email')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <label class="block text-gray-700 font-bold mb-2">No HP</label>
                            <input type="text" name="no_hp" class="form-input w-full @error('no_hp') border-red-500 @enderror" value="{{ old('no_hp', $anggota->no_hp) }}">
                            @error('no_hp')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror

                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Alamat</label>
                            <textarea name="alamat" rows="3" class="w-full border-gray-300 rounded-md shadow-sm @error('alamat') border-red-500 @enderror">{{ old('alamat', $anggota->alamat) }}</textarea>
                            @error('alamat')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Tanggal Pendaftaran</label>
                                <input type="date" name="tanggal_pendaftaran" class="form-input w-full @error('tanggal_pendaftaran') border-red-500 @enderror" value="{{ old('tanggal_pendaftaran', $anggota->tanggal_pendaftaran) }}">
                                @error('tanggal_pendaftaran')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Status</label>
                                <select name="status" class="form-select w-full @error('status') border-red-500 @enderror">
                                    <option value="">Pilih Status</option>
                                    <option value="aktif" {{ old('status', $anggota->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ old('status', $anggota->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                            <a href="{{ route('anggota.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </app-layout>
    