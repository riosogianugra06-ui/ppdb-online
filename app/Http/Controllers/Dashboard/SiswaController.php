<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();
        $pendaftaran = $siswa->pendaftaran;

        return view('dashboard.siswa', compact('pendaftaran'));
    }

    public function pendaftaran()
    {
        $siswa = Auth::guard('siswa')->user();

        if ($siswa->pendaftaran) {
            return redirect()->route('siswa.dashboard')
                ->with('info', 'Anda sudah mendaftar PPDB. Status: '.$siswa->pendaftaran->status_verifikasi);
        }

        return view('siswa.pendaftaran', compact('siswa'));
    }

    public function storePendaftaran(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();

        if ($siswa->pendaftaran) {
            return redirect()->route('siswa.dashboard')
                ->with('info', 'Anda sudah mendaftar PPDB.');
        }

        $request->validate([
            'nama_siswa' => ['required', 'string', 'max:255'],
            'NIK' => ['required', 'string', 'size:16', 'unique:siswa,NIK,'.$siswa->id_siswa.',id_siswa'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'data_orangtua.nama_ayah' => ['required', 'string', 'max:255'],
            'data_orangtua.nama_ibu' => ['required', 'string', 'max:255'],
            'data_orangtua.pekerjaan_ayah' => ['required', 'string', 'max:255'],
            'data_orangtua.pekerjaan_ibu' => ['required', 'string', 'max:255'],
            'data_orangtua.no_telepon' => ['required', 'string', 'max:20'],
        ]);

        $siswa->update([
            'nama_siswa' => $request->nama_siswa,
            'NIK' => $request->NIK,
            'asal_sekolah' => $request->asal_sekolah,
            'alamat' => $request->alamat,
            'data_orangtua' => $request->data_orangtua,
        ]);

        Pendaftaran::create([
            'id_siswa' => $siswa->id_siswa,
            'tanggal_daftar' => now()->toDateString(),
            'status_verifikasi' => 'pending',
        ]);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Pendaftaran PPDB berhasil dikirim. Silakan tunggu verifikasi dari admin.');
    }
}
