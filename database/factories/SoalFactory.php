<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SoalFactory extends Factory
{
    public function definition(): array
    {
        $kunci = $this->faker->randomElement(['a', 'b', 'c', 'd']);

        return [
            'pertanyaan' => $this->faker->sentence(10).'?',
            'opsi_a' => $this->faker->sentence(6),
            'opsi_b' => $this->faker->sentence(6),
            'opsi_c' => $this->faker->sentence(6),
            'opsi_d' => $this->faker->sentence(6),
            'kunci_jawaban' => $kunci,
        ];
    }
}
