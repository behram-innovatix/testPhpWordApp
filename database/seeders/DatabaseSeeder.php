<?php

namespace Database\Seeders;

use App\Models\ReportCard;
use App\Models\ReportCardTemplate;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(5)->create();

        Student::factory(5)->create();

        ReportCard::factory(5)->create();

        ReportCardTemplate::factory(5)->create();
    }
}
