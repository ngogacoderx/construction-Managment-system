@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Documents</h1>
    @if(auth()->user()->isAdmin())
    <a href="/documents/create" class="btn btn-primary">Upload Document</a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/documents" class="row g-3 align-items-end">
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
                    <a href="/documents" class="btn btn-outline-secondary btn-sm">Clear</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Project</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th class="text-end">Size</th>
                        <th>Uploaded By</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                    <tr>
                        <td><a href="/documents/{{ $document->id }}" class="fw-semibold text-decoration-none">{{ $document->name }}</a></td>
                        <td class="small text-muted">{{ $document->project->name }}</td>
                        <td class="small">{{ $document->category ?? '-' }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $document->file_type }}</span></td>
                        <td class="text-end small">
                            @if($document->file_size > 1048576)
                                {{ number_format($document->file_size / 1048576, 1) }} MB
                            @else
                                {{ number_format($document->file_size / 1024, 1) }} KB
                            @endif
                        </td>
                        <td class="small">{{ $document->uploadedBy->name }}</td>
                        <td>
                            <a href="/documents/{{ $document->id }}" class="btn btn-sm btn-outline-info">View</a>
                            @if(auth()->user()->isAdmin())
                            <a href="/documents/{{ $document->id }}/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No documents yet. @if(auth()->user()->isAdmin())<a href="/documents/create">Upload one</a>@endif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">{{ $documents->links() }}</div>
@endsection
