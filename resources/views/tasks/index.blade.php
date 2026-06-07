@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Tasks</h1>
    @if(auth()->user()->isAdmin())                    <a href="/tasks/create" class="btn btn-primary">Create Task</a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/tasks" class="row g-3 align-items-end">
            <div class="col-auto">
                <label class="form-label small">Project</label>
                <select name="project_id" onchange="this.form.submit()" class="form-select">
                    <option value="">All</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ ($project && $project->id == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            @if($project)
                <div class="col-auto">
                    <a href="/tasks" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                        <th>Name</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                    <tr>
                        <td><a href="/tasks/{{ $task->id }}" class="fw-semibold text-decoration-none">{{ $task->name }}</a></td>
                        <td class="text-muted small">{{ $task->project->name }}</td>
                        <td>
                            <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'primary' : ($task->status == 'on_hold' ? 'warning' : ($task->status == 'cancelled' ? 'danger' : 'secondary'))) }}">
                                {{ str_replace('_', ' ', ucfirst($task->status)) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $task->priority == 'critical' ? 'dark' : ($task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'info' : 'secondary')) }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td class="small">{{ $task->due_date->format('M d, Y') }}</td>
                        <td>
                            <a href="/tasks/{{ $task->id }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="/tasks/{{ $task->id }}/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No tasks yet. @if(auth()->user()->isAdmin())<a href="/tasks/create">Add one</a>@endif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">{{ $tasks->links() }}</div>
@endsection
