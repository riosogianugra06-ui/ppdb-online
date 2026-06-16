<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ujian', function (Blueprint $table) {
            $table->bigIncrements('id_ujian');
            $table->unsignedBigInteger('id_siswa');
            $table->date('tanggal_ujian');
            $table->dateTime('waktu_mulai');
            $table->integer('durasi');
            $table->string('status_ujian');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujian');
    }
};
