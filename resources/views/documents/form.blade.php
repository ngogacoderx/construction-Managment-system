@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ isset($document) ? 'Edit' : 'Upload' }} Document</h1>
    <a href="/documents" class="btn btn-outline-secondary">← Back to Documents</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ isset($document) ? '/documents/' . $document->id : '/documents' }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($document)) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_id" class="form-label">Project *</label>
                    <select id="project_id" name="project_id" class="form-select" required>
                        <option value="">Choose a project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (isset($document) && $document->project_id == $project->id) || $selectedProjectId == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Document Name *</label>
                    <input type="text" id="name" name="name" value="{{ $document->name ?? old('name') }}" class="form-control" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ $document->description ?? old('description') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" id="category" name="category" value="{{ $document->category ?? old('category') }}" class="form-control" placeholder="e.g. Blueprint, Contract, Report">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="file" class="form-label">File {{ isset($document) ? '(Leave blank to keep existing)' : '*' }}</label>
                    <input type="file" id="file" name="file" class="form-control" {{ isset($document) ? '' : 'required' }}>
                    @if(isset($document))
                        <small class="text-muted">Current file: {{ $document->name }}.{{ $document->file_type }}</small>
                    @endif
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">{{ isset($document) ? 'Save' : 'Add' }} Document</button>
                    <a href="/documents" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
