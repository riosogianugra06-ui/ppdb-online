@extends('layouts.auth')

@section('title', 'Pendaftaran PPDB')
@section('subtitle', 'Lengkapi data diri untuk mendaftar')

@section('content')
    <a href="{{ route('siswa.dashboard') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Dashboard</a>

    <form action="{{ route('siswa.pendaftaran') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="NIK" class="block text-sm font-medium text-slate-700 mb-1">NIK</label>
            <input type="text" name="NIK" id="NIK" value="{{ old('NIK', $siswa->NIK) }}"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required maxlength="16">
        </div>

        <div>
            <label for="nama_siswa" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required>
        </div>

        <div>
            <label for="asal_sekolah" class="block text-sm font-medium text-slate-700 mb-1">Asal Sekolah</label>
            <input type="text" name="asal_sekolah" id="asal_sekolah" value="{{ old('asal_sekolah', $siswa->asal_sekolah) }}"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required>
        </div>

        <div>
            <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
            <textarea name="alamat" id="alamat" rows="2"
                      class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                      required>{{ old('alamat', $siswa->alamat) }}</textarea>
        </div>

        <fieldset class="border border-slate-200 rounded-lg p-4 space-y-3">
            <legend class="text-sm font-semibold text-slate-700 px-1">Data Orang Tua</legend>

            @php
                $ortu = old('data_orangtua', $siswa->data_orangtua ?? []);
            @endphp

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="data_orangtua_nama_ayah" class="block text-sm font-medium text-slate-700 mb-1">Nama Ayah</label>
                    <input type="text" name="data_orangtua[nama_ayah]" id="data_orangtua_nama_ayah" value="{{ $ortu['nama_ayah'] ?? '' }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
                <div>
                    <label for="data_orangtua_nama_ibu" class="block text-sm font-medium text-slate-700 mb-1">Nama Ibu</label>
                    <input type="text" name="data_orangtua[nama_ibu]" id="data_orangtua_nama_ibu" value="{{ $ortu['nama_ibu'] ?? '' }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
                <div>
                    <label for="data_orangtua_pekerjaan_ayah" class="block text-sm font-medium text-slate-700 mb-1">Pekerjaan Ayah</label>
                    <input type="text" name="data_orangtua[pekerjaan_ayah]" id="data_orangtua_pekerjaan_ayah" value="{{ $ortu['pekerjaan_ayah'] ?? '' }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
                <div>
                    <label for="data_orangtua_pekerjaan_ibu" class="block text-sm font-medium text-slate-700 mb-1">Pekerjaan Ibu</label>
                    <input type="text" name="data_orangtua[pekerjaan_ibu]" id="data_orangtua_pekerjaan_ibu" value="{{ $ortu['pekerjaan_ibu'] ?? '' }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
            </div>

            <div>
                <label for="data_orangtua_no_telepon" class="block text-sm font-medium text-slate-700 mb-1">No. Telepon</label>
                <input type="text" name="data_orangtua[no_telepon]" id="data_orangtua_no_telepon" value="{{ $ortu['no_telepon'] ?? '' }}"
                       class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                       required>
            </div>
        </fieldset>

        <button type="submit"
                class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            Daftar PPDB
        </button>
    </form>
@endSection
