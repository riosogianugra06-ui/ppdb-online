<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Soal extends Model
{
    use HasFactory;

    protected $table = 'soal';

    protected $primaryKey = 'id_soal';

    protected $fillable = [
        'pertanyaan',
        'gambar',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'kunci_jawaban',
    ];

    protected $appends = ['gambar_url'];

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        return Storage::url($this->gambar);
    }

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class, 'id_soal', 'id_soal');
    }
}
