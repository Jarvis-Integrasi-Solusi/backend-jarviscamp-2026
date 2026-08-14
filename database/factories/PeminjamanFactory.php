<?php

namespace Database\Factories;

use App\Models\Anggota;
use App\Models\Komik;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'anggota_id' => Anggota::factory(),
            'komik_id' => Komik::factory(),
            'tanggal_pinjam' => fake()->date(),
            'tanggal_kembali' => fake()->optional()->date(),
            'status' => fake()->randomElement(['dipinjam', 'dikembalikan', 'telat']),
        ];
    }
}
