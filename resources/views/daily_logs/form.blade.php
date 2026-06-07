@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($dailyLog) ? 'Edit' : 'Create' }} Daily Log</h1>
    <a href="{{ route('daily-logs.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ isset($dailyLog) ? route('daily-logs.update', $dailyLog) : route('daily-logs.store') }}" method="POST">
            @csrf
            @if(isset($dailyLog)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Project *</label>
                    <select name="project_id" class="form-select" required>
                        <option value="">Choose Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id', $dailyLog->project_id ?? '') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date *</label>
                    <input type="date" name="log_date" class="form-control" value="{{ old('log_date', $dailyLog->log_date ?? '') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Workers on Site *</label>
                    <input type="number" name="workers_on_site" class="form-control" value="{{ old('workers_on_site', $dailyLog->workers_on_site ?? 0) }}" min="0" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Weather Conditions</label>
                    <input type="text" name="weather_conditions" class="form-control" value="{{ old('weather_conditions', $dailyLog->weather_conditions ?? '') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Equipment Used</label>
                    <input type="text" name="equipment_used" class="form-control" value="{{ old('equipment_used', $dailyLog->equipment_used ?? '') }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Work Description *</label>
                    <textarea name="work_description" class="form-control" rows="3" required>{{ old('work_description', $dailyLog->work_description ?? '') }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Materials Received</label>
                    <textarea name="materials_received" class="form-control" rows="2">{{ old('materials_received', $dailyLog->materials_received ?? '') }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Issues / Notes</label>
                    <textarea name="issues_notes" class="form-control" rows="2">{{ old('issues_notes', $dailyLog->issues_notes ?? '') }}</textarea>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Plans for Tomorrow</label>
                    <textarea name="plans_for_tomorrow" class="form-control" rows="2">{{ old('plans_for_tomorrow', $dailyLog->plans_for_tomorrow ?? '') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($dailyLog) ? 'Save' : 'Add' }}</button>
        </form>
    </div>
</div>
@endsection
