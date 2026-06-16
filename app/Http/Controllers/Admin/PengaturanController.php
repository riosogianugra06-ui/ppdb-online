<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $durasi = Pengaturan::getValue('durasi_ujian', 120);
        $registrasiDibuka = Pengaturan::getValue('registrasi_dibuka', '1');

        return view('admin.pengaturan', compact('durasi', 'registrasiDibuka'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'durasi_ujian' => ['required', 'integer', 'min:1', 'max:480'],
            'registrasi_dibuka' => ['required', 'in:0,1'],
        ]);

        Pengaturan::setValue('durasi_ujian', $request->durasi_ujian);
        Pengaturan::setValue('registrasi_dibuka', $request->registrasi_dibuka);

        return redirect()->route('admin.pengaturan')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
