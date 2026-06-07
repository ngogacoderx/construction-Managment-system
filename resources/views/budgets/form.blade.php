@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($budget) ? 'Edit' : 'Create' }} Budget</h1>
    <a href="/budgets" class="btn btn-outline-secondary">← Back to Budgets</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ isset($budget) ? '/budgets/' . $budget->id : '/budgets' }}" method="POST">
            @csrf
            @if(isset($budget)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_id" class="form-label">Project *</label>
                    <select id="project_id" name="project_id" class="form-select" required>
                        <option value="">Choose a project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (isset($budget) && $budget->project_id == $project->id) || $selectedProjectId == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label">Category *</label>
                    <input type="text" id="category" name="category" value="{{ $budget->category ?? old('category') }}" class="form-control" placeholder="e.g. Materials, Labor, Equipment" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ $budget->description ?? old('description') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="budgeted_amount" class="form-label">Budgeted Amount ($) *</label>
                    <input type="number" id="budgeted_amount" name="budgeted_amount" step="0.01" min="0" value="{{ $budget->budgeted_amount ?? old('budgeted_amount') }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="used_amount" class="form-label">Spent Amount ($) *</label>
                    <input type="number" id="used_amount" name="used_amount" step="0.01" min="0" value="{{ $budget->used_amount ?? old('used_amount') }}" class="form-control" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">{{ isset($budget) ? 'Save' : 'Add' }} Budget</button>
                    <a href="/budgets" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
