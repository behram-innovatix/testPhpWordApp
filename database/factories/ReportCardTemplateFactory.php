<?php

namespace Database\Factories;

use App\Models\ReportCard;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ReportCardTemplate>
 */
class ReportCardTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'report_card_id' => ReportCard::factory(),
            'template_name' => fake()->word(),
            'file_path' => fake()->filePath(),
        ];
    }
}
