<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\HasilUjian;
use App\Models\Jawaban;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Models\Soal;
use App\Models\Ujian;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::factory()->create([
            'nama_admin' => 'Admin PPDB',
            'email' => 'admin@ppdb.test',
        ]);

        $siswa = Siswa::factory()->create([
            'nama_siswa' => 'Budi Santoso',
            'email' => 'budi@ppdb.test',
            'NIK' => '1234567890123456',
        ]);

        $pendaftaran = Pendaftaran::factory()->create([
            'id_siswa' => $siswa->id_siswa,
            'tanggal_daftar' => now()->toDateString(),
            'status_verifikasi' => 'approved',
        ]);

        $soals = Soal::factory(10)->create();

        $ujian = Ujian::factory()->create([
            'id_siswa' => $siswa->id_siswa,
            'tanggal_ujian' => now()->toDateString(),
            'waktu_mulai' => now(),
            'durasi' => 120,
            'status_ujian' => 'selesai',
        ]);

        $nilai = 0;
        foreach ($soals as $soal) {
            $jawabanBenar = $soal->kunci_jawaban;
            $pilih = $this->jawabanAcak($jawabanBenar);

            Jawaban::create([
                'id_siswa' => $siswa->id_siswa,
                'id_soal' => $soal->id_soal,
                'id_ujian' => $ujian->id_ujian,
                'jawaban_dipilih' => $pilih,
                'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            ]);

            if ($pilih === $jawabanBenar) {
                $nilai++;
            }
        }

        $nilaiAkhir = round(($nilai / count($soals)) * 100, 2);

        HasilUjian::create([
            'id_siswa' => $siswa->id_siswa,
            'nilai_akhir' => $nilaiAkhir,
            'status_kelulusan' => 'menunggu',
        ]);

        // Buat siswa kedua (masih pending, belum ujian)
        $siswa2 = Siswa::factory()->create([
            'nama_siswa' => 'Siti Rahmawati',
            'email' => 'siti@ppdb.test',
            'NIK' => '9876543210987654',
        ]);

        Pendaftaran::factory()->create([
            'id_siswa' => $siswa2->id_siswa,
            'tanggal_daftar' => now()->toDateString(),
            'status_verifikasi' => 'pending',
        ]);

        // Buat siswa ketiga (ditolak)
        $siswa3 = Siswa::factory()->create([
            'nama_siswa' => 'Ahmad Syauqi',
            'email' => 'ahmad@ppdb.test',
            'NIK' => '5555555555555555',
        ]);

        Pendaftaran::factory()->create([
            'id_siswa' => $siswa3->id_siswa,
            'tanggal_daftar' => now()->toDateString(),
            'status_verifikasi' => 'rejected',
        ]);
    }

    private function jawabanAcak(string $kunci): string
    {
        $opsi = ['a', 'b', 'c', 'd'];

        return fake()->boolean(70) ? $kunci : fake()->randomElement(array_diff($opsi, [$kunci]));
    }
}
