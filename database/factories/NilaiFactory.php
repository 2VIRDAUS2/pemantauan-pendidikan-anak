<?php

namespace Database\Factories;

use App\Enums\JenisPenilaian;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Nilai>
 */
class NilaiFactory extends Factory
{
    protected $model = Nilai::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'mata_pelajaran' => fake()->randomElement(['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS']),
            'jenis_penilaian' => fake()->randomElement(JenisPenilaian::values()),
            'tanggal_penilaian' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'skor' => fake()->randomFloat(2, 0, 100),
        ];
    }
}
