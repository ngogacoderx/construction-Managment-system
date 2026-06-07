@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($equipment) ? 'Edit' : 'Create' }} Equipment</h1>
    <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ isset($equipment) ? route('equipment.update', $equipment) : route('equipment.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($equipment)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $equipment->name ?? '') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Type</label>
                    <input type="text" name="type" class="form-control" value="{{ old('type', $equipment->type ?? '') }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Model</label>
                    <input type="text" name="model" class="form-control" value="{{ old('model', $equipment->model ?? '') }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Serial Number</label>
                    <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $equipment->serial_number ?? '') }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        @foreach(['available','in_use','maintenance','retired'] as $s)
                            <option value="{{ $s }}" {{ old('status', $equipment->status ?? '') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $equipment->quantity ?? 1) }}" min="1" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Purchase Cost</label>
                    <input type="number" step="0.01" name="purchase_cost" class="form-control" value="{{ old('purchase_cost', $equipment->purchase_cost ?? '') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', $equipment->purchase_date ?? '') }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Project</label>
                    <select name="project_id" class="form-select">
                        <option value="">None</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id', $equipment->project_id ?? '') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $equipment->notes ?? '') }}</textarea>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if(isset($equipment) && $equipment->image_path)
                        <div class="mt-2">
                            <img src="{{ Storage::url($equipment->image_path) }}" alt="{{ $equipment->name }}" style="max-height:120px;border-radius:4px;">
                            <small class="text-muted d-block">Current image. Upload a new one to replace.</small>
                        </div>
                    @endif
                </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($equipment) ? 'Save' : 'Add' }}</button>
        </form>
    </div>
</div>
@endsection
