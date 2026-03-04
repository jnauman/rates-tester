@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>University Base Rates Dashboard</h2>
    <a href="{{ route('rates.edit') }}" class="btn btn-isu-cardinal">Edit Grid Rates</a>
</div>

<form method="GET" action="{{ route('dashboard') }}" class="mb-4">
    <div class="row align-items-end">
        <div class="col-md-4">
            <label for="period_id" class="form-label">Select Academic Term:</label>
            <select name="period_id" id="period_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Select Term --</option>
                @foreach($periods as $period)
                    <option value="{{ $period->id }}" {{ $selectedPeriodId == $period->id ? 'selected' : '' }}>
                        {{ $period->Name ?: $period->Academic_Period }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</form>

@if($selectedPeriodId)
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th>College</th>
                    <th>Level</th>
                    <th>Residency</th>
                    <th class="text-end">Base Rate (12+ Credits)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($colleges as $college)
                    @php
                        $hasRates = false;
                    @endphp
                    @foreach(\App\Enums\AcademicLevel::cases() as $level)
                        @foreach(\App\Enums\ResidencyStatus::cases() as $residency)
                            @if(isset($baseRates[$college->id][$level->value][$residency->value]))
                                @php $hasRates = true; @endphp
                                <tr>
                                    <td>{{ $college->Academic_Unit_Name ?: $college->Abbreviation }}</td>
                                    <td>{{ $level->label() }}</td>
                                    <td>{{ $residency->label() }}</td>
                                    <td class="text-end">${{ number_format($baseRates[$college->id][$level->value][$residency->value], 2) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    @endforeach
                    @if(!$hasRates)
                        <tr>
                            <td>{{ $college->Academic_Unit_Name ?: $college->Abbreviation }}</td>
                            <td colspan="3" class="text-muted text-center">No college-level base rates configured for this term.</td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No colleges found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
<div class="alert alert-info">Please select an academic term.</div>
@endif

@endsection
