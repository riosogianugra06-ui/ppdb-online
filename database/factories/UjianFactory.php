<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class UjianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_siswa' => Siswa::factory(),
            'tanggal_ujian' => $this->faker->date(),
            'waktu_mulai' => $this->faker->dateTime(),
            'durasi' => $this->faker->numberBetween(60, 180),
            'status_ujian' => $this->faker->randomElement(['belum_mulai', 'sedang_berjalan', 'selesai']),
        ];
    }
}
