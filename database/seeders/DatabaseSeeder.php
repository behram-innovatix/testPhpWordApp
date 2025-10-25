<?php

namespace Database\Seeders;

use App\Models\ReportCard;
use App\Models\ReportCardTemplate;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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

        Subject::factory(5)->create();

        ReportCard::factory(5)->create();

        ReportCardTemplate::factory(5)->create();

        DB::table('report_card_subject')->insert([
            [
                'report_card_id' => 1,
                'subject_id' => 1,
            ],
            [
                'report_card_id' => 1,
                'subject_id' => 2,
            ],
            [
                'report_card_id' => 2,
                'subject_id' => 3,
            ],
        ]);

        DB::table('student_subject')->insert([
            [
                'student_id' => 6,
                'subject_id' => 1,
            ],
            [
                'student_id' => 6,
                'subject_id' => 2,
            ],
            [
                'student_id' => 2,
                'subject_id' => 3,
            ],
        ]);

    }
}
