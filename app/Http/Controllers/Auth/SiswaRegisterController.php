<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SiswaRegisterController extends Controller
{
    public function showRegisterForm()
    {
        if (Pengaturan::getValue('registrasi_dibuka', '1') !== '1') {
            return view('auth.registrasi-ditutup');
        }

        return view('auth.siswa-register');
    }

    public function register(Request $request)
    {
        if (Pengaturan::getValue('registrasi_dibuka', '1') !== '1') {
            return view('auth.registrasi-ditutup');
        }

        $request->validate([
            'NIK' => ['required', 'string', 'size:16', 'unique:siswa,NIK'],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'data_orangtua.nama_ayah' => ['required', 'string', 'max:255'],
            'data_orangtua.nama_ibu' => ['required', 'string', 'max:255'],
            'data_orangtua.pekerjaan_ayah' => ['required', 'string', 'max:255'],
            'data_orangtua.pekerjaan_ibu' => ['required', 'string', 'max:255'],
            'data_orangtua.no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:siswa,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $siswa = Siswa::create([
            'NIK' => $request->NIK,
            'nama_siswa' => $request->nama_siswa,
            'asal_sekolah' => $request->asal_sekolah,
            'alamat' => $request->alamat,
            'data_orangtua' => $request->data_orangtua,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('siswa')->login($siswa);

        return redirect()->route('siswa.dashboard');
    }
}
