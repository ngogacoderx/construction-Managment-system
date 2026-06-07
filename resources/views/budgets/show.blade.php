@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $budget->category }}</h1>
    <a href="/budgets" class="btn btn-outline-secondary">← Back to Budgets</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Budget Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Project</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $budget->project->name }}</dd>
                    <dt class="col-sm-4 text-muted">Category</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $budget->category }}</dd>
                    <dt class="col-sm-4 text-muted">Budgeted</dt>
                    <dd class="col-sm-8 fs-5">${{ number_format($budget->budgeted_amount, 2) }}</dd>
                    <dt class="col-sm-4 text-muted">Spent</dt>
                    <dd class="col-sm-8 fs-5">${{ number_format($budget->used_amount, 2) }}</dd>
                    <dt class="col-sm-4 text-muted">Remaining</dt>
                    <dd class="col-sm-8 fs-5 text-{{ $budget->remaining < 0 ? 'danger' : 'success' }}">${{ number_format($budget->remaining, 2) }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Budget Overview</div>
            <div class="card-body">
                <p class="text-muted small">Utilization</p>
                <div class="progress mb-2" style="height:12px">
                    <div class="progress-bar bg-{{ $budget->utilization_percentage > 100 ? 'danger' : ($budget->utilization_percentage > 80 ? 'warning' : 'success') }}" style="width: {{ min($budget->utilization_percentage, 100) }}%"></div>
                </div>
                <h2>{{ $budget->utilization_percentage }}%</h2>
            </div>
        </div>

        @if($budget->description)
        <div class="card shadow-sm mt-4">
            <div class="card-header fw-bold">Description</div>
            <div class="card-body">{{ $budget->description }}</div>
        </div>
        @endif

        <div class="mt-3 d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="/budgets/{{ $budget->id }}/edit" class="btn btn-warning">Edit Budget</a>
            <form action="/budgets/{{ $budget->id }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
