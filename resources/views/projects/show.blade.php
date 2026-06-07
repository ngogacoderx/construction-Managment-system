@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $project->name }}</h1>
    <a href="/projects" class="btn btn-outline-secondary">← Back to Projects</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Project Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8 fw-semibold">{{ ucfirst($project->status) }}</dd>

                    <dt class="col-sm-4 text-muted">Manager</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $project->manager->name }}</dd>

                    <dt class="col-sm-4 text-muted">Location</dt>
                    <dd class="col-sm-8">{{ $project->location }}</dd>

                    <dt class="col-sm-4 text-muted">Start Date</dt>
                    <dd class="col-sm-8">{{ $project->start_date->format('M d, Y') }}</dd>

                    <dt class="col-sm-4 text-muted">End Date</dt>
                    <dd class="col-sm-8">{{ $project->end_date->format('M d, Y') }}</dd>

                    <dt class="col-sm-4 text-muted">Budget</dt>
                    <dd class="col-sm-8 fw-semibold fs-5">${{ number_format($project->budget, 2) }}</dd>

                    <dt class="col-sm-4 text-muted">Progress</dt>
                    <dd class="col-sm-8">
                        <div class="progress" style="height:10px">
                            <div class="progress-bar bg-primary" style="width: {{ $project->progress }}%"></div>
                        </div>
                        <span class="fw-semibold">{{ $project->progress }}%</span>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Quick Stats</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-4 text-center">
                        <p class="text-muted small mb-1">Teams</p>
                        <h3>{{ $project->teams()->count() }}</h3>
                    </div>
                    <div class="col-4 text-center">
                        <p class="text-muted small mb-1">Tasks</p>
                        <h3>{{ $project->tasks()->count() }}</h3>
                    </div>
                    <div class="col-4 text-center">
                        <p class="text-muted small mb-1">Documents</p>
                        <h3>{{ $project->documents()->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Description</div>
            <div class="card-body">{{ $project->description ?? 'No description provided' }}</div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            @if(auth()->user()->isAdmin())
            <a href="/projects/{{ $project->id }}/edit" class="btn btn-warning">Edit Project</a>
            @endif
            <a href="/projects/{{ $project->id }}/gantt" class="btn btn-success">View Gantt Chart</a>
            <a href="/kanban?project_id={{ $project->id }}" class="btn btn-info text-white">Task Board</a>
            @if(auth()->user()->isAdmin())
            <form action="/projects/{{ $project->id }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
