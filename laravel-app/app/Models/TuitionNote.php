<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\AcademicLevel;

class TuitionNote extends Model
{
    protected $fillable = [
        'academic_period_id',
        'academic_level',
        'symbol',
        'content',
    ];

    protected $casts = [
        'academic_level' => AcademicLevel::class,
    ];
}
