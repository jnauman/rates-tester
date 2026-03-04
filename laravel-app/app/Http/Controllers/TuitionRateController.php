<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicPeriod;
use App\Models\College;
use App\Models\ProgramOfStudy;
use App\Models\TuitionRate;
use App\Models\TuitionNote;
use App\Models\FeeSchedule;
use App\Enums\AcademicLevel;
use App\Enums\ResidencyStatus;
use App\Enums\FeeScheduleType;

class TuitionRateController extends Controller
{
    public function edit(Request $request)
    {
        $periods = AcademicPeriod::orderBy('Start_Date', 'desc')->get();
        $colleges = College::all();
        $programs = ProgramOfStudy::all();
        $levels = AcademicLevel::cases();
        $residencies = ResidencyStatus::cases();

        $selectedPeriodId = $request->input('period_id');
        $selectedCollegeId = $request->input('college_id');
        $selectedProgramId = $request->input('program_id');
        $selectedLevel = $request->input('academic_level');
        $selectedResidency = $request->input('residency_status');

        $tuitionRate = null;
        $feeSchedules = [];
        $notes = [];

        if ($selectedPeriodId && $selectedCollegeId && $selectedLevel && $selectedResidency) {
            $tuitionRate = TuitionRate::with('feeSchedules')->where([
                'academic_period_id' => $selectedPeriodId,
                'college_id' => $selectedCollegeId,
                'program_id' => $selectedProgramId ?: null,
                'academic_level' => $selectedLevel,
                'residency_status' => $selectedResidency,
            ])->first();

            if ($tuitionRate) {
                // Key by credit hour for easy view binding
                foreach ($tuitionRate->feeSchedules as $schedule) {
                    $feeSchedules[$schedule->credit_hour] = $schedule;
                }
            }

            // Fetch contextual notes
            $notes = TuitionNote::where('academic_period_id', $selectedPeriodId)
                                ->where('academic_level', $selectedLevel)
                                ->get();
        }

        return view('rates.edit', compact(
            'periods', 'colleges', 'programs', 'levels', 'residencies',
            'selectedPeriodId', 'selectedCollegeId', 'selectedProgramId', 'selectedLevel', 'selectedResidency',
            'tuitionRate', 'feeSchedules', 'notes'
        ));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'academic_period_id' => 'required|exists:academic_period,id',
            'college_id' => 'required|exists:college,id',
            'program_id' => 'nullable|exists:program_of_study,Program_of_Study_ID',
            'academic_level' => 'required|string',
            'residency_status' => 'required|string',
            'schedules' => 'required|array',
            'schedules.*.type' => 'required|string',
            'schedules.*.value' => 'required|numeric',
            'schedules.*.note_id' => 'nullable|exists:tuition_notes,id',
        ]);

        $tuitionRate = TuitionRate::updateOrCreate([
            'academic_period_id' => $data['academic_period_id'],
            'college_id' => $data['college_id'],
            'program_id' => $data['program_id'] ?: null,
            'academic_level' => $data['academic_level'],
            'residency_status' => $data['residency_status'],
        ]);

        foreach ($data['schedules'] as $creditHour => $scheduleData) {
            FeeSchedule::updateOrCreate(
                [
                    'tuition_rate_id' => $tuitionRate->id,
                    'credit_hour' => $creditHour,
                ],
                [
                    'type' => $scheduleData['type'],
                    'value' => $scheduleData['value'],
                    'tuition_note_id' => $scheduleData['note_id'] ?: null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Tuition grid updated successfully.');
    }
}
