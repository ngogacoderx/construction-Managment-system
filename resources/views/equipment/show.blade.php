@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $equipment->name }}</h1>
    <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="row">
    <div class="col-md-6">
        @if($equipment->image_path)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Image</div>
            <div class="card-body text-center">
                <img src="{{ Storage::url($equipment->image_path) }}" alt="{{ $equipment->name }}" class="img-fluid rounded" style="max-height:300px;object-fit:contain;">
            </div>
        </div>
        @endif
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Type</dt>
                    <dd class="col-sm-8">{{ $equipment->type ?? '—' }}</dd>

                    <dt class="col-sm-4">Model</dt>
                    <dd class="col-sm-8">{{ $equipment->model ?? '—' }}</dd>

                    <dt class="col-sm-4">Serial #</dt>
                    <dd class="col-sm-8">{{ $equipment->serial_number ?? '—' }}</dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $equipment->status === 'available' ? 'success' : ($equipment->status === 'in_use' ? 'primary' : ($equipment->status === 'maintenance' ? 'warning' : 'secondary')) }}">
                            {{ ucfirst($equipment->status) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">Quantity</dt>
                    <dd class="col-sm-8">{{ $equipment->quantity }}</dd>

                    <dt class="col-sm-4">Project</dt>
                    <dd class="col-sm-8">{{ $equipment->project->name ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Purchase Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Purchase Cost</dt>
                    <dd class="col-sm-8">{{ $equipment->purchase_cost ? '$'.number_format($equipment->purchase_cost, 2) : '—' }}</dd>

                    <dt class="col-sm-4">Purchase Date</dt>
                    <dd class="col-sm-8">{{ $equipment->purchase_date ? $equipment->purchase_date->format('M d, Y') : '—' }}</dd>
                </dl>
            </div>
        </div>

        @if($equipment->notes)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Notes</div>
            <div class="card-body">
                {{ $equipment->notes }}
            </div>
        </div>
        @endif

        <div class="d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('equipment.edit', $equipment) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('equipment.destroy', $equipment) }}" method="POST" onsubmit="return confirm('Delete this equipment?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
