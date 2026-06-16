@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('role', 'Admin')
@section('logout-route', route('admin.logout'))

@section('content')
    <div class="flex gap-2 mb-6">
        <a href="{{ route('admin.verifikasi') }}" class="rounded-lg bg-white border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">Verifikasi</a>
        <a href="{{ route('admin.soal.index') }}" class="rounded-lg bg-white border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">Kelola Soal</a>
        <a href="{{ route('admin.ranking') }}" class="rounded-lg bg-white border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">Ranking</a>
        <a href="{{ route('admin.pengaturan') }}" class="rounded-lg bg-white border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">Pengaturan</a>
        <a href="{{ route('admin.siswa.index') }}" class="rounded-lg bg-white border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">Data Siswa</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500 font-medium">Total Pendaftar</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalPendaftaran }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500 font-medium">Tervalidasi</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $totalTervalidasi }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500 font-medium">Total Siswa</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalSiswa }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500 font-medium">Rata-rata Nilai</p>
            <p class="text-3xl font-bold {{ $rataNilai && $rataNilai >= 70 ? 'text-green-600' : 'text-slate-900' }} mt-1">
                {{ $rataNilai ? number_format($rataNilai, 2) : '-' }}
            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500 font-medium">Ujian Dilaksanakan</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalUjian }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900">Pendaftaran Terbaru</h3>
                <a href="{{ route('admin.verifikasi') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua
                </a>
            </div>
            @if ($pendaftaranTerbaru->isEmpty())
                <p class="text-sm text-slate-500">Belum ada pendaftaran.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-left text-slate-500">
                                <th class="pb-2 pr-4 font-medium">Nama</th>
                                <th class="pb-2 pr-4 font-medium">Tanggal</th>
                                <th class="pb-2 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendaftaranTerbaru as $p)
                                <tr class="border-b border-slate-100">
                                    <td class="py-2 pr-4 text-slate-900">{{ $p->siswa->nama_siswa }}</td>
                                    <td class="py-2 pr-4 text-slate-600">{{ $p->tanggal_daftar }}</td>
                                    <td class="py-2">
                                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                            @if ($p->status_verifikasi === 'approved') bg-green-100 text-green-700
                                            @elseif ($p->status_verifikasi === 'rejected') bg-red-100 text-red-700
                                            @else bg-yellow-100 text-yellow-700 @endif">
                                            {{ $p->status_verifikasi }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900">Peringkat Teratas</h3>
                <a href="{{ route('admin.ranking') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua
                </a>
            </div>
            @if ($peringkat->isEmpty())
                <p class="text-sm text-slate-500">Belum ada hasil ujian.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-left text-slate-500">
                                <th class="pb-2 pr-4 font-medium">Peringkat</th>
                                <th class="pb-2 pr-4 font-medium">Nama</th>
                                <th class="pb-2 font-medium">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peringkat as $index => $h)
                                <tr class="border-b border-slate-100">
                                    <td class="py-2 pr-4">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold
                                            @if ($index === 0) bg-yellow-400 text-white
                                            @elseif ($index === 1) bg-gray-300 text-white
                                            @elseif ($index === 2) bg-amber-600 text-white
                                            @else bg-slate-100 text-slate-600 @endif">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td class="py-2 pr-4 text-slate-900">{{ $h->siswa->nama_siswa }}</td>
                                    <td class="py-2">
                                        <span class="font-semibold {{ $h->status_kelulusan === 'lulus' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $h->nilai_akhir }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endSection
