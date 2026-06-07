@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Teams</h1>
    @if(auth()->user()->isAdmin())                    <a href="/teams/create" class="btn btn-primary">Create Team</a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/teams" class="row g-3 align-items-end">
            <div class="col-auto">
                <label class="form-label small">Project</label>
                <select name="project_id" onchange="this.form.submit()" class="form-select">
                    <option value="">All</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ ($project && $project->id == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            @if($project)
                <div class="col-auto">
                    <a href="/teams" class="btn btn-outline-secondary btn-sm">Clear</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($teams as $team)
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <a href="/teams/{{ $team->id }}" class="fw-bold h5 text-decoration-none">{{ $team->name }}</a>
                <p class="text-muted small mt-1">{{ $team->project->name }}</p>
                <p class="small">Lead: <span class="fw-semibold">{{ $team->lead->name }}</span></p>
                <hr>
                <a href="/teams/{{ $team->id }}" class="btn btn-sm btn-outline-info">Open →</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <p class="text-muted">No teams yet. @if(auth()->user()->isAdmin())<a href="/teams/create">Create one</a>@endif</p>
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $teams->links() }}</div>
@endsection
