@extends('layouts.dashboard')

@section('title', 'Kelola Soal')
@section('role', 'Admin Panel')
@section('logout-route', route('admin.logout'))

@section('content')
    <a href="{{ route('admin.dashboard') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800 font-medium mb-4">&larr; Kembali ke Dashboard</a>

    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-slate-900">Kelola Soal</h3>
        <a href="{{ route('admin.soal.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            + Tambah Soal
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">#</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Pertanyaan</th>
                    <th class="text-center py-3 px-4 font-semibold text-slate-700">Gambar</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Opsi A</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Opsi B</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Opsi C</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Opsi D</th>
                    <th class="text-left py-3 px-4 font-semibold text-slate-700">Kunci</th>
                    <th class="text-center py-3 px-4 font-semibold text-slate-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($soals as $soal)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 text-slate-500">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 text-slate-900 max-w-xs truncate">{{ $soal->pertanyaan }}</td>
                        <td class="py-3 px-4 text-center">
                            @if ($soal->gambar_url)
                                <img src="{{ $soal->gambar_url }}" alt="gambar" class="w-12 h-12 object-cover rounded mx-auto border border-slate-200">
                            @else
                                <span class="text-slate-300 text-xs">—</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-slate-700">{{ $soal->opsi_a }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $soal->opsi_b }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $soal->opsi_c }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $soal->opsi_d }}</td>
                        <td class="py-3 px-4 font-semibold uppercase {{ $soal->kunci_jawaban === 'a' ? 'text-green-600' : 'text-slate-600' }}">{{ $soal->kunci_jawaban }}</td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.soal.edit', $soal) }}"
                                   class="text-sm text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                <form action="{{ route('admin.soal.destroy', $soal) }}" method="POST"
                                      onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-8 text-center text-slate-400">Belum ada soal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
