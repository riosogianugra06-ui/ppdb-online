<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ujian', function (Blueprint $table) {
            $table->json('urutan_soal')->nullable()->after('durasi');
            $table->integer('soal_aktif')->default(0)->after('urutan_soal');
        });
    }

    public function down(): void
    {
        Schema::table('ujian', function (Blueprint $table) {
            $table->dropColumn(['urutan_soal', 'soal_aktif']);
        });
    }
};
