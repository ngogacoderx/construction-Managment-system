@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Expenses</h1>
    @if(auth()->user()->isAdmin())
    <a href="/expenses/create" class="btn btn-primary">Submit Expense</a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/expenses" class="row g-3 align-items-end">
            <div class="col-auto">
                <label class="form-label small">Project</label>
                <select name="project_id" class="form-select">
                    <option value="">All</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ $projectId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Filter</button>
            </div>
            @if($projectId || $status)
                <div class="col-auto">
                    <a href="/expenses" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                        <th>Description</th>
                        <th>Project</th>
                        <th>Category</th>
                        <th class="text-end">Amount</th>
                        <th>Status</th>
                        <th>Submitted By</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td><a href="/expenses/{{ $expense->id }}" class="fw-semibold text-decoration-none">{{ $expense->description ?? 'Expense' }}</a></td>
                        <td class="small text-muted">{{ $expense->project->name }}</td>
                        <td class="small">{{ $expense->category }}</td>
                        <td class="text-end fw-semibold">${{ number_format($expense->amount, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $expense->status == 'approved' ? 'success' : ($expense->status == 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($expense->status) }}</span>
                        </td>
                        <td class="small">{{ $expense->submittedBy->name }}</td>
                        <td class="small">{{ $expense->expense_date->format('M d, Y') }}</td>
                        <td>
                            <a href="/expenses/{{ $expense->id }}" class="btn btn-sm btn-outline-info">View</a>
                            @if($expense->status == 'pending')
                                @if(auth()->user()->isAdmin())
                                <button class="expense-approve btn btn-sm btn-outline-success" data-url="/expenses/{{ $expense->id }}/approve">Approve</button>
                                <button class="expense-reject btn btn-sm btn-outline-danger" data-url="/expenses/{{ $expense->id }}/reject">Reject</button>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">No expenses yet. @if(auth()->user()->isAdmin())<a href="/expenses/create">Submit one</a>@endif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">{{ $expenses->links() }}</div>
@endsection
