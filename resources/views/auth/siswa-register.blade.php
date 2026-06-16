@extends('layouts.auth')

@section('title', 'Register Siswa')
@section('subtitle', 'Daftar akun siswa baru')

@section('content')
    <form action="{{ route('siswa.register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="NIK" class="block text-sm font-medium text-slate-700 mb-1">NIK</label>
            <input type="text" name="NIK" id="NIK" value="{{ old('NIK') }}"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required maxlength="16">
        </div>

        <div>
            <label for="nama_siswa" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa') }}"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required>
        </div>

        <div>
            <label for="asal_sekolah" class="block text-sm font-medium text-slate-700 mb-1">Asal Sekolah</label>
            <input type="text" name="asal_sekolah" id="asal_sekolah" value="{{ old('asal_sekolah') }}"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required>
        </div>

        <div>
            <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
            <textarea name="alamat" id="alamat" rows="2"
                      class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                      required>{{ old('alamat') }}</textarea>
        </div>

        <fieldset class="border border-slate-200 rounded-lg p-4 space-y-3">
            <legend class="text-sm font-semibold text-slate-700 px-1">Data Orang Tua</legend>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="data_orangtua_nama_ayah" class="block text-sm font-medium text-slate-700 mb-1">Nama Ayah</label>
                    <input type="text" name="data_orangtua[nama_ayah]" id="data_orangtua_nama_ayah" value="{{ old('data_orangtua.nama_ayah') }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
                <div>
                    <label for="data_orangtua_nama_ibu" class="block text-sm font-medium text-slate-700 mb-1">Nama Ibu</label>
                    <input type="text" name="data_orangtua[nama_ibu]" id="data_orangtua_nama_ibu" value="{{ old('data_orangtua.nama_ibu') }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
                <div>
                    <label for="data_orangtua_pekerjaan_ayah" class="block text-sm font-medium text-slate-700 mb-1">Pekerjaan Ayah</label>
                    <input type="text" name="data_orangtua[pekerjaan_ayah]" id="data_orangtua_pekerjaan_ayah" value="{{ old('data_orangtua.pekerjaan_ayah') }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
                <div>
                    <label for="data_orangtua_pekerjaan_ibu" class="block text-sm font-medium text-slate-700 mb-1">Pekerjaan Ibu</label>
                    <input type="text" name="data_orangtua[pekerjaan_ibu]" id="data_orangtua_pekerjaan_ibu" value="{{ old('data_orangtua.pekerjaan_ibu') }}"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                </div>
            </div>

            <div>
                <label for="data_orangtua_no_telepon" class="block text-sm font-medium text-slate-700 mb-1">No. Telepon</label>
                <input type="text" name="data_orangtua[no_telepon]" id="data_orangtua_no_telepon" value="{{ old('data_orangtua.no_telepon') }}"
                       class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                       required>
            </div>
        </fieldset>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" id="password"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required minlength="8">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                   required>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                Sudah punya akun?
            </a>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            Daftar
        </button>
    </form>
@endsection
