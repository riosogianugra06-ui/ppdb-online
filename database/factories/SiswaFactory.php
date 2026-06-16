<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class SiswaFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'NIK' => $this->faker->unique()->numerify('################'),
            'nama_siswa' => $this->faker->name(),
            'asal_sekolah' => $this->faker->company().' '.$this->faker->city(),
            'data_orangtua' => [
                'nama_ayah' => $this->faker->name('male'),
                'nama_ibu' => $this->faker->name('female'),
                'pekerjaan_ayah' => $this->faker->jobTitle(),
                'pekerjaan_ibu' => $this->faker->jobTitle(),
                'no_telepon' => $this->faker->phoneNumber(),
            ],
            'email' => $this->faker->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'alamat' => $this->faker->address(),
        ];
    }
}
