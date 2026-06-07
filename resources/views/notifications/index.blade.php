@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Notifications</h1>
    <form action="/notifications/read-all" method="POST">
        @csrf
        <button type="submit" class="btn btn-secondary">Mark All Read</button>
    </form>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @forelse($notifications as $notification)
        <div class="border-bottom p-3 {{ $notification->is_read ? '' : 'bg-light' }}">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="mb-1">{{ $notification->message }}</p>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                @if(!$notification->is_read)
                    <button class="notification-mark-read btn btn-sm btn-outline-primary" data-url="/notifications/{{ $notification->id }}/read">Read</button>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">No notifications yet.</div>
        @endforelse
    </div>
</div>
@endsection
