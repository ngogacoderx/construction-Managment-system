@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($task) ? 'Edit' : 'Create' }} Task</h1>
    <a href="/tasks" class="btn btn-outline-secondary">← Back to Tasks</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ isset($task) ? '/tasks/' . $task->id : '/tasks' }}" method="POST">
            @csrf
            @if(isset($task)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_id" class="form-label">Project *</label>
                    <select id="project_id" name="project_id" class="form-select" required>
                        <option value="">Choose a project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (isset($task) && $task->project_id == $project->id) || $selectedProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Task Name *</label>
                    <input type="text" id="name" name="name" value="{{ $task->name ?? old('name') }}" class="form-control" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="4" class="form-control">{{ $task->description ?? old('description') }}</textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status *</label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="pending" {{ (isset($task) && $task->status == 'pending') ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ (isset($task) && $task->status == 'in_progress') ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ (isset($task) && $task->status == 'completed') ? 'selected' : '' }}>Completed</option>
                        <option value="on_hold" {{ (isset($task) && $task->status == 'on_hold') ? 'selected' : '' }}>On Hold</option>
                        <option value="cancelled" {{ (isset($task) && $task->status == 'cancelled') ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="priority" class="form-label">Priority *</label>
                    <select id="priority" name="priority" class="form-select" required>
                        <option value="low" {{ (isset($task) && $task->priority == 'low') ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ (isset($task) && $task->priority == 'medium') ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ (isset($task) && $task->priority == 'high') ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ (isset($task) && $task->priority == 'critical') ? 'selected' : '' }}>Critical</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="progress" class="form-label">Done (%)</label>
                    <input type="number" id="progress" name="progress" min="0" max="100" value="{{ $task->progress ?? old('progress') }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" value="{{ isset($task) ? $task->start_date->format('Y-m-d') : old('start_date') }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="due_date" class="form-label">Due Date *</label>
                    <input type="date" id="due_date" name="due_date" value="{{ isset($task) ? $task->due_date->format('Y-m-d') : old('due_date') }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="estimated_hours" class="form-label">Estimated Hours</label>
                    <input type="number" id="estimated_hours" name="estimated_hours" step="0.5" min="0" value="{{ $task->estimated_hours ?? old('estimated_hours') }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="estimated_cost" class="form-label">Estimated Cost ($)</label>
                    <input type="number" id="estimated_cost" name="estimated_cost" step="0.01" min="0" value="{{ $task->estimated_cost ?? old('estimated_cost') }}" class="form-control">
                </div>

                @if(isset($tasks) && (!isset($task) || $tasks->count() > 0))
                <div class="col-12 mb-3">
                    <label for="parent_task_id" class="form-label">Parent Task (Subtask of)</label>
                    <select id="parent_task_id" name="parent_task_id" class="form-select">
                        <option value="">None (Top-level task)</option>
                        @foreach($tasks as $t)
                            <option value="{{ $t->id }}" {{ (isset($task) && $task->parent_task_id == $t->id) ? 'selected' : '' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">{{ isset($task) ? 'Save' : 'Add' }} Task</button>
                    <a href="/tasks" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
