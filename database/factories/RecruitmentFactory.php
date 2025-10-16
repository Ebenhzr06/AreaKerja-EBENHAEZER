<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\recruitment>
 */
class RecruitmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
      return [
            'nama'              => $this->faker->name(),
            'pendidikan'        => $this->faker->randomElement(['SMK','SMA', 'D3', 'S1', 'S2','S3']),
            'skill'             => $this->faker->randomElement(['PHP', 'Laravel', 'JavaScript', 'Python', 'React','Kotlin']),
            'alamat'            => $this->faker->address(),

        ];
    }
}
