<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\talenhunter>
 */
class TalentHunterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

         return [
            'nama_perusahaan'            => $this->faker->company(),
            'alamat'                     => $this->faker->address(),
            'deskripsi'                  => $this->faker->catchPhrase(),
            'culture_perusahaan'         => $this->faker->randomElement([
                'Integritas tinggi',
                'Kerja tim solid',
                'Inovasi berkelanjutan',
                'Profesionalisme',
                'Komitmen pada kualitas',
                'Tanggung jawab sosial',
             ]),
        ];
    }
}
