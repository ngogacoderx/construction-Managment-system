@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($safetyIncident) ? 'Edit' : 'Report' }} Safety Incident</h1>
    <a href="{{ route('safety-incidents.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ isset($safetyIncident) ? route('safety-incidents.update', $safetyIncident) : route('safety-incidents.store') }}" method="POST">
            @csrf
            @if(isset($safetyIncident)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $safetyIncident->title ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Project</label>
                    <select name="project_id" class="form-select">
                        <option value="">None</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id', $safetyIncident->project_id ?? '') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control" rows="3" required>{{ old('description', $safetyIncident->description ?? '') }}</textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Incident Date *</label>
                    <input type="date" name="incident_date" class="form-control" value="{{ old('incident_date', $safetyIncident->incident_date ?? '') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Severity *</label>
                    <select name="severity" class="form-select" required>
                        @foreach(['minor','moderate','severe','critical'] as $s)
                            <option value="{{ $s }}" {{ old('severity', $safetyIncident->severity ?? '') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        @foreach(['open','investigating','resolved','closed'] as $s)
                            <option value="{{ $s }}" {{ old('status', $safetyIncident->status ?? '') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Type</label>
                    <input type="text" name="type" class="form-control" value="{{ old('type', $safetyIncident->type ?? '') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $safetyIncident->location ?? '') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Reported By</label>
                    <input type="text" name="reported_by" class="form-control" value="{{ old('reported_by', $safetyIncident->reported_by ?? '') }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Action Taken</label>
                    <textarea name="action_taken" class="form-control" rows="3">{{ old('action_taken', $safetyIncident->action_taken ?? '') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($safetyIncident) ? 'Update' : 'Report' }}</button>
        </form>
    </div>
</div>
@endsection
