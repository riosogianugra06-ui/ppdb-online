<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE ujian MODIFY COLUMN status_ujian ENUM('belum_mulai', 'sedang_berjalan', 'selesai') NOT NULL DEFAULT 'belum_mulai'");

        DB::statement("ALTER TABLE hasil_ujian MODIFY COLUMN status_kelulusan ENUM('lulus', 'tidak_lulus', 'menunggu') NOT NULL DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE ujian MODIFY COLUMN status_ujian VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE hasil_ujian MODIFY COLUMN status_kelulusan VARCHAR(255) NOT NULL');
    }
};
