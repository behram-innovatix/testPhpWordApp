<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    
    //
    protected $fillable = [
        'user_id',
        'name',
        'section',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subject')
            ->withTimestamps();
    }
}
