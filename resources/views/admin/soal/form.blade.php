@extends('layouts.dashboard')

@section('title', isset($soal) ? 'Edit Soal' : 'Tambah Soal')
@section('role', 'Admin Panel')
@section('logout-route', route('admin.logout'))

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.soal.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">&larr; Kembali ke Daftar Soal</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-3xl">
        <h3 class="text-xl font-bold text-slate-900 mb-6">{{ isset($soal) ? 'Edit Soal' : 'Tambah Soal Baru' }}</h3>

        <form action="{{ isset($soal) ? route('admin.soal.update', $soal) : route('admin.soal.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @isset($soal) @method('PUT') @endisset

            <div>
                <label for="pertanyaan" class="block text-sm font-medium text-slate-700 mb-1">Pertanyaan</label>
                <textarea name="pertanyaan" id="pertanyaan" rows="3"
                          class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                          required>{{ old('pertanyaan', $soal->pertanyaan ?? '') }}</textarea>
                @error('pertanyaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="gambar" class="block text-sm font-medium text-slate-700 mb-1">Gambar <span class="text-slate-400 font-normal">(opsional, maks. 2MB)</span></label>
                <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                       class="block w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                @error('gambar') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @isset($soal->gambar_url)
                    <div class="mt-3">
                        <img src="{{ $soal->gambar_url }}" alt="Pratinjau" class="max-h-48 rounded-lg border border-slate-200">
                        <p class="text-xs text-slate-400 mt-1">Gambar saat ini. Upload file baru untuk mengganti.</p>
                    </div>
                @endisset
            </div>

            <div class="grid grid-cols-2 gap-4">
                @foreach (['a', 'b', 'c', 'd'] as $opsi)
                    <div>
                        <label for="opsi_{{ $opsi }}" class="block text-sm font-medium text-slate-700 mb-1">Opsi {{ strtoupper($opsi) }}</label>
                        <input type="text" name="opsi_{{ $opsi }}" id="opsi_{{ $opsi }}"
                               value="{{ old('opsi_' . $opsi, $soal->{'opsi_' . $opsi} ?? '') }}"
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                               required>
                        @error('opsi_' . $opsi) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>

            <div>
                <label for="kunci_jawaban" class="block text-sm font-medium text-slate-700 mb-1">Kunci Jawaban</label>
                <select name="kunci_jawaban" id="kunci_jawaban"
                        class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                        required>
                    <option value="">-- Pilih --</option>
                    @foreach (['a', 'b', 'c', 'd'] as $opsi)
                        <option value="{{ $opsi }}" {{ old('kunci_jawaban', $soal->kunci_jawaban ?? '') === $opsi ? 'selected' : '' }}>
                            {{ strtoupper($opsi) }}
                        </option>
                    @endforeach
                </select>
                @error('kunci_jawaban') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.soal.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                    {{ isset($soal) ? 'Simpan Perubahan' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
@endsection
