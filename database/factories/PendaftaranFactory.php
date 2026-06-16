<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class PendaftaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_siswa' => Siswa::factory(),
            'tanggal_daftar' => $this->faker->date(),
            'status_verifikasi' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}
