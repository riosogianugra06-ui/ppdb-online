<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class HasilUjianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_siswa' => Siswa::factory(),
            'nilai_akhir' => $this->faker->randomFloat(2, 0, 100),
            'status_kelulusan' => $this->faker->randomElement(['lulus', 'tidak_lulus']), // 'menunggu' is default
        ];
    }
}
