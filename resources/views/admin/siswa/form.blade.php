@extends('layouts.dashboard')

@section('title', 'Edit Data Siswa')
@section('role', 'Admin')
@section('logout-route', route('admin.logout'))

@section('content')
    <a href="{{ route('admin.siswa.index') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Data Siswa</a>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-3xl">
        <h3 class="text-xl font-bold text-slate-900 mb-6">Edit Data Siswa</h3>

        <form action="{{ route('admin.siswa.update', $siswa->id_siswa) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="NIK" class="block text-sm font-medium text-slate-700 mb-1">NIK</label>
                    <input type="text" name="NIK" id="NIK" value="{{ old('NIK', $siswa->NIK) }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required maxlength="16">
                    @error('NIK') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="nama_siswa" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                    @error('nama_siswa') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $siswa->email) }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="asal_sekolah" class="block text-sm font-medium text-slate-700 mb-1">Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" id="asal_sekolah" value="{{ old('asal_sekolah', $siswa->asal_sekolah) }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                    @error('asal_sekolah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2"
                          class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                          required>{{ old('alamat', $siswa->alamat) }}</textarea>
                @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <fieldset class="border border-slate-200 rounded-lg p-4 space-y-3">
                <legend class="text-sm font-semibold text-slate-700 px-1">Data Orang Tua</legend>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="data_orangtua_nama_ayah" class="block text-sm font-medium text-slate-700 mb-1">Nama Ayah</label>
                        <input type="text" name="data_orangtua[nama_ayah]" id="data_orangtua_nama_ayah"
                               value="{{ old('data_orangtua.nama_ayah', $siswa->data_orangtua['nama_ayah'] ?? '') }}"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               required>
                        @error('data_orangtua.nama_ayah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="data_orangtua_nama_ibu" class="block text-sm font-medium text-slate-700 mb-1">Nama Ibu</label>
                        <input type="text" name="data_orangtua[nama_ibu]" id="data_orangtua_nama_ibu"
                               value="{{ old('data_orangtua.nama_ibu', $siswa->data_orangtua['nama_ibu'] ?? '') }}"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               required>
                        @error('data_orangtua.nama_ibu') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="data_orangtua_pekerjaan_ayah" class="block text-sm font-medium text-slate-700 mb-1">Pekerjaan Ayah</label>
                        <input type="text" name="data_orangtua[pekerjaan_ayah]" id="data_orangtua_pekerjaan_ayah"
                               value="{{ old('data_orangtua.pekerjaan_ayah', $siswa->data_orangtua['pekerjaan_ayah'] ?? '') }}"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               required>
                        @error('data_orangtua.pekerjaan_ayah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="data_orangtua_pekerjaan_ibu" class="block text-sm font-medium text-slate-700 mb-1">Pekerjaan Ibu</label>
                        <input type="text" name="data_orangtua[pekerjaan_ibu]" id="data_orangtua_pekerjaan_ibu"
                               value="{{ old('data_orangtua.pekerjaan_ibu', $siswa->data_orangtua['pekerjaan_ibu'] ?? '') }}"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               required>
                        @error('data_orangtua.pekerjaan_ibu') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="data_orangtua_no_telepon" class="block text-sm font-medium text-slate-700 mb-1">No. Telepon</label>
                    <input type="text" name="data_orangtua[no_telepon]" id="data_orangtua_no_telepon"
                           value="{{ old('data_orangtua.no_telepon', $siswa->data_orangtua['no_telepon'] ?? '') }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                    @error('data_orangtua.no_telepon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            <fieldset class="border border-slate-200 rounded-lg p-4 space-y-3">
                <legend class="text-sm font-semibold text-slate-700 px-1">Ubah Password <span class="font-normal text-slate-400">(kosongkan jika tidak diubah)</span></legend>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                        <input type="password" name="password" id="password"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               minlength="8">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </fieldset>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.siswa.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
