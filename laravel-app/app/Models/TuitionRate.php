<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\AcademicLevel;
use App\Enums\ResidencyStatus;

class TuitionRate extends Model
{
    protected $fillable = [
        'academic_period_id',
        'college_id',
        'program_id',
        'academic_level',
        'residency_status',
    ];

    protected $casts = [
        'academic_level' => AcademicLevel::class,
        'residency_status' => ResidencyStatus::class,
    ];

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id', 'id');
    }

    public function college()
    {
        return $this->belongsTo(College::class, 'college_id', 'id');
    }

    public function program()
    {
        return $this->belongsTo(ProgramOfStudy::class, 'program_id', 'Program_of_Study_ID');
    }

    public function feeSchedules()
    {
        return $this->hasMany(FeeSchedule::class);
    }
}
