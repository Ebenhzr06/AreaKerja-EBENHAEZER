<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tunai>
 */
class TunaiFactory extends Factory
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
            'transaksi'      => $this->faker->word(10),
            'nama_perusahaan'=> $this->faker->company(),
            'bank'           => $this->faker->randomElement(['BCA', 'Mandiri', 'BNI', 'BRI', 'CIMB']),
            'jumlah_tunai'    => $this->faker->numberBetween(1000000, 10000000),
            'status'         => $this->faker->randomElement(['Pending', 'Success']),

        ];
    }
}
