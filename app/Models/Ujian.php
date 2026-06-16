<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    use HasFactory;

    protected $table = 'ujian';

    protected $primaryKey = 'id_ujian';

    protected $fillable = [
        'id_siswa',
        'tanggal_ujian',
        'waktu_mulai',
        'durasi',
        'status_ujian',
        'urutan_soal',
        'soal_aktif',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'tanggal_ujian' => 'date',
            'urutan_soal' => 'array',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class, 'id_ujian', 'id_ujian');
    }

    public function hasilUjian()
    {
        return $this->hasOne(HasilUjian::class, 'id_siswa', 'id_siswa');
    }
}
