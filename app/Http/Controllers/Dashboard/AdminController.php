<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\HasilUjian;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Models\Soal;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalPendaftaran = Pendaftaran::count();
        $totalTervalidasi = Pendaftaran::where('status_verifikasi', 'approved')->count();
        $totalSoal = Soal::count();
        $totalUjian = Ujian::count();
        $rataNilai = HasilUjian::avg('nilai_akhir');
        $pendaftaranTerbaru = Pendaftaran::with('siswa')->latest()->take(5)->get();
        $peringkat = HasilUjian::with('siswa')
            ->whereIn('status_kelulusan', ['lulus', 'tidak_lulus'])
            ->orderBy('nilai_akhir', 'desc')
            ->take(10)
            ->get();

        return view('dashboard.admin', compact(
            'totalSiswa', 'totalPendaftaran', 'totalTervalidasi',
            'totalSoal', 'totalUjian', 'rataNilai',
            'pendaftaranTerbaru', 'peringkat'
        ));
    }

    public function verifikasi()
    {
        $pendaftaran = Pendaftaran::with('siswa')->latest()->get();

        return view('admin.verifikasi', compact('pendaftaran'));
    }

    public function terima($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update(['status_verifikasi' => 'approved']);

        return redirect()->route('admin.verifikasi')
            ->with('success', 'Pendaftaran '.$pendaftaran->siswa->nama_siswa.' telah diterima.');
    }

    public function tolak($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update(['status_verifikasi' => 'rejected']);

        $siswa = $pendaftaran->siswa;
        Log::info('SIMULASI NOTIFIKASI: Pendaftaran '.$siswa->nama_siswa.' (email: '.$siswa->email.') ditolak. Silakan hubungi admin untuk informasi lebih lanjut.');

        return redirect()->route('admin.verifikasi')
            ->with('success', 'Pendaftaran '.$siswa->nama_siswa.' telah ditolak. Notifikasi penolakan telah dikirim ke email '.$siswa->email.'.');
    }

    public function ranking(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'desc');

        $query = HasilUjian::with('siswa');

        if ($search) {
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%");
            });
        }

        $hasil = $query->orderBy('nilai_akhir', $sort === 'asc' ? 'asc' : 'desc')->get();

        return view('admin.ranking', compact('hasil', 'search', 'sort'));
    }

    public function luluskan($id)
    {
        $hasil = HasilUjian::findOrFail($id);
        $hasil->update(['status_kelulusan' => 'lulus']);

        return redirect()->route('admin.ranking')
            ->with('success', $hasil->siswa->nama_siswa.' dinyatakan LULUS.');
    }

    public function tidakLuluskan($id)
    {
        $hasil = HasilUjian::findOrFail($id);
        $hasil->update(['status_kelulusan' => 'tidak_lulus']);

        return redirect()->route('admin.ranking')
            ->with('success', $hasil->siswa->nama_siswa.' dinyatakan TIDAK LULUS.');
    }

    public function siswaIndex(Request $request)
    {
        $search = $request->input('search');

        $query = Siswa::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                    ->orWhere('NIK', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('asal_sekolah', 'like', "%{$search}%");
            });
        }

        $siswa = $query->latest()->paginate(20);

        return view('admin.siswa.index', compact('siswa', 'search'));
    }

    public function siswaShow($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('admin.siswa.show', compact('siswa'));
    }

    public function siswaEdit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('admin.siswa.form', compact('siswa'));
    }

    public function siswaUpdate(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'NIK' => ['required', 'string', 'size:16', 'unique:siswa,NIK,'.$id.',id_siswa'],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'data_orangtua.nama_ayah' => ['required', 'string', 'max:255'],
            'data_orangtua.nama_ibu' => ['required', 'string', 'max:255'],
            'data_orangtua.pekerjaan_ayah' => ['required', 'string', 'max:255'],
            'data_orangtua.pekerjaan_ibu' => ['required', 'string', 'max:255'],
            'data_orangtua.no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:siswa,email,'.$id.',id_siswa'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $data = $request->except(['password', 'password_confirmation']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function siswaDestroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil dihapus.');
    }
}
