@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Activity Log</h1>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/activities" class="row g-3 align-items-end">
            <div class="col-auto">
                <label class="form-label small">Project</label>
                <select name="project_id" class="form-select">
                    <option value="">All</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ $selectedProjectId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label small">Model</label>
                <select name="model_type" class="form-select">
                    <option value="">All Models</option>
                    @foreach($modelTypes as $type)
                        <option value="{{ $type }}" {{ $selectedModelType == $type ? 'selected' : '' }}>{{ class_basename($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Filter</button>
            </div>
            @if($selectedProjectId || $selectedModelType)
                <div class="col-auto">
                    <a href="/activities" class="btn btn-outline-secondary btn-sm">Clear</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Model</th>
                        <th>Description</th>
                        <th>Date/Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                    <tr>
                        <td class="fw-semibold">{{ $activity->user->name ?? 'System' }}</td>
                        <td><span class="badge bg-info text-uppercase">{{ $activity->action }}</span></td>
                        <td class="small">{{ class_basename($activity->model_type) }} #{{ $activity->model_id }}</td>
                        <td class="small">{{ Str::limit($activity->description, 60) }}</td>
                        <td class="small text-muted">{{ $activity->created_at->format('M d, Y g:i A') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No activity found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">{{ $activities->links() }}</div>
@endsection
