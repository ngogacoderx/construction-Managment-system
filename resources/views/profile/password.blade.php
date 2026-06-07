@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Change Password</h1>
    <a href="/profile" class="btn btn-outline-secondary">← Back to Profile</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/profile/password" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="current_password" class="form-label">Current Password *</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>

                <div class="w-100"></div>

                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">New Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label">Confirm New Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-warning">Change Password</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
