@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Safety Incidents</h1>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('safety-incidents.create') }}" class="btn btn-primary">Report Incident</a>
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
                        <th>Date</th>
                        <th>Severity</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidents as $incident)
                    <tr>
                        <td>{{ $incident->title }}</td>
                        <td>{{ $incident->project->name ?? '—' }}</td>
                        <td>{{ $incident->incident_date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $incident->severity === 'minor' ? 'success' : ($incident->severity === 'moderate' ? 'warning' : ($incident->severity === 'severe' ? 'danger' : 'dark')) }}">
                                {{ ucfirst($incident->severity) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $incident->status === 'open' ? 'danger' : ($incident->status === 'investigating' ? 'warning' : ($incident->status === 'resolved' ? 'success' : 'secondary')) }}">
                                {{ ucfirst($incident->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('safety-incidents.show', $incident) }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('safety-incidents.edit', $incident) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No incidents yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $incidents->links() }}
    </div>
</div>
@endsection
