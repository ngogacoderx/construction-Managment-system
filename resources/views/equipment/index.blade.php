@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Equipment</h1>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('equipment.create') }}" class="btn btn-primary">Create Equipment</a>
    @endif
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Model</th>
                        <th>Serial #</th>
                        <th>Status</th>
                        <th>Qty</th>
                        <th>Project</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipment as $item)
                    <tr>
                        <td>
                            @if($item->image_path)
                                <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->name }}" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->type ?? '—' }}</td>
                        <td>{{ $item->model ?? '—' }}</td>
                        <td>{{ $item->serial_number ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status === 'available' ? 'success' : ($item->status === 'in_use' ? 'primary' : ($item->status === 'maintenance' ? 'warning' : 'secondary')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->project->name ?? '—' }}</td>
                        <td>
                            <a href="{{ route('equipment.show', $item) }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('equipment.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No equipment yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $equipment->links() }}
    </div>
</div>
@endsection
