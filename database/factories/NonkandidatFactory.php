<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\nonkandidat>
 */
class NonkandidatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username'   => $this->faker->userName(),
            'email'      => $this->faker->unique()->safeEmail(),
            'skill'      => $this->faker->randomElement(['PHP', 'Laravel', 'JavaScript', 'Python', 'React','Kotlin']),
            'pendidikan' => $this->faker->randomElement(['SMK','SMA', 'D3', 'S1', 'S2','S3']),
            'alamat'     => $this->faker->address(),
        ];
    }
}
