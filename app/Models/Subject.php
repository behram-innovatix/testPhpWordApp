<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function reportCards()
    {
        return $this->belongsToMany(ReportCard::class, 'report_card_subject')
            ->withTimestamps();
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_subject')
            ->withTimestamps();
    }
}
