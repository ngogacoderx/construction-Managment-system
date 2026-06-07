@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($project) ? 'Edit' : 'Create' }} Project</h1>
    <a href="/projects" class="btn btn-outline-secondary">← Back to Projects</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ isset($project) ? '/projects/' . $project->id : '/projects' }}" method="POST">
            @csrf
            @if(isset($project)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Project Name *</label>
                    <input type="text" id="name" name="name" value="{{ $project->name ?? old('name') }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" id="location" name="location" value="{{ $project->location ?? old('location') }}" class="form-control">
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="4" class="form-control">{{ $project->description ?? old('description') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="manager_id" class="form-label">Manager *</label>
                    <select id="manager_id" name="manager_id" class="form-select" required>
                        <option value="">Choose a manager</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ (isset($project) && $project->manager_id == $manager->id) || old('manager_id') == $manager->id ? 'selected' : '' }}>
                                {{ $manager->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="budget" class="form-label">Budget *</label>
                    <input type="number" id="budget" name="budget" step="0.01" value="{{ $project->budget ?? old('budget') }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" value="{{ isset($project) ? $project->start_date->format('Y-m-d') : old('start_date') }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="end_date" class="form-label">End Date *</label>
                    <input type="date" id="end_date" name="end_date" value="{{ isset($project) ? $project->end_date->format('Y-m-d') : old('end_date') }}" class="form-control" required>
                </div>

                @if(isset($project))
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">State</label>
                    <select id="status" name="status" class="form-select">
                        <option value="planning" {{ $project->status == 'planning' ? 'selected' : '' }}>Planning</option>
                        <option value="active" {{ $project->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="on_hold" {{ $project->status == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                        <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $project->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="progress" class="form-label">Done (%)</label>
                    <input type="number" id="progress" name="progress" min="0" max="100" value="{{ $project->progress ?? old('progress') }}" class="form-control">
                </div>
                @endif

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">{{ isset($project) ? 'Save' : 'Add' }} Project</button>
                    <a href="/projects" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
