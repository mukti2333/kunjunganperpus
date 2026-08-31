<?php

namespace Database\Factories;

use App\Models\Kunjungan;
use App\Models\Pengunjung;
use Illuminate\Database\Eloquent\Factories\Factory;

class KunjunganFactory extends Factory
{
    protected $model = Kunjungan::class;

    public function definition(): array
    {
        return [
            'pengunjung_id' => Pengunjung::factory(),
            'tanggal_kunjungan' => fake()->date(),
            'keperluan' => fake()->sentence(),
        ];
    }
}