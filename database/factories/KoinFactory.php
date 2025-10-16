<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Koin>
 */
class KoinFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_refrensi' => $this->faker->numberBetween(1000000,9999999),
            'transaksi'      => $this->faker->word(6),
            'nama_perusahaan'=> $this->faker->company(),
            'bank'           => $this->faker->randomElement(['BCA', 'Mandiri', 'BNI', 'BRI', 'CIMB']),
            'jumlah_koin'    => $this->faker->numberBetween(100, 1000),
            'status'         => $this->faker->randomElement(['Pending', 'Success']),
        ];
    }
}
