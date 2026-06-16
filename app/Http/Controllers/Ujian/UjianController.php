<?php

namespace App\Http\Controllers\Ujian;

use App\Http\Controllers\Controller;
use App\Models\HasilUjian;
use App\Models\Jawaban;
use App\Models\Pengaturan;
use App\Models\Soal;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UjianController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();
        $ujian = $siswa->ujian()->where('status_ujian', 'sedang_berjalan')->latest()->first();

        if (! $ujian || ! $ujian->urutan_soal) {
            return redirect()->route('siswa.dashboard')
                ->with('info', 'Anda belum memulai ujian.');
        }

        $idsSoal = $ujian->urutan_soal;
        $soals = Soal::whereIn('id_soal', $idsSoal)->get()->keyBy('id_soal');
        $soals = collect($idsSoal)->map(fn ($id) => $soals->get($id))->filter()->values();

        $soalList = $soals->map(fn ($s) => [
            'id' => $s->id_soal,
            'pertanyaan' => $s->pertanyaan,
            'gambar' => $s->gambar_url,
            'opsi_a' => $s->opsi_a,
            'opsi_b' => $s->opsi_b,
            'opsi_c' => $s->opsi_c,
            'opsi_d' => $s->opsi_d,
        ]);

        $jawaban = $ujian->jawaban()->get()->pluck('jawaban_dipilih', 'id_soal');

        return view('siswa.ujian', compact('ujian', 'soalList', 'jawaban'));
    }

    public function mulai()
    {
        $siswa = Auth::guard('siswa')->user();

        $existing = $siswa->ujian()->whereIn('status_ujian', ['sedang_berjalan', 'selesai'])->first();
        if ($existing) {
            if ($existing->status_ujian === 'selesai') {
                return redirect()->route('siswa.dashboard')
                    ->with('info', 'Anda sudah menyelesaikan ujian.');
            }

            return redirect()->route('siswa.ujian');
        }

        $semuaSoal = Soal::pluck('id_soal')->toArray();
        shuffle($semuaSoal);

        $durasi = (int) Pengaturan::getValue('durasi_ujian', 120);

        $ujian = Ujian::create([
            'id_siswa' => $siswa->id_siswa,
            'tanggal_ujian' => now()->toDateString(),
            'waktu_mulai' => now(),
            'durasi' => $durasi,
            'status_ujian' => 'sedang_berjalan',
            'urutan_soal' => $semuaSoal,
            'soal_aktif' => 0,
        ]);

        return redirect()->route('siswa.ujian');
    }

    public function navigasi(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();
        $ujian = $siswa->ujian()->where('status_ujian', 'sedang_berjalan')->latest()->first();

        if (! $ujian) {
            return response()->json(['error' => 'Tidak ada ujian berlangsung.'], 403);
        }

        $total = count($ujian->urutan_soal);
        $posisi = $ujian->soal_aktif;

        $arah = $request->input('arah');

        if ($arah === 'next' && $posisi < $total - 1) {
            $posisi++;
        } elseif ($arah === 'prev' && $posisi > 0) {
            $posisi--;
        } elseif ($arah === 'ke') {
            $nomor = (int) $request->input('nomor', 0);
            if ($nomor >= 0 && $nomor < $total) {
                $posisi = $nomor;
            }
        }

        $ujian->update(['soal_aktif' => $posisi]);

        $soalId = $ujian->urutan_soal[$posisi];
        $soal = Soal::find($soalId);
        $jawaban = Jawaban::where('id_siswa', $siswa->id_siswa)
            ->where('id_ujian', $ujian->id_ujian)
            ->where('id_soal', $soalId)
            ->first();

        $terjawab = Jawaban::where('id_siswa', $siswa->id_siswa)
            ->where('id_ujian', $ujian->id_ujian)
            ->pluck('jawaban_dipilih', 'id_soal');

        $daftarSoal = [];
        foreach ($ujian->urutan_soal as $i => $id) {
            $daftarSoal[] = [
                'nomor' => $i,
                'id_soal' => $id,
                'terjawab' => $terjawab->has((string) $id),
                'aktif' => $i === $posisi,
            ];
        }

        return response()->json([
            'success' => true,
            'soal_aktif' => $posisi,
            'total' => $total,
            'soal' => [
                'id' => $soal->id_soal,
                'pertanyaan' => $soal->pertanyaan,
                'gambar' => $soal->gambar_url,
                'opsi_a' => $soal->opsi_a,
                'opsi_b' => $soal->opsi_b,
                'opsi_c' => $soal->opsi_c,
                'opsi_d' => $soal->opsi_d,
                'jawaban_dipilih' => $jawaban?->jawaban_dipilih,
            ],
            'daftar_soal' => $daftarSoal,
        ]);
    }

    public function jawab(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();
        $ujian = $siswa->ujian()->where('status_ujian', 'sedang_berjalan')->latest()->first();

        if (! $ujian) {
            return response()->json(['error' => 'Tidak ada ujian berlangsung.'], 403);
        }

        $request->validate([
            'id_soal' => ['required', 'exists:soal,id_soal'],
            'jawaban_dipilih' => ['required', 'string', 'size:1', 'in:a,b,c,d'],
        ]);

        Jawaban::updateOrCreate(
            [
                'id_siswa' => $siswa->id_siswa,
                'id_soal' => $request->id_soal,
                'id_ujian' => $ujian->id_ujian,
            ],
            [
                'jawaban_dipilih' => $request->jawaban_dipilih,
                'id_pendaftaran' => $siswa->pendaftaran->id_pendaftaran,
            ]
        );

        $terjawab = Jawaban::where('id_siswa', $siswa->id_siswa)
            ->where('id_ujian', $ujian->id_ujian)
            ->count();

        return response()->json(['success' => true, 'terjawab' => $terjawab]);
    }

    public function selesai(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();
        $ujian = $siswa->ujian()->where('status_ujian', 'sedang_berjalan')->latest()->first();

        if (! $ujian) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Tidak ada ujian berlangsung.'], 403);
            }

            return redirect()->route('siswa.dashboard')
                ->with('info', 'Tidak ada ujian berlangsung.');
        }

        $soals = Soal::all();
        $jawaban = $ujian->jawaban()->get()->keyBy('id_soal');
        $benar = 0;

        foreach ($soals as $soal) {
            $jawab = $jawaban->get($soal->id_soal);
            if ($jawab && $jawab->jawaban_dipilih === $soal->kunci_jawaban) {
                $benar++;
            }
        }

        $nilaiAkhir = round(($benar / max(count($soals), 1)) * 100, 2);

        $ujian->update(['status_ujian' => 'selesai']);

        HasilUjian::updateOrCreate(
            ['id_siswa' => $siswa->id_siswa],
            [
                'nilai_akhir' => $nilaiAkhir,
                'status_kelulusan' => 'menunggu',
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'nilai' => $nilaiAkhir,
            ]);
        }

        return redirect()->route('siswa.dashboard')
            ->with('success', "Ujian selesai! Nilai Anda: {$nilaiAkhir}. Silakan tunggu pengumuman dari admin.");
    }
}
