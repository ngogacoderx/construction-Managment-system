@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Vendors</h1>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('vendors.create') }}" class="btn btn-primary">Create Vendor</a>
    @endif
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vendors as $vendor)
                    <tr>
                        <td>{{ $vendor->name }}</td>
                        <td>{{ $vendor->contact_person ?? '—' }}</td>
                        <td>{{ $vendor->email ?? '—' }}</td>
                        <td>{{ $vendor->phone ?? '—' }}</td>
                        <td>{{ $vendor->category ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $vendor->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($vendor->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('vendors.show', $vendor) }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No vendors yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $vendors->links() }}
    </div>
</div>
@endsection
