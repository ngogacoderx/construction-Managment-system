@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($expense) ? 'Edit' : 'Submit' }} Expense</h1>
    <a href="/expenses" class="btn btn-outline-secondary">← Back to Expenses</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ isset($expense) ? '/expenses/' . $expense->id : '/expenses' }}" method="POST">
            @csrf
            @if(isset($expense)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_id" class="form-label">Project *</label>
                    <select id="project_id" name="project_id" class="form-select" required
                        onchange="window.location = this.value ? '/expenses/create?project_id=' + this.value : '/expenses/create'">
                        <option value="">Choose a project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (isset($expense) && $expense->project_id == $project->id) || $selectedProjectId == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="task_id" class="form-label">Task (optional)</label>
                    <select id="task_id" name="task_id" class="form-select">
                        <option value="">No specific task</option>
                        @foreach($tasks as $task)
                            <option value="{{ $task->id }}" {{ (isset($expense) && $expense->task_id == $task->id) ? 'selected' : '' }}>{{ $task->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label">Category *</label>
                    <input type="text" id="category" name="category" value="{{ $expense->category ?? old('category') }}" class="form-control" placeholder="e.g. Materials, Labor, Equipment" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="amount" class="form-label">Amount ($) *</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" value="{{ $expense->amount ?? old('amount') }}" class="form-control" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ $expense->description ?? old('description') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="expense_date" class="form-label">Expense Date *</label>
                    <input type="date" id="expense_date" name="expense_date" value="{{ isset($expense) ? $expense->expense_date->format('Y-m-d') : old('expense_date', date('Y-m-d')) }}" class="form-control" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">{{ isset($expense) ? 'Save' : 'Submit' }} Expense</button>
                    <a href="/expenses" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
