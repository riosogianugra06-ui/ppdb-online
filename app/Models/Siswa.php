<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    use HasFactory;

    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'NIK',
        'nama_siswa',
        'asal_sekolah',
        'data_orangtua',
        'email',
        'password',
        'alamat',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'data_orangtua' => 'array',
            'password' => 'hashed',
        ];
    }

    public function pendaftaran()
    {
        return $this->hasOne(Pendaftaran::class, 'id_siswa', 'id_siswa');
    }

    public function ujian()
    {
        return $this->hasMany(Ujian::class, 'id_siswa', 'id_siswa');
    }

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class, 'id_siswa', 'id_siswa');
    }

    public function hasilUjian()
    {
        return $this->hasOne(HasilUjian::class, 'id_siswa', 'id_siswa');
    }
}
