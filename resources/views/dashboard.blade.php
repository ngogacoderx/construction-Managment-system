@extends('layout')

@section('content')
<div class="bg-dark text-light p-4 rounded">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Dashboard</h1>
    <div class="d-flex align-items-center gap-2">
        <a href="/notifications" class="position-relative">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            @if($notificationCount > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px">{{ $notificationCount }}</span>
            @endif
        </a>
        <span class="text-muted">{{ auth()->user()->name }}</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">All Projects</p>
                        <h3 class="text-primary mb-0">{{ $totalProjects ?? 0 }}</h3>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 p-2">🏗️</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Running Projects</p>
                        <h3 class="text-success mb-0">{{ $activeProjects ?? 0 }}</h3>
                    </div>
                    <span class="badge bg-success bg-opacity-10 p-2">✅</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Total Budget</p>
                        <h3 class="text-purple mb-0">${{ number_format($totalBudget ?? 0, 0) }}</h3>
                        <small class="text-muted">${{ number_format($totalSpent ?? 0, 0) }} used</small>
                    </div>
                    <span class="badge bg-secondary bg-opacity-10 p-2">💰</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Team Members</p>
                        <h3 class="text-warning mb-0">{{ $teamMembers ?? 0 }}</h3>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 p-2">👥</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-muted small mb-1">All Tasks</p>
                <h4 class="text-info mb-0">{{ $totalTasks ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-muted small mb-1">Pending Expenses</p>
                <h4 class="text-warning mb-0">{{ $pendingExpenses ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-muted small mb-1">Overdue Tasks</p>
                <h4 class="text-danger mb-0">{{ $overdueTasks ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-muted small mb-1">Budget Used</p>
                <h4 class="text-teal mb-0">{{ $totalBudget > 0 ? round(($totalSpent / $totalBudget) * 100, 1) : 0 }}%</h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Project State Overview</div>
            <div class="card-body">
                <div style="height:250px">
                    <canvas data-chart="doughnut"
                        data-labels='["Planning", "Active", "On Hold", "Completed", "Cancelled"]'
                        data-values='[{{ $statusCounts["planning"] }}, {{ $statusCounts["active"] }}, {{ $statusCounts["on_hold"] }}, {{ $statusCounts["completed"] }}, {{ $statusCounts["cancelled"] }}]'
                        data-bg-colors='["#f59e0b", "#3b82f6", "#ef4444", "#10b981", "#6b7280"]'>
                    </canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Monthly Spending ({{ date('Y') }})</div>
            <div class="card-body">
                <div style="height:250px">
                    <canvas data-chart-bar="bar"
                        data-labels='["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]'
                        data-values='[{{ implode(",", $monthlySpendData) }}]'
                        data-label="Approved Expenses ($)">
                    </canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                Recent Projects
                <a href="/projects" class="small">View All →</a>
            </div>
            <div class="card-body p-0">
                @if(isset($recentProjects) && count($recentProjects) > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($recentProjects as $project)
                            <li class="list-group-item">
                                <div class="border-start border-primary border-3 ps-3">
                                    <a href="/projects/{{ $project->id }}" class="fw-semibold text-decoration-none">{{ $project->name }}</a>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'planning' ? 'warning' : ($project->status == 'completed' ? 'info' : 'secondary')) }}">{{ $project->status }}</span>
                                        <small class="text-muted">{{ $project->manager->name ?? 'N/A' }}</small>
                                    </div>
                                    <div class="progress mt-2" style="height:8px">
                                        <div class="progress-bar bg-primary" style="width: {{ $project->progress }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ $project->progress }}% complete</small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="p-3 text-muted">No projects available</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                Recent Activity
                <a href="/activities" class="small">View All →</a>
            </div>
            <div class="card-body p-0">
                @if($recentActivities->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($recentActivities as $activity)
                            <li class="list-group-item">
                                <strong>{{ $activity->user->name ?? 'System' }}</strong>
                                <span class="text-muted">{{ $activity->description }}</span>
                                <small class="text-muted d-block">{{ $activity->created_at->diffForHumans() }}</small>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="p-3 text-muted">No recent activity</div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($notifications->count() > 0)
<div class="card shadow-sm mt-4">
    <div class="card-header d-flex justify-content-between align-items-center fw-bold">
        Recent Notifications
        <a href="/notifications" class="small">View All →</a>
    </div>
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            @foreach($notifications as $notification)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 small">{{ $notification->message }}</p>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    <button class="notification-mark-read btn btn-sm btn-outline-primary" data-url="/notifications/{{ $notification->id }}/read">Read</button>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif
</div>
@endsection
