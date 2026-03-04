@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mt-5">
            <div class="card-header bg-isu-cardinal text-white">
                <h4 class="mb-0">Term Rollover</h4>
            </div>
            <div class="card-body bg-light">
                <p class="text-muted">Clone all Tuition Rates, Fee Schedules, and Tuition Notes from a previous academic term to a new one. The target term must be completely empty.</p>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('rollover.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">From Term (Source)</label>
                        <select name="from_period_id" class="form-select" required>
                            <option value="">-- Select Source Term --</option>
                            @foreach($periods as $period)
                                <option value="{{ $period->id }}">{{ $period->Name ?: $period->Academic_Period }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="text-center my-3">
                        <i class="fs-4">⬇️</i>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">To Term (Target)</label>
                        <select name="to_period_id" class="form-select" required>
                            <option value="">-- Select Target Term --</option>
                            @foreach($periods as $period)
                                <option value="{{ $period->id }}">{{ $period->Name ?: $period->Academic_Period }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-danger d-block mt-1">Warning: The target term must not have any existing tuition rates configured.</small>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-isu-cardinal btn-lg" onclick="return confirm('Are you sure you want to clone all data to the selected term?')">Execute Term Rollover</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
