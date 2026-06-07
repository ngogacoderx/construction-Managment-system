@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">{{ $project->name }}</h1>
        <p class="text-muted small">Timeline: {{ $minDate->format('M d, Y') }} - {{ $maxDate->format('M d, Y') }}</p>
    </div>
    <a href="/projects/{{ $project->id }}" class="btn btn-outline-secondary">← Back to Project</a>
</div>

<div class="card shadow-sm">
    <div class="card-body overflow-auto">
        <div style="min-width:800px">
            <div class="d-flex border-bottom pb-2 mb-2" style="margin-left:300px">
                @foreach($weekHeaders as $week)
                    <div class="text-center small text-muted fw-semibold" style="width:60px">{{ $week->format('M d') }}</div>
                @endforeach
            </div>
            @foreach($tasks as $task)
            <div class="d-flex align-items-center mb-2" style="min-height:36px">
                <div class="text-truncate pe-2" style="width:300px;font-size:13px">
                    <span class="fw-semibold">{{ $task->name }}</span>
                </div>
                <div class="position-relative" style="flex:1">
                    @php
                        $totalDays = $maxDate->diffInDays($minDate) ?: 1;
                        $taskStart = max($task->start_date, $minDate);
                        $taskEnd = min($task->due_date, $maxDate);
                        $leftPct = $minDate->diffInDays($taskStart) / $totalDays * 100;
                        $widthPct = max($taskStart->diffInDays($taskEnd) + 1, 1) / $totalDays * 100;
                    @endphp
                    <div class="position-absolute rounded" style="left:{{ $leftPct }}%;width:{{ $widthPct }}%;height:24px;background:{{ $task->status === 'completed' ? '#10b981' : ($task->status === 'in_progress' ? '#3b82f6' : ($task->status === 'on_hold' ? '#f59e0b' : '#e5e7eb')) }};top:6px" title="{{ $task->name }}"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
