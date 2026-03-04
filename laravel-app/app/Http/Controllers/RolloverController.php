<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicPeriod;
use App\Models\TuitionRate;
use App\Models\TuitionNote;
use App\Models\FeeSchedule;
use Illuminate\Support\Facades\DB;
use Exception;

class RolloverController extends Controller
{
    public function create()
    {
        $periods = AcademicPeriod::orderBy('Start_Date', 'desc')->get();
        return view('rollover.create', compact('periods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_period_id' => 'required|exists:academic_period,id',
            'to_period_id' => 'required|exists:academic_period,id|different:from_period_id',
        ]);

        $fromPeriodId = $request->input('from_period_id');
        $toPeriodId = $request->input('to_period_id');

        // Check if To Term already has data
        $existingRatesCount = TuitionRate::where('academic_period_id', $toPeriodId)->count();
        if ($existingRatesCount > 0) {
            return back()->with('error', "The target term already has $existingRatesCount tuition rate(s) configured. Rollover aborted to prevent data loss.");
        }

        DB::beginTransaction();

        try {
            // 1. Clone Notes
            $notesMapping = []; // map old note ID to new note ID
            $oldNotes = TuitionNote::where('academic_period_id', $fromPeriodId)->get();
            foreach ($oldNotes as $note) {
                $newNote = $note->replicate();
                $newNote->academic_period_id = $toPeriodId;
                $newNote->save();
                $notesMapping[$note->id] = $newNote->id;
            }

            // 2. Clone Rates & Schedules
            $oldRates = TuitionRate::with('feeSchedules')->where('academic_period_id', $fromPeriodId)->get();
            foreach ($oldRates as $rate) {
                $newRate = $rate->replicate();
                $newRate->academic_period_id = $toPeriodId;
                $newRate->save();

                foreach ($rate->feeSchedules as $schedule) {
                    $newSchedule = $schedule->replicate();
                    $newSchedule->tuition_rate_id = $newRate->id;

                    // Remap note ID if it exists
                    if ($schedule->tuition_note_id && isset($notesMapping[$schedule->tuition_note_id])) {
                        $newSchedule->tuition_note_id = $notesMapping[$schedule->tuition_note_id];
                    }

                    $newSchedule->save();
                }
            }

            DB::commit();
            return back()->with('success', "Successfully rolled over " . $oldRates->count() . " rates and " . $oldNotes->count() . " notes to the new term.");

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', "An error occurred during rollover: " . $e->getMessage());
        }
    }
}
