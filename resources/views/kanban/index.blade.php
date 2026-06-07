@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Task Board</h1>
    @if(auth()->user()->isAdmin())
    <a href="/tasks/create" class="btn btn-primary">Create Task</a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/kanban" class="row g-3 align-items-end">
            <div class="col-auto">
                <label class="form-label small">Project</label>
                <select name="project_id" onchange="this.form.submit()" class="form-select">
                    <option value="">Choose a project</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ $projectId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

<div class="row g-3" style="overflow-x:auto;flex-wrap:nowrap">
    @foreach($board as $column => $data)
    <div class="col-md-3" style="min-width:280px">
        <div class="card shadow-sm">
            <div class="card-header fw-bold text-center bg-{{ $column === 'pending' ? 'secondary' : ($column === 'in_progress' ? 'primary' : ($column === 'completed' ? 'success' : 'warning')) }} text-white">
                {{ str_replace('_', ' ', ucfirst($column)) }}
                <span class="badge bg-light text-dark ms-1">{{ $data['tasks']->count() }}</span>
            </div>
            <div class="card-body p-2" style="min-height:200px">
                @forelse($data['tasks'] as $task)
                <div class="card mb-2 border" draggable="true" data-task-id="{{ $task->id }}">
                    <div class="card-body p-2">
                        <a href="/tasks/{{ $task->id }}" class="fw-semibold text-decoration-none small">{{ $task->name }}</a>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="badge bg-{{ $task->priority == 'critical' ? 'dark' : ($task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'info' : 'secondary')) }}" style="font-size:10px">{{ ucfirst($task->priority) }}</span>
                            <span class="small text-muted">{{ $task->due_date->format('M d') }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted small text-center py-3">No tasks</p>
                @endforelse
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
