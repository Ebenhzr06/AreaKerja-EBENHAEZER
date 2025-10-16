<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\perusahaan>
 */
class PerusahaanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_perusahaan'    => $this->faker->company(),
            'email'              => $this->faker->unique()->safeEmail(),
            // 'deskripsi'          => $this->faker->catchPhrase(),
            'telepon'            => $this->faker->phoneNumber(),
            'alamat'             => $this->faker->address(),
        ];
    }
}
