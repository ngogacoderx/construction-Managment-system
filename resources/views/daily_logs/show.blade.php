@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Daily Log - {{ $dailyLog->log_date->format('M d, Y') }}</h1>
    <a href="{{ route('daily-logs.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Log Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Project</dt>
                    <dd class="col-sm-8">{{ $dailyLog->project->name }}</dd>
                    <dt class="col-sm-4">Date</dt>
                    <dd class="col-sm-8">{{ $dailyLog->log_date->format('M d, Y') }}</dd>
                    <dt class="col-sm-4">Created By</dt>
                    <dd class="col-sm-8">{{ $dailyLog->createdBy->name ?? '—' }}</dd>
                    <dt class="col-sm-4">Workers</dt>
                    <dd class="col-sm-8">{{ $dailyLog->workers_on_site }}</dd>
                </dl>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Weather</div>
            <div class="card-body">{{ $dailyLog->weather_conditions ?? 'Not recorded' }}</div>
        </div>
        @if($dailyLog->equipment_used)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Equipment Used</div>
            <div class="card-body">{{ $dailyLog->equipment_used }}</div>
        </div>
        @endif
    </div>
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Work Description</div>
            <div class="card-body">{{ $dailyLog->work_description }}</div>
        </div>
        @if($dailyLog->materials_received)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Materials Received</div>
            <div class="card-body">{{ $dailyLog->materials_received }}</div>
        </div>
        @endif
        @if($dailyLog->issues_notes)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Issues / Notes</div>
            <div class="card-body">{{ $dailyLog->issues_notes }}</div>
        </div>
        @endif
        @if($dailyLog->plans_for_tomorrow)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Plans for Tomorrow</div>
            <div class="card-body">{{ $dailyLog->plans_for_tomorrow }}</div>
        </div>
        @endif
        <div class="d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('daily-logs.edit', $dailyLog) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('daily-logs.destroy', $dailyLog) }}" method="POST" onsubmit="return confirm('Delete this daily log?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
