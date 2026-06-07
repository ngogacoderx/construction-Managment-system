@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($team) ? 'Edit' : 'Create' }} Team</h1>
    <a href="/teams" class="btn btn-outline-secondary">← Back to Teams</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ isset($team) ? '/teams/' . $team->id : '/teams' }}" method="POST">
            @csrf
            @if(isset($team)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_id" class="form-label">Project *</label>
                    <select id="project_id" name="project_id" class="form-select" required>
                        <option value="">Choose a project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (isset($team) && $team->project_id == $project->id) || $selectedProjectId == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Team Name *</label>
                    <input type="text" id="name" name="name" value="{{ $team->name ?? old('name') }}" class="form-control" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="4" class="form-control">{{ $team->description ?? old('description') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="lead_id" class="form-label">Team Lead *</label>
                    <select id="lead_id" name="lead_id" class="form-select" required>
                        <option value="">Choose a team lead</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (isset($team) && $team->lead_id == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">{{ isset($team) ? 'Save' : 'Add' }} Team</button>
                    <a href="/teams" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
