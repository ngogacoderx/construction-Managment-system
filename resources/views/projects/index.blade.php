@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Projects</h1>
    @if(auth()->user()->isAdmin())                    <a href="/projects/create" class="btn btn-primary">Create Project</a>
    @endif
</div>

<div class="row g-3">
    @forelse($projects as $project)
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <a href="/projects/{{ $project->id }}" class="fw-bold h5 text-decoration-none">{{ $project->name }}</a>
                <p class="text-muted small mt-1">{{ $project->location }}</p>

                <div class="mt-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Status:</span>
                        <span class="fw-semibold">{{ ucfirst($project->status) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Progress:</span>
                        <span class="fw-semibold">{{ $project->progress }}%</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar bg-primary" style="width: {{ $project->progress }}%"></div>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-between small text-muted">
                    <span>${{ number_format($project->budget, 0) }}</span>
                    <span>{{ $project->start_date->format('M d, Y') }} - {{ $project->end_date->format('M d, Y') }}</span>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <a href="/projects/{{ $project->id }}" class="btn btn-sm btn-outline-info">View</a>
                    @if(auth()->user()->isAdmin())
                    <a href="/projects/{{ $project->id }}/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <p class="text-muted">No projects yet.
            @if(auth()->user()->isAdmin())<a href="/projects/create">Add one</a>@endif
        </p>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $projects->links() }}
</div>
@endsection
