@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $task->name }}</h1>
    <a href="/tasks" class="btn btn-outline-secondary">← Back to Tasks</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Task Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Project</dt>
                    <dd class="col-sm-7 fw-semibold">{{ $task->project->name }}</dd>
                    <dt class="col-sm-5 text-muted">Status</dt>
                    <dd class="col-sm-7"><span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'primary' : ($task->status == 'on_hold' ? 'warning' : 'secondary')) }}">{{ str_replace('_', ' ', ucfirst($task->status)) }}</span></dd>
                    <dt class="col-sm-5 text-muted">Priority</dt>
                    <dd class="col-sm-7"><span class="badge bg-{{ $task->priority == 'critical' ? 'dark' : ($task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'info' : 'secondary')) }}">{{ ucfirst($task->priority) }}</span></dd>
                    <dt class="col-sm-5 text-muted">Start Date</dt>
                    <dd class="col-sm-7">{{ $task->start_date->format('M d, Y') }}</dd>
                    <dt class="col-sm-5 text-muted">Due Date</dt>
                    <dd class="col-sm-7">{{ $task->due_date->format('M d, Y') }}</dd>
                    <dt class="col-sm-5 text-muted">Est. Hours</dt>
                    <dd class="col-sm-7">{{ $task->estimated_hours ?? 'N/A' }}</dd>
                    <dt class="col-sm-5 text-muted">Est. Cost</dt>
                    <dd class="col-sm-7">${{ number_format($task->estimated_cost ?? 0, 2) }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Team Members</div>
            <div class="card-body">
                @if($task->assignments->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($task->assignments as $assignment)
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="fw-semibold">{{ $assignment->user->name }}</span>
                                <span class="text-muted small">{{ $assignment->role ?? 'Member' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">No assignments yet.</p>
                @endif
            </div>
        </div>

        @if($task->subtasks->count() > 0)
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Sub-tasks</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach($task->subtasks as $subtask)
                        <li class="list-group-item px-0">
                            <a href="/tasks/{{ $subtask->id }}" class="text-decoration-none">{{ $subtask->name }}</a>
                            <span class="text-muted small">({{ str_replace('_', ' ', $subtask->status) }})</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <div class="d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="/tasks/{{ $task->id }}/edit" class="btn btn-warning">Edit Task</a>
            <form action="/tasks/{{ $task->id }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>

@if($task->description)
<div class="card shadow-sm mt-4">            <div class="card-header fw-bold">Description</div>
    <div class="card-body">{{ $task->description }}</div>
</div>
@endif
@endsection
