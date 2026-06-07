@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Change Orders</h1>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('change-orders.create') }}" class="btn btn-primary">Create Change Order</a>
    @endif
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Project</th>
                        <th>Request Date</th>
                        <th>Cost Change</th>
                        <th>Schedule Impact</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($changeOrders as $order)
                    <tr>
                        <td>{{ $order->title }}</td>
                        <td>{{ $order->project->name }}</td>
                        <td>{{ $order->request_date->format('M d, Y') }}</td>
                        <td class="{{ $order->cost_change >= 0 ? 'text-danger' : 'text-success' }}">
                            ${{ number_format($order->cost_change, 2) }}
                        </td>
                        <td>{{ $order->schedule_impact_days }} days</td>
                        <td>
                            <span class="badge bg-{{ $order->status === 'approved' ? 'success' : ($order->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('change-orders.show', $order) }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('change-orders.edit', $order) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No change orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $changeOrders->links() }}
    </div>
</div>
@endsection
