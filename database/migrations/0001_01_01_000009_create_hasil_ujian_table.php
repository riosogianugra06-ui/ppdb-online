<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_ujian', function (Blueprint $table) {
            $table->bigIncrements('id_hasil');
            $table->unsignedBigInteger('id_siswa');
            $table->decimal('nilai_akhir', 5, 2);
            $table->string('status_kelulusan');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_ujian');
    }
};
