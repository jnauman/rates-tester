<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\FeeScheduleType;

class FeeSchedule extends Model
{
    protected $fillable = [
        'tuition_rate_id',
        'credit_hour',
        'type',
        'value',
        'tuition_note_id',
    ];

    protected $casts = [
        'type' => FeeScheduleType::class,
        'value' => 'decimal:2',
    ];

    public function tuitionRate()
    {
        return $this->belongsTo(TuitionRate::class);
    }

    public function tuitionNote()
    {
        return $this->belongsTo(TuitionNote::class);
    }
}
