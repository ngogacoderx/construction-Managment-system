@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Budgets</h1>
    @if(auth()->user()->isAdmin())
    <a href="/budgets/create" class="btn btn-primary">Create Budget</a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/budgets" class="row g-3 align-items-end">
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
                    <a href="/budgets" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                        <th>Category</th>
                        <th>Project</th>
                        <th class="text-end">Budgeted</th>
                        <th class="text-end">Spent</th>
                        <th class="text-end">Remaining</th>
                        <th>Utilization</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($budgets as $budget)
                    <tr>
                        <td><a href="/budgets/{{ $budget->id }}" class="fw-semibold text-decoration-none">{{ $budget->category }}</a></td>
                        <td class="small text-muted">{{ $budget->project->name }}</td>
                        <td class="text-end">${{ number_format($budget->budgeted_amount, 2) }}</td>
                        <td class="text-end">${{ number_format($budget->used_amount, 2) }}</td>
                        <td class="text-end fw-semibold text-{{ $budget->remaining < 0 ? 'danger' : 'success' }}">${{ number_format($budget->remaining, 2) }}</td>
                        <td style="max-width:150px">
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:8px">
                                    <div class="progress-bar bg-{{ $budget->utilization_percentage > 100 ? 'danger' : ($budget->utilization_percentage > 80 ? 'warning' : 'success') }}" style="width: {{ min($budget->utilization_percentage, 100) }}%"></div>
                                </div>
                                <span class="small text-muted">{{ $budget->utilization_percentage }}%</span>
                            </div>
                        </td>
                        <td>
                            <a href="/budgets/{{ $budget->id }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="/budgets/{{ $budget->id }}/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No budgets yet. @if(auth()->user()->isAdmin())<a href="/budgets/create">Create one</a>@endif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">{{ $budgets->links() }}</div>
@endsection
