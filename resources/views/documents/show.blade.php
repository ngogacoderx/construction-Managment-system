@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $document->name }}</h1>
    <a href="/documents" class="btn btn-outline-secondary">← Back to Documents</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Document Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Project</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $document->project->name }}</dd>
                    <dt class="col-sm-4 text-muted">Category</dt>
                    <dd class="col-sm-8">{{ $document->category ?? 'Uncategorized' }}</dd>
                    <dt class="col-sm-4 text-muted">File Type</dt>
                    <dd class="col-sm-8"><span class="badge bg-secondary text-uppercase">{{ $document->file_type }}</span></dd>
                    <dt class="col-sm-4 text-muted">File Size</dt>
                    <dd class="col-sm-8">
                        @if($document->file_size > 1048576)
                            {{ number_format($document->file_size / 1048576, 1) }} MB
                        @else
                            {{ number_format($document->file_size / 1024, 1) }} KB
                        @endif
                    </dd>
                    <dt class="col-sm-4 text-muted">Uploaded By</dt>
                    <dd class="col-sm-8">{{ $document->uploadedBy->name }}</dd>
                    <dt class="col-sm-4 text-muted">Version</dt>
                    <dd class="col-sm-8">{{ $document->version }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Description</div>
            <div class="card-body">
                <p>{{ $document->description ?? 'No description provided' }}</p>
                <a href="/documents/{{ $document->id }}/download" class="btn btn-primary">Download File</a>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            @if(auth()->user()->isAdmin())
            <a href="/documents/{{ $document->id }}/edit" class="btn btn-warning">Edit Document</a>
            <form action="/documents/{{ $document->id }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
