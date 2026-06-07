@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">My Profile</h1>
    <a href="/profile/edit" class="btn btn-primary">Edit Profile</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Account Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Name</dt>
                    <dd class="col-sm-8 fw-semibold">{{ auth()->user()->name }}</dd>
                    <dt class="col-sm-4 text-muted">Email</dt>
                    <dd class="col-sm-8">{{ auth()->user()->email }}</dd>
                    <dt class="col-sm-4 text-muted">Phone</dt>
                    <dd class="col-sm-8">{{ auth()->user()->phone ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">Department</dt>
                    <dd class="col-sm-8">{{ auth()->user()->department ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">Role</dt>
                    <dd class="col-sm-8">{{ auth()->user()->role->name ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">Member Since</dt>
                    <dd class="col-sm-8">{{ auth()->user()->created_at->format('M d, Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Quick Links</div>
            <div class="card-body">
                <div class="d-flex flex-column gap-2">
                    <a href="/profile/edit" class="btn btn-outline-primary">Edit Profile</a>
                    <a href="/profile/password" class="btn btn-outline-warning">Change Password</a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header fw-bold">Statistics</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-6 text-muted">Assigned Tasks</dt>
                    <dd class="col-sm-6">{{ auth()->user()->taskAssignments()->count() }}</dd>
                    <dt class="col-sm-6 text-muted">Team Memberships</dt>
                    <dd class="col-sm-6">{{ auth()->user()->teamMembers()->count() }}</dd>
                    <dt class="col-sm-6 text-muted">Managed Projects</dt>
                    <dd class="col-sm-6">{{ auth()->user()->projects()->count() }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
