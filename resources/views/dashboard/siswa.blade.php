@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa')
@section('role', 'Siswa')
@section('logout-route', route('siswa.logout'))

@section('content')
    @php
        $siswa = auth()->guard('siswa')->user();
        $pendaftaran = $siswa->pendaftaran;
        $ujianAktif = $siswa->ujian()->where('status_ujian', 'sedang_berjalan')->latest()->first();
        $ujianSelesai = $siswa->ujian()->where('status_ujian', 'selesai')->latest()->first();
        $hasil = $siswa->hasilUjian;
    @endphp

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-2">Selamat datang, {{ $siswa->nama_siswa }}!</h3>
        <p class="text-slate-500">Anda telah terdaftar sebagai peserta PPDB Online.</p>
    </div>

    @if ($pendaftaran)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
            <h4 class="text-md font-semibold text-slate-900 mb-3">Status Pendaftaran PPDB</h4>
            <div class="flex items-center gap-3">
                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                    @if ($pendaftaran->status_verifikasi === 'approved') bg-green-100 text-green-700
                    @elseif ($pendaftaran->status_verifikasi === 'rejected') bg-red-100 text-red-700
                    @else bg-yellow-100 text-yellow-700 @endif">
                    @switch($pendaftaran->status_verifikasi)
                        @case('approved') Diterima @break
                        @case('rejected') Ditolak @break
                        @default Menunggu Verifikasi
                    @endswitch
                </span>
                <span class="text-sm text-slate-500">Tanggal daftar: {{ $pendaftaran->tanggal_daftar }}</span>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
            <h4 class="text-md font-semibold text-slate-900 mb-2">Pendaftaran PPDB</h4>
            <p class="text-sm text-slate-500 mb-4">Anda belum mendaftar PPDB. Silakan lengkapi data diri untuk mendaftar.</p>
            <a href="{{ route('siswa.pendaftaran') }}"
               class="inline-block rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                Daftar PPDB
            </a>
        </div>
    @endif

    @if ($pendaftaran && $pendaftaran->status_verifikasi === 'approved' && !$ujianSelesai)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
            <h4 class="text-md font-semibold text-slate-900 mb-3">Ujian PPDB</h4>
            @if ($ujianAktif)
                <p class="text-sm text-slate-500 mb-4">Anda memiliki ujian yang sedang berlangsung.</p>
                <a href="{{ route('siswa.ujian') }}"
                   class="inline-block rounded-lg bg-yellow-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-700 transition">
                    Lanjutkan Ujian
                </a>
            @else
                <p class="text-sm text-slate-500 mb-4">Silakan mulai ujian untuk mengerjakan soal-soal PPDB.</p>
                <form action="{{ route('siswa.ujian.mulai') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                        Mulai Ujian
                    </button>
                </form>
            @endif
        </div>
    @endif

    @if ($hasil)
        <div class="bg-white rounded-xl shadow-sm border-2
            @if ($hasil->status_kelulusan === 'lulus') border-green-400
            @elseif ($hasil->status_kelulusan === 'tidak_lulus') border-red-400
            @else border-yellow-400 @endif p-8 text-center">
            <div class="mb-4">
                <span class="inline-flex items-center justify-center w-16 h-16 rounded-full text-3xl
                    @if ($hasil->status_kelulusan === 'lulus') bg-green-100
                    @elseif ($hasil->status_kelulusan === 'tidak_lulus') bg-red-100
                    @else bg-yellow-100 @endif">
                    @if ($hasil->status_kelulusan === 'lulus') 🎉
                    @elseif ($hasil->status_kelulusan === 'tidak_lulus') 😢
                    @else ⏳ @endif
                </span>
            </div>
            <h4 class="text-xl font-bold text-slate-900 mb-2">Pengumuman Hasil Ujian</h4>
            <p class="text-sm text-slate-500 mb-6">PPDB ONLINE MA DDI WANIO</p>
            <div class="inline-block text-left bg-slate-50 rounded-xl p-6 mb-6">
                <div class="grid grid-cols-2 gap-x-8 gap-y-3 text-sm">
                    <span class="text-slate-500">Nama</span>
                    <span class="text-slate-900 font-semibold text-right">{{ $siswa->nama_siswa }}</span>
                    <span class="text-slate-500">NIK</span>
                    <span class="text-slate-900 font-semibold text-right">{{ $siswa->NIK }}</span>
                    <span class="text-slate-500">Asal Sekolah</span>
                    <span class="text-slate-900 font-semibold text-right">{{ $siswa->asal_sekolah }}</span>
                    <span class="text-slate-500 border-t border-slate-200 pt-3">Nilai Akhir</span>
                    <span class="text-slate-900 font-bold text-right text-2xl border-t border-slate-200 pt-3
                        @if ($hasil->status_kelulusan === 'lulus') text-green-600
                        @elseif ($hasil->status_kelulusan === 'tidak_lulus') text-red-600
                        @else text-slate-600 @endif">{{ $hasil->nilai_akhir }}</span>
                    <span class="text-slate-500">Status</span>
                    <span class="text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                            @if ($hasil->status_kelulusan === 'lulus') bg-green-100 text-green-700
                            @elseif ($hasil->status_kelulusan === 'tidak_lulus') bg-red-100 text-red-700
                            @else bg-yellow-100 text-yellow-700 @endif">
                            @if ($hasil->status_kelulusan === 'lulus') LULUS
                            @elseif ($hasil->status_kelulusan === 'tidak_lulus') TIDAK LULUS
                            @else MENUNGGU @endif
                        </span>
                    </span>
                </div>
            </div>
            @if ($hasil->status_kelulusan === 'lulus')
                <p class="text-sm text-green-700 font-medium">Selamat! Anda dinyatakan <strong>LULUS</strong> dalam seleksi PPDB Online.</p>
            @elseif ($hasil->status_kelulusan === 'tidak_lulus')
                <p class="text-sm text-red-700 font-medium">Mohon maaf, Anda belum memenuhi syarat kelulusan. Tetap semangat!</p>
            @else
                <p class="text-sm text-yellow-700 font-medium">Nilai Anda sedang diperiksa oleh admin. Silakan cek kembali nanti.</p>
            @endif
        </div>
    @endif
@endSection
