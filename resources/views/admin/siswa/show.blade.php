@extends('layouts.dashboard')

@section('title', 'Detail Siswa')
@section('role', 'Admin')
@section('logout-route', route('admin.logout'))

@section('content')
    <a href="{{ route('admin.siswa.index') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Data Siswa</a>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-3xl">
        <h3 class="text-xl font-bold text-slate-900 mb-6">Detail Siswa</h3>

        <dl class="grid grid-cols-2 gap-x-8 gap-y-4 text-sm">
            <div>
                <dt class="text-slate-500">NIK</dt>
                <dd class="text-slate-900 font-semibold mt-0.5 font-mono">{{ $siswa->NIK }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Nama Lengkap</dt>
                <dd class="text-slate-900 font-semibold mt-0.5">{{ $siswa->nama_siswa }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Email</dt>
                <dd class="text-slate-900 mt-0.5">{{ $siswa->email }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Asal Sekolah</dt>
                <dd class="text-slate-900 mt-0.5">{{ $siswa->asal_sekolah }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-slate-500">Alamat</dt>
                <dd class="text-slate-900 mt-0.5">{{ $siswa->alamat }}</dd>
            </div>
        </dl>

        <fieldset class="border border-slate-200 rounded-lg p-4 mt-6">
            <legend class="text-sm font-semibold text-slate-700 px-1">Data Orang Tua</legend>
            <dl class="grid grid-cols-2 gap-x-8 gap-y-3 text-sm mt-2">
                <div>
                    <dt class="text-slate-500">Nama Ayah</dt>
                    <dd class="text-slate-900 font-medium mt-0.5">{{ $siswa->data_orangtua['nama_ayah'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nama Ibu</dt>
                    <dd class="text-slate-900 font-medium mt-0.5">{{ $siswa->data_orangtua['nama_ibu'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Pekerjaan Ayah</dt>
                    <dd class="text-slate-900 mt-0.5">{{ $siswa->data_orangtua['pekerjaan_ayah'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Pekerjaan Ibu</dt>
                    <dd class="text-slate-900 mt-0.5">{{ $siswa->data_orangtua['pekerjaan_ibu'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">No. Telepon</dt>
                    <dd class="text-slate-900 mt-0.5">{{ $siswa->data_orangtua['no_telepon'] ?? '-' }}</dd>
                </div>
            </dl>
        </fieldset>

        @if ($siswa->pendaftaran)
            <fieldset class="border border-slate-200 rounded-lg p-4 mt-4">
                <legend class="text-sm font-semibold text-slate-700 px-1">Status Pendaftaran</legend>
                <dl class="grid grid-cols-2 gap-x-8 gap-y-3 text-sm mt-2">
                    <div>
                        <dt class="text-slate-500">Tanggal Daftar</dt>
                        <dd class="text-slate-900 mt-0.5">{{ $siswa->pendaftaran->tanggal_daftar }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Status Verifikasi</dt>
                        <dd class="mt-0.5">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                @if ($siswa->pendaftaran->status_verifikasi === 'approved') bg-green-100 text-green-700
                                @elseif ($siswa->pendaftaran->status_verifikasi === 'rejected') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-700 @endif">
                                {{ $siswa->pendaftaran->status_verifikasi }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </fieldset>
        @endif

        @if ($siswa->hasilUjian)
            <fieldset class="border border-slate-200 rounded-lg p-4 mt-4">
                <legend class="text-sm font-semibold text-slate-700 px-1">Hasil Ujian</legend>
                <dl class="grid grid-cols-2 gap-x-8 gap-y-3 text-sm mt-2">
                    <div>
                        <dt class="text-slate-500">Nilai Akhir</dt>
                        <dd class="text-slate-900 font-bold mt-0.5">{{ $siswa->hasilUjian->nilai_akhir }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Status Kelulusan</dt>
                        <dd class="mt-0.5">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                @if ($siswa->hasilUjian->status_kelulusan === 'lulus') bg-green-100 text-green-700
                                @elseif ($siswa->hasilUjian->status_kelulusan === 'tidak_lulus') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-700 @endif">
                                {{ $siswa->hasilUjian->status_kelulusan }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </fieldset>
        @endif

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-slate-200">
            <a href="{{ route('admin.siswa.edit', $siswa->id_siswa) }}"
               class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                Edit Data
            </a>
        </div>
    </div>
@endsection
