@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Expense Details</h1>
    <a href="/expenses" class="btn btn-outline-secondary">← Back to Expenses</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Expense Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Description</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $expense->description ?? 'N/A' }}</dd>
                    <dt class="col-sm-4 text-muted">Project</dt>
                    <dd class="col-sm-8">{{ $expense->project->name }}</dd>
                    <dt class="col-sm-4 text-muted">Task</dt>
                    <dd class="col-sm-8">{{ $expense->task->name ?? 'N/A' }}</dd>
                    <dt class="col-sm-4 text-muted">Category</dt>
                    <dd class="col-sm-8">{{ $expense->category }}</dd>
                    <dt class="col-sm-4 text-muted">Amount</dt>
                    <dd class="col-sm-8 fs-5 fw-bold">${{ number_format($expense->amount, 2) }}</dd>
                    <dt class="col-sm-4 text-muted">Expense Date</dt>
                    <dd class="col-sm-8">{{ $expense->expense_date->format('M d, Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Status & Approval</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $expense->status == 'approved' ? 'success' : ($expense->status == 'rejected' ? 'danger' : 'warning') }} fs-6">{{ ucfirst($expense->status) }}</span>
                    </dd>
                    <dt class="col-sm-4 text-muted">Submitted By</dt>
                    <dd class="col-sm-8">{{ $expense->submittedBy->name }}</dd>
                    <dt class="col-sm-4 text-muted">Submitted On</dt>
                    <dd class="col-sm-8">{{ $expense->created_at->format('M d, Y g:i A') }}</dd>
                    @if($expense->rejection_reason)
                    <dt class="col-sm-4 text-muted">Rejection Reason</dt>
                    <dd class="col-sm-8 text-danger">{{ $expense->rejection_reason }}</dd>
                    @endif
                </dl>

                @if($expense->status == 'pending')
                <hr>
                <div class="d-flex gap-2">
                    @if(auth()->user()->isAdmin())
                    <form action="/expenses/{{ $expense->id }}/approve" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Approve</button>
                    </form>
                    <form action="/expenses/{{ $expense->id }}/reject" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return prompt('Rejection reason:') ? true : false">Reject</button>
                    </form>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($expense->status == 'pending')
<div class="mt-3 d-flex gap-2">
    @if(auth()->user()->isAdmin())
    <a href="/expenses/{{ $expense->id }}/edit" class="btn btn-warning">Edit Expense</a>
    <form action="/expenses/{{ $expense->id }}" method="POST" onsubmit="return confirm('Delete this expense?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete</button>
    </form>
    @endif
</div>
@endif
@endsection
