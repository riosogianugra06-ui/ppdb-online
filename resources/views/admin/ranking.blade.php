@extends('layouts.dashboard')

@section('title', 'Ranking Siswa')
@section('role', 'Admin')
@section('logout-route', route('admin.logout'))

@section('content')
    <a href="{{ route('admin.dashboard') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Dashboard</a>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <h3 class="text-lg font-semibold text-slate-900">Peringkat Hasil Ujian</h3>
            <span class="text-sm text-slate-500">Total: {{ $hasil->count() }} peserta</span>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mb-6">
            <form method="GET" class="flex-1 flex gap-2">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari nama siswa..."
                       class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                    Cari
                </button>
                @if ($search)
                    <a href="{{ route('admin.ranking') }}"
                       class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </form>
            <div class="flex gap-2">
                <a href="{{ route('admin.ranking', ['sort' => 'desc', 'search' => $search]) }}"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition {{ $sort === 'desc' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-50' }}">
                    Tertinggi
                </a>
                <a href="{{ route('admin.ranking', ['sort' => 'asc', 'search' => $search]) }}"
                   class="rounded-lg px-4 py-2 text-sm font-medium transition {{ $sort === 'asc' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-50' }}">
                    Terendah
                </a>
            </div>
        </div>

        @if ($hasil->isEmpty())
            <p class="text-sm text-slate-500">Belum ada hasil ujian.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-slate-500">
                            <th class="pb-3 pr-4 font-medium">Peringkat</th>
                            <th class="pb-3 pr-4 font-medium">Nama Siswa</th>
                            <th class="pb-3 pr-4 font-medium">NIK</th>
                            <th class="pb-3 pr-4 font-medium">Asal Sekolah</th>
                            <th class="pb-3 pr-4 font-medium">Nilai</th>
                            <th class="pb-3 pr-4 font-medium">Status</th>
                            <th class="pb-3 font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hasil as $index => $h)
                            <tr class="border-b border-slate-100 {{ $index < 3 && $sort === 'desc' ? 'bg-yellow-50/50' : '' }}">
                                <td class="py-3 pr-4">
                                    @if ($sort === 'desc' && $index === 0)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-yellow-400 text-white text-sm font-bold">1</span>
                                    @elseif ($sort === 'desc' && $index === 1)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-300 text-white text-sm font-bold">2</span>
                                    @elseif ($sort === 'desc' && $index === 2)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-600 text-white text-sm font-bold">3</span>
                                    @else
                                        <span class="text-slate-600 font-medium ml-1.5">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 text-slate-900 font-medium">{{ $h->siswa->nama_siswa }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $h->siswa->NIK }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $h->siswa->asal_sekolah }}</td>
                                <td class="py-3 pr-4">
                                    <span class="text-lg font-bold {{ $h->status_kelulusan === 'lulus' ? 'text-green-600' : ($h->status_kelulusan === 'tidak_lulus' ? 'text-red-600' : 'text-slate-600') }}">
                                        {{ $h->nilai_akhir }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                        @if ($h->status_kelulusan === 'lulus') bg-green-100 text-green-700
                                        @elseif ($h->status_kelulusan === 'tidak_lulus') bg-red-100 text-red-700
                                        @else bg-yellow-100 text-yellow-700 @endif">
                                        @if ($h->status_kelulusan === 'lulus') Lulus
                                        @elseif ($h->status_kelulusan === 'tidak_lulus') Tidak Lulus
                                        @else Menunggu @endif
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if ($h->status_kelulusan === 'menunggu')
                                        <div class="flex items-center gap-2">
                                            <form action="{{ route('admin.ranking.luluskan', $h->id_hasil) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-green-700 transition"
                                                        onclick="return confirm('Luluskan {{ $h->siswa->nama_siswa }}?')">
                                                    Luluskan
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.ranking.tidak-luluskan', $h->id_hasil) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-red-700 transition"
                                                        onclick="return confirm('Tidak luluskan {{ $h->siswa->nama_siswa }}?')">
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
@endsection
