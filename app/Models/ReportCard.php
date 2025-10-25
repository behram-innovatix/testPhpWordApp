<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportCard extends Model
{
    use HasFactory;

    //
    protected $fillable = [
        'student_id',
        'subject_Id',
        'term',
        'grade',
        'remarks',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function templates()
    {
        return $this->hasMany(ReportCardTemplate::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'report_card_subject')
            ->withTimestamps();
    }
}
