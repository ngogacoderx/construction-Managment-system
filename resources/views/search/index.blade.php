@extends('layout')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-4">Search Results</h1>
    <form action="/search" method="GET" class="row g-2">
        <div class="col">
            <input type="text" name="q" value="{{ $query }}" class="form-control form-control-lg" placeholder="Search projects, tasks, teams, documents..." autofocus minlength="2">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary btn-lg">Search</button>
        </div>
    </form>
</div>

@if(strlen($query) < 2)
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <p class="text-muted fs-5">Enter at least 2 characters to search</p>
        </div>
    </div>
@elseif($total == 0)
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <p class="text-muted fs-5">No results found for "{{ $query }}"</p>
        </div>
    </div>
@else
    <p class="text-muted mb-3">{{ $total }} result(s) for "{{ $query }}"</p>
    <div class="accordion" id="searchResults">
        @if(isset($results['projects']) && count($results['projects']) > 0)
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#projectsSection">
                    Projects ({{ count($results['projects']) }})
                </button>
            </h2>
            <div id="projectsSection" class="accordion-collapse collapse" data-bs-parent="#searchResults">
                <div class="accordion-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($results['projects'] as $project)
                        <li class="list-group-item"><a href="/projects/{{ $project->id }}" class="text-decoration-none">{{ $project->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
        @if(isset($results['tasks']) && count($results['tasks']) > 0)
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#tasksSection">
                    Tasks ({{ count($results['tasks']) }})
                </button>
            </h2>
            <div id="tasksSection" class="accordion-collapse collapse" data-bs-parent="#searchResults">
                <div class="accordion-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($results['tasks'] as $task)
                        <li class="list-group-item"><a href="/tasks/{{ $task->id }}" class="text-decoration-none">{{ $task->name }}</a> <span class="text-muted small">({{ $task->project->name }})</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
        @if(isset($results['teams']) && count($results['teams']) > 0)
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#teamsSection">
                    Teams ({{ count($results['teams']) }})
                </button>
            </h2>
            <div id="teamsSection" class="accordion-collapse collapse" data-bs-parent="#searchResults">
                <div class="accordion-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($results['teams'] as $team)
                        <li class="list-group-item"><a href="/teams/{{ $team->id }}" class="text-decoration-none">{{ $team->name }}</a> <span class="text-muted small">({{ $team->project->name }})</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </div>
@endif
@endsection
