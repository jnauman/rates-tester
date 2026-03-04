<?php

namespace App\Services;

use App\Models\ProgramOfStudy;
use App\Models\AcademicPeriod;
use App\Models\TuitionRate;
use App\Enums\AcademicLevel;
use App\Enums\ResidencyStatus;
use App\Enums\FeeScheduleType;
use Exception;

class TuitionCalculatorService
{
    /**
     * Calculates the exact tuition cost for a given program, term, level, residency, and credit hours.
     */
    public function calculateRate(
        ProgramOfStudy $program,
        AcademicPeriod $period,
        AcademicLevel $level,
        ResidencyStatus $residency,
        int $creditHours
    ): float {
        // Cap the lookup at 12 credits (as 12 is the "12 or more" base cap)
        $lookupCredits = min($creditHours, 12);

        // Ensure credits are at least 1
        $lookupCredits = max($lookupCredits, 1);

        $college = $program->college;

        if (!$college) {
            throw new Exception("Program does not have an associated college via Owning_Academic_Unit_ID");
        }

        // 1. Try to find a rate for the specific Program
        $tuitionRate = TuitionRate::where('academic_period_id', $period->id)
            ->where('academic_level', $level->value)
            ->where('residency_status', $residency->value)
            ->where('program_id', $program->Program_of_Study_ID)
            ->first();

        // 2. Fallback: Inheritance - Check for the College rate (where program_id is null)
        if (!$tuitionRate) {
            $tuitionRate = TuitionRate::where('academic_period_id', $period->id)
                ->where('academic_level', $level->value)
                ->where('residency_status', $residency->value)
                ->where('college_id', $college->id)
                ->whereNull('program_id')
                ->first();
        }

        if (!$tuitionRate) {
            throw new Exception("No tuition rate configuration found for this program or its parent college.");
        }

        // 3. Find the specific fee schedule for the requested credit hours
        $schedule = $tuitionRate->feeSchedules()->where('credit_hour', $lookupCredits)->first();

        if (!$schedule) {
            throw new Exception("Fee schedule not configured for {$lookupCredits} credits.");
        }

        // 4. Calculate final cost based on schedule type
        switch ($schedule->type) {
            case FeeScheduleType::Fixed:
                return (float) $schedule->value;

            case FeeScheduleType::Base:
                return (float) $schedule->value;

            case FeeScheduleType::Multiplier:
                // Find the "12 or more" base rate to apply the multiplier
                $baseSchedule = $tuitionRate->feeSchedules()
                    ->where('credit_hour', 12)
                    ->where('type', FeeScheduleType::Base->value)
                    ->first();

                if (!$baseSchedule) {
                    throw new Exception("Cannot apply multiplier: No 12-credit Base rate configured.");
                }

                return (float) ($baseSchedule->value * $schedule->value);

            default:
                throw new Exception("Unknown fee schedule type.");
        }
    }
}
