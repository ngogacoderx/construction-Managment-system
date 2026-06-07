@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($changeOrder) ? 'Edit' : 'Create' }} Change Order</h1>
    <a href="{{ route('change-orders.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ isset($changeOrder) ? route('change-orders.update', $changeOrder) : route('change-orders.store') }}" method="POST">
            @csrf
            @if(isset($changeOrder)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $changeOrder->title ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Project *</label>
                    <select name="project_id" class="form-select" required>
                        <option value="">Choose Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id', $changeOrder->project_id ?? '') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control" rows="3" required>{{ old('description', $changeOrder->description ?? '') }}</textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Cost Change ($) *</label>
                    <input type="number" step="0.01" name="cost_change" class="form-control" value="{{ old('cost_change', $changeOrder->cost_change ?? '') }}" required>
                    <div class="form-text">Positive = cost increase, negative = decrease</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Schedule Impact (days) *</label>
                    <input type="number" name="schedule_impact_days" class="form-control" value="{{ old('schedule_impact_days', $changeOrder->schedule_impact_days ?? 0) }}" required>
                    <div class="form-text">Positive = delay, negative = acceleration</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        @foreach(['pending','approved','rejected'] as $s)
                            <option value="{{ $s }}" {{ old('status', $changeOrder->status ?? '') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Request Date *</label>
                    <input type="date" name="request_date" class="form-control" value="{{ old('request_date', $changeOrder->request_date ?? '') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Approval Date</label>
                    <input type="date" name="approval_date" class="form-control" value="{{ old('approval_date', $changeOrder->approval_date ?? '') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Requested By</label>
                    <input type="text" name="requested_by" class="form-control" value="{{ old('requested_by', $changeOrder->requested_by ?? '') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Approved By</label>
                    <input type="text" name="approved_by" class="form-control" value="{{ old('approved_by', $changeOrder->approved_by ?? '') }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $changeOrder->notes ?? '') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($changeOrder) ? 'Save' : 'Add' }}</button>
        </form>
    </div>
</div>
@endsection
