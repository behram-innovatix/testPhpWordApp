<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportCardTemplate extends Model
{
    use HasFactory;

    //
    protected $fillable = [
        'report_card_id',
        'template_name',
        'file_path',
    ];

    public function reportCard()
    {
        return $this->belongsTo(ReportCard::class);
    }
}
