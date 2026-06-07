@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Edit Profile</h1>
    <a href="/profile" class="btn btn-outline-secondary">← Back to Profile</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/profile" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" id="department" name="department" value="{{ old('department', auth()->user()->department) }}" class="form-control">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
