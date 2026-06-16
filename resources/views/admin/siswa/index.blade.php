@extends('layouts.dashboard')

@section('title', 'Kelola Data Siswa')
@section('role', 'Admin')
@section('logout-route', route('admin.logout'))

@section('content')
    <a href="{{ route('admin.dashboard') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Dashboard</a>

    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-slate-900">Data Siswa</h3>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama/NIK/email/sekolah..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none w-72">
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                Cari
            </button>
            @if ($search)
                <a href="{{ route('admin.siswa.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">#</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">NIK</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Nama</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Email</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Asal Sekolah</th>
                    <th class="text-center py-3 px-4 font-semibold text-slate-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($siswa as $s)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 text-slate-500">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 text-slate-900 font-mono">{{ $s->NIK }}</td>
                        <td class="py-3 px-4 text-slate-900">{{ $s->nama_siswa }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $s->email }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $s->asal_sekolah }}</td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.siswa.show', $s->id_siswa) }}"
                                   class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    Lihat
                                </a>
                                <form action="{{ route('admin.siswa.destroy', $s->id_siswa) }}" method="POST"
                                      onsubmit="return confirm('Hapus siswa {{ $s->nama_siswa }}? Semua data terkait (pendaftaran, ujian, jawaban, hasil) akan ikut terhapus.')">
                                    @csrf
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            @if ($search)
                                Tidak ada siswa yang cocok dengan pencarian "{{ $search }}".
                            @else
                                Belum ada siswa.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($siswa instanceof \Illuminate\Pagination\LengthAwarePaginator && $siswa->hasPages())
        <div class="mt-4">
            {{ $siswa->links() }}
        </div>
    @endif
@endsection
