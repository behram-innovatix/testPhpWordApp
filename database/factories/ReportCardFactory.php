<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ReportCard>
 */
class ReportCardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Add your report card attributes here
            'student_id' => Student::factory(),
            'term' => fake()->randomElement(['Term 1', 'Term 2', 'Term 3']),
            'grade' => fake()->randomElement(
                [
                    'A', 'B', 'C', 'D', 'F',
                ]
            ),
            'remarks' => fake()->sentence(),
        ];
    }
}
