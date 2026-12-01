<?php

namespace Database\Factories;

use App\Models\Absensi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Absensi>
 */
class AbsensiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tanggal' => $this->faker->date(),
            'status' => $this->faker->randomElement(['H', 'I', 'TK']),
            'user_id' => \App\Models\User::factory(),
            'timestamp' => $this->faker->dateTime(),
        ];
    }
}
