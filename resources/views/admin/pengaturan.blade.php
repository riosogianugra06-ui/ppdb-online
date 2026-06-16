@extends('layouts.dashboard')

@section('title', 'Pengaturan')
@section('role', 'Admin')
@section('logout-route', route('admin.logout'))

@section('content')
    <a href="{{ route('admin.dashboard') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Dashboard</a>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-6">Pengaturan Ujian</h3>

            <form action="{{ route('admin.pengaturan.update') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="durasi_ujian" class="block text-sm font-medium text-slate-700 mb-1">Durasi Ujian (menit)</label>
                    <input type="number" name="durasi_ujian" id="durasi_ujian" value="{{ old('durasi_ujian', $durasi) }}"
                           min="1" max="480"
                           class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                           required>
                    <p class="text-xs text-slate-400 mt-1">Minimal 1 menit, maksimal 480 menit (8 jam)</p>
                    @error('durasi_ujian') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-slate-200 pt-5">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="registrasi_dibuka" value="0">
                        <input type="checkbox" name="registrasi_dibuka" value="1"
                               {{ old('registrasi_dibuka', $registrasiDibuka) === '1' ? 'checked' : '' }}
                               class="w-5 h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <div>
                            <span class="text-sm font-medium text-slate-700">Buka Pendaftaran</span>
                            <p class="text-xs text-slate-400">Nonaktifkan untuk menutup registrasi siswa baru</p>
                        </div>
                    </label>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
