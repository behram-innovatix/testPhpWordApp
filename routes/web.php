<?php

use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

// Home Route
Route::get('/', UserController::class.'@index')->name('home');
// Student Routes
Route::get('/students', StudentController::class.'@index')->name('students');
// Report Card Routes
Route::get('/report-card', ReportCardController::class.'@index')->name('report_card');
// Upload Report Card Template
Route::post('/student/report-card/template/upload', StudentController::class.'@store')->name('upload-template');
// Generate Report Card
Route::post('/student/generate/report-card/{student_id}', [ReportCardController::class, 'generateReportCardFromTemplate'])
    ->name('generate-report-card');

// Route::get('report-card-test/{}', [ReportCardController::class, 'generateReportCardFromTemplate']);

Route::get('test', function () {
    $student = Student::find(1);
    return $student->subjects()->get();
});