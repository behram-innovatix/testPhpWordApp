<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Add your stuent attributes here
            'user_id' => User::factory(),
            'class' => fake()->randomElement(['A1', 'B2', 'C3']),
            'section' => fake()->randomElement(['A', 'B', 'C']),
        ];
    }
}
