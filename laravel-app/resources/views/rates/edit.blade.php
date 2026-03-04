@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-isu-cardinal text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Edit Tuition Rate Grid</h4>
        @if($selectedPeriodId && $selectedCollegeId && $selectedLevel && $selectedResidency)
            <span class="badge bg-light text-dark">Editing Combination</span>
        @else
            <span class="badge bg-secondary">Select Combination to Load</span>
        @endif
    </div>
    <div class="card-body bg-light">
        <form method="GET" action="{{ route('rates.edit') }}">
            <div class="row g-3">
                <div class="col-md-2">
                    <label>Term</label>
                    <select name="period_id" class="form-select" required>
                        <option value="">Select Term</option>
                        @foreach($periods as $period)
                            <option value="{{ $period->id }}" {{ (string)$selectedPeriodId === (string)$period->id ? 'selected' : '' }}>{{ $period->Name ?: $period->Academic_Period }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Level</label>
                    <select name="academic_level" class="form-select" required>
                        <option value="">Select Level</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->value }}" {{ $selectedLevel === $level->value ? 'selected' : '' }}>{{ $level->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Residency</label>
                    <select name="residency_status" class="form-select" required>
                        <option value="">Select Residency</option>
                        @foreach($residencies as $residency)
                            <option value="{{ $residency->value }}" {{ $selectedResidency === $residency->value ? 'selected' : '' }}>{{ $residency->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>College</label>
                    <select name="college_id" class="form-select" required>
                        <option value="">Select College</option>
                        @foreach($colleges as $college)
                            <option value="{{ $college->id }}" {{ (string)$selectedCollegeId === (string)$college->id ? 'selected' : '' }}>{{ $college->Academic_Unit_Name ?: $college->Abbreviation }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Program (Optional Override)</label>
                    <select name="program_id" class="form-select">
                        <option value="">-- Apply to Entire College --</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->Program_of_Study_ID }}" {{ (string)$selectedProgramId === (string)$program->Program_of_Study_ID ? 'selected' : '' }}>{{ $program->Program_Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 text-end mt-3">
                    @if($selectedPeriodId && $selectedCollegeId && $selectedLevel && $selectedResidency)
                        <a href="{{ route('rates.edit') }}" class="btn btn-outline-secondary me-2">Clear Selection</a>
                    @endif
                    <button type="submit" class="btn btn-secondary">Load Grid</button>
                </div>
            </div>
        </form>
    </div>
</div>

@if($selectedPeriodId && $selectedCollegeId && $selectedLevel && $selectedResidency)
<form method="POST" action="{{ route('rates.update') }}">
    @csrf
    <input type="hidden" name="academic_period_id" value="{{ $selectedPeriodId }}">
    <input type="hidden" name="college_id" value="{{ $selectedCollegeId }}">
    <input type="hidden" name="program_id" value="{{ $selectedProgramId }}">
    <input type="hidden" name="academic_level" value="{{ $selectedLevel }}">
    <input type="hidden" name="residency_status" value="{{ $selectedResidency }}">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-isu-gold text-dark d-flex justify-content-between align-items-center">
            <h5 class="mb-0">1-12 Credit Hour Grid</h5>
            <div>
                <input type="number" id="bulkMultiplier" class="form-control d-inline-block w-auto" placeholder="0.75" step="0.01">
                <button type="button" class="btn btn-sm btn-dark" onclick="applyBulkMultiplier()">Bulk Apply Multiplier (1-11)</button>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="10%" class="text-center">Credits</th>
                        <th width="20%">Type</th>
                        <th width="20%">Value</th>
                        <th width="20%">Footnote</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i = 1; $i <= 12; $i++)
                        @php
                            $label = $i == 12 ? '12 or more' : $i;
                            $schedule = $feeSchedules[$i] ?? null;
                            $defaultType = $i == 12 ? 'base' : 'multiplier';
                            $type = $schedule ? $schedule->type->value : $defaultType;
                            $val = $schedule ? $schedule->value : '';
                            $noteId = $schedule ? $schedule->tuition_note_id : '';
                        @endphp
                        <tr>
                            <td class="align-middle fw-bold text-center">{{ $label }}</td>
                            <td>
                                <select name="schedules[{{ $i }}][type]" class="form-select schedule-type" id="type_{{ $i }}">
                                    @foreach(\App\Enums\FeeScheduleType::cases() as $fType)
                                        <option value="{{ $fType->value }}" {{ $type == $fType->value ? 'selected' : '' }}>{{ $fType->label() }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="schedules[{{ $i }}][value]" id="val_{{ $i }}" class="form-control schedule-value" value="{{ $val }}" step="0.01" required>
                                </div>
                            </td>
                            <td>
                                <select name="schedules[{{ $i }}][note_id]" class="form-select">
                                    <option value="">-- No Note --</option>
                                    @foreach($notes as $note)
                                        <option value="{{ $note->id }}" {{ (string)$noteId === (string)$note->id ? 'selected' : '' }}>[{{ $note->symbol }}] {{ Str::limit($note->content, 30) }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
        <div class="card-footer text-end">
            <button type="submit" class="btn btn-isu-cardinal btn-lg">Save Changes</button>
        </div>
    </div>
</form>
@else
<div class="alert alert-info text-center">
    Please select a Term, Level, Residency, and College to load or create a tuition rate grid.
</div>
@endif

@endsection

@push('scripts')
<script>
    function applyBulkMultiplier() {
        const mult = document.getElementById('bulkMultiplier').value;
        if (!mult) return alert("Please enter a multiplier value.");

        for (let i = 1; i <= 11; i++) {
            document.getElementById(`type_${i}`).value = 'multiplier';
            document.getElementById(`val_${i}`).value = mult;
        }
    }
</script>
@endpush
