@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $team->name }}</h1>
    <a href="/teams" class="btn btn-outline-secondary">← Back to Teams</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Team Info</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Project</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $team->project->name }}</dd>
                    <dt class="col-sm-4 text-muted">Team Lead</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $team->lead->name }}</dd>
                    <dt class="col-sm-4 text-muted">Members</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $team->members->count() }}</dd>
                </dl>
                @if($team->description)
                <hr>
                <p>{{ $team->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Team Members</div>
            <div class="card-body p-0">
                @if($team->members->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($team->members as $member)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-semibold">{{ $member->user->name }}</span>
                                    <div class="small text-muted">{{ $member->position ?? 'Member' }}</div>
                                </div>
                                @if($member->skills)
                                    <div>
                                        @foreach((array)$member->skills as $skill)
                                            <span class="badge bg-info">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="p-3 text-muted">No members in this team.</div>
                @endif
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="/teams/{{ $team->id }}/edit" class="btn btn-warning">Edit Team</a>
            <form action="/teams/{{ $team->id }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
