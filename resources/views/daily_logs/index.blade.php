@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Daily Logs</h1>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('daily-logs.create') }}" class="btn btn-primary">Create Daily Log</a>
    @endif
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Project</th>
                        <th>Workers</th>
                        <th>Weather</th>
                        <th>Created By</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dailyLogs as $log)
                    <tr>
                        <td>{{ $log->log_date->format('M d, Y') }}</td>
                        <td>{{ $log->project->name }}</td>
                        <td>{{ $log->workers_on_site }}</td>
                        <td>{{ Str::limit($log->weather_conditions, 30) ?? '—' }}</td>
                        <td>{{ $log->createdBy->name ?? '—' }}</td>
                        <td>
                            <a href="{{ route('daily-logs.show', $log) }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('daily-logs.edit', $log) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No daily logs yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $dailyLogs->links() }}
    </div>
</div>
@endsection
