<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\College;
use App\Models\AcademicPeriod;
use App\Models\TuitionRate;
use App\Models\FeeSchedule;
use App\Enums\FeeScheduleType;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // For simplicity, grab the most recent period or allow selection
        $periods = AcademicPeriod::orderBy('Start_Date', 'desc')->get();
        $selectedPeriodId = $request->input('period_id', $periods->first()->id ?? null);

        $colleges = College::all();

        // Fetch base rates for all colleges for the selected term
        $baseRates = [];
        if ($selectedPeriodId) {
            $rates = TuitionRate::with(['feeSchedules' => function ($query) {
                $query->where('credit_hour', 12)->where('type', FeeScheduleType::Base->value);
            }])
            ->where('academic_period_id', $selectedPeriodId)
            ->whereNull('program_id') // We just want college-level base rates for the dashboard
            ->get();

            foreach ($rates as $rate) {
                $baseSchedule = $rate->feeSchedules->first();
                $baseRates[$rate->college_id][$rate->academic_level->value][$rate->residency_status->value] = $baseSchedule ? $baseSchedule->value : null;
            }
        }

        return view('dashboard.index', compact('periods', 'selectedPeriodId', 'colleges', 'baseRates'));
    }
}
