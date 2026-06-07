@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $safetyIncident->title }}</h1>
    <a href="{{ route('safety-incidents.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Incident Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Description</dt>
                    <dd class="col-sm-8">{{ $safetyIncident->description }}</dd>
                    <dt class="col-sm-4">Date</dt>
                    <dd class="col-sm-8">{{ $safetyIncident->incident_date->format('M d, Y') }}</dd>
                    <dt class="col-sm-4">Severity</dt>
                    <dd class="col-sm-8"><span class="badge bg-{{ $safetyIncident->severity === 'minor' ? 'success' : ($safetyIncident->severity === 'moderate' ? 'warning' : ($safetyIncident->severity === 'severe' ? 'danger' : 'dark')) }}">{{ ucfirst($safetyIncident->severity) }}</span></dd>
                    <dt class="col-sm-4">Type</dt>
                    <dd class="col-sm-8">{{ $safetyIncident->type ?? '—' }}</dd>
                    <dt class="col-sm-4">Location</dt>
                    <dd class="col-sm-8">{{ $safetyIncident->location ?? '—' }}</dd>
                    <dt class="col-sm-4">Project</dt>
                    <dd class="col-sm-8">{{ $safetyIncident->project->name ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Reporting & Status</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Reported By</dt>
                    <dd class="col-sm-8">{{ $safetyIncident->reported_by ?? '—' }}</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><span class="badge bg-{{ $safetyIncident->status === 'open' ? 'danger' : ($safetyIncident->status === 'investigating' ? 'warning' : ($safetyIncident->status === 'resolved' ? 'success' : 'secondary')) }}">{{ ucfirst($safetyIncident->status) }}</span></dd>
                </dl>
            </div>
        </div>
        @if($safetyIncident->action_taken)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Action Taken</div>
            <div class="card-body">{{ $safetyIncident->action_taken }}</div>
        </div>
        @endif
        <div class="d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('safety-incidents.edit', $safetyIncident) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('safety-incidents.destroy', $safetyIncident) }}" method="POST" onsubmit="return confirm('Delete this incident?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
