@extends('layouts.dashboard')

@section('title', 'Verifikasi Pendaftaran')
@section('role', 'Admin')
@section('logout-route', route('admin.logout'))

@section('content')
    <a href="{{ route('admin.dashboard') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Dashboard</a>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-slate-900">Verifikasi Pendaftaran</h3>
            <span class="text-sm text-slate-500">Total: {{ $pendaftaran->count() }}</span>
        </div>

        @if ($pendaftaran->isEmpty())
            <p class="text-sm text-slate-500">Belum ada pendaftaran.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-slate-500">
                            <th class="pb-3 pr-4 font-medium">No</th>
                            <th class="pb-3 pr-4 font-medium">NIS/NIK</th>
                            <th class="pb-3 pr-4 font-medium">Nama</th>
                            <th class="pb-3 pr-4 font-medium">Asal Sekolah</th>
                            <th class="pb-3 pr-4 font-medium">Tanggal Daftar</th>
                            <th class="pb-3 pr-4 font-medium">Status</th>
                            <th class="pb-3 font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftaran as $index => $p)
                            <tr class="border-b border-slate-100">
                                <td class="py-3 pr-4 text-slate-600">{{ $index + 1 }}</td>
                                <td class="py-3 pr-4 text-slate-900">{{ $p->siswa->NIK }}</td>
                                <td class="py-3 pr-4 text-slate-900">{{ $p->siswa->nama_siswa }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $p->siswa->asal_sekolah }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $p->tanggal_daftar }}</td>
                                <td class="py-3 pr-4">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                        @if ($p->status_verifikasi === 'approved') bg-green-100 text-green-700
                                        @elseif ($p->status_verifikasi === 'rejected') bg-red-100 text-red-700
                                        @else bg-yellow-100 text-yellow-700 @endif">
                                        @switch($p->status_verifikasi)
                                            @case('approved') Diterima @break
                                            @case('rejected') Ditolak @break
                                            @default Menunggu
                                        @endswitch
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if ($p->status_verifikasi === 'pending')
                                        <div class="flex items-center gap-2">
                                            <form action="{{ route('admin.verifikasi.terima', $p->id_pendaftaran) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-green-700 transition"
                                                        onclick="return confirm('Terima pendaftaran {{ $p->siswa->nama_siswa }}?')">
                                                    Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.verifikasi.tolak', $p->id_pendaftaran) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-red-700 transition"
                                                        onclick="return confirm('Tolak pendaftaran {{ $p->siswa->nama_siswa }}?')">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Telah diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endSection
