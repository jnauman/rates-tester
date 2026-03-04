<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramOfStudy extends Model
{
    protected $table = 'program_of_study';

    public $timestamps = false;

    // Define the relationship to College
    public function college()
    {
        return $this->belongsTo(College::class, 'Owning_Academic_Unit_ID', 'Academic_Unit_ID');
    }
}
