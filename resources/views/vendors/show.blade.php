@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $vendor->name }}</h1>
    <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary">← Back</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Contact Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Contact Person</dt>
                    <dd class="col-sm-8">{{ $vendor->contact_person ?? '—' }}</dd>
                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $vendor->email ?? '—' }}</dd>
                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $vendor->phone ?? '—' }}</dd>
                    <dt class="col-sm-4">Address</dt>
                    <dd class="col-sm-8">{{ $vendor->address ?? '—' }}</dd>
                    <dt class="col-sm-4">Category</dt>
                    <dd class="col-sm-8">{{ $vendor->category ?? '—' }}</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $vendor->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($vendor->status) }}</span>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        @if($vendor->notes)
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Notes</div>
            <div class="card-body">{{ $vendor->notes }}</div>
        </div>
        @endif
        <div class="d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Delete this vendor?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
