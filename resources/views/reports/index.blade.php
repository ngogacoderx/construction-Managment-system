@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Reports & Export</h1>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-2">Projects Report</h5>
                <p class="text-muted mb-3">Export all projects with status, budget, and progress details.</p>
                <a href="/reports/projects/csv" class="btn btn-primary">Download CSV →</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-2">Tasks Report</h5>
                <p class="text-muted mb-3">Export all tasks with status, priority, and timeline information.</p>
                <a href="/reports/tasks/csv" class="btn btn-primary">Download CSV →</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-2">Budget Report</h5>
                <p class="text-muted mb-3">Export budget data with spending vs allocated amounts.</p>
                <a href="/reports/budgets/csv" class="btn btn-primary">Download CSV →</a>
            </div>
        </div>
    </div>
</div>
@endsection
