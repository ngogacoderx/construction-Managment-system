@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $changeOrder->title }}</h1>
    <a href="{{ route('change-orders.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Change Order Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Project</dt>
                    <dd class="col-sm-8">{{ $changeOrder->project->name }}</dd>
                    <dt class="col-sm-4">Description</dt>
                    <dd class="col-sm-8">{{ $changeOrder->description }}</dd>
                    <dt class="col-sm-4">Cost Change</dt>
                    <dd class="col-sm-8 {{ $changeOrder->cost_change >= 0 ? 'text-danger' : 'text-success' }}">${{ number_format($changeOrder->cost_change, 2) }}</dd>
                    <dt class="col-sm-4">Schedule Impact</dt>
                    <dd class="col-sm-8">{{ $changeOrder->schedule_impact_days }} days</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $changeOrder->status === 'approved' ? 'success' : ($changeOrder->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($changeOrder->status) }}</span>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Approval Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Requested By</dt>
                    <dd class="col-sm-8">{{ $changeOrder->requested_by ?? '—' }}</dd>
                    <dt class="col-sm-4">Approved By</dt>
                    <dd class="col-sm-8">{{ $changeOrder->approved_by ?? '—' }}</dd>
                    <dt class="col-sm-4">Request Date</dt>
                    <dd class="col-sm-8">{{ $changeOrder->request_date->format('M d, Y') }}</dd>
                    <dt class="col-sm-4">Approval Date</dt>
                    <dd class="col-sm-8">{{ $changeOrder->approval_date ? $changeOrder->approval_date->format('M d, Y') : '—' }}</dd>
                </dl>
            </div>
        </div>
        @if($changeOrder->notes)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Notes</div>
            <div class="card-body">{{ $changeOrder->notes }}</div>
        </div>
        @endif
        <div class="d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('change-orders.edit', $changeOrder) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('change-orders.destroy', $changeOrder) }}" method="POST" onsubmit="return confirm('Delete this change order?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
