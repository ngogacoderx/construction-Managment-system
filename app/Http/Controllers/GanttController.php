<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\View\View;

class GanttController extends Controller
{
    public function show(Project $project): View
    {
        $project->load(['tasks' => function ($q) {
            $q->with('subtasks')->orderBy('start_date')->orderBy('due_date');
        }]);

        $taskDates = [];
        $minDate = $project->start_date->copy();
        $maxDate = $project->end_date->copy();

        foreach ($project->tasks as $task) {
            if ($task->start_date < $minDate) $minDate = $task->start_date->copy();
            if ($task->due_date > $maxDate) $maxDate = $task->due_date->copy();
        }

        $tasks = $project->tasks;

        $totalDays = $minDate->diffInDays($maxDate) ?: 1;
        $weekHeaders = [];
        $cursor = $minDate->copy()->startOfWeek();
        while ($cursor <= $maxDate) {
            $weekHeaders[] = $cursor->copy();
            $cursor->addWeek();
        }

        return view('gantt.show', compact('project', 'tasks', 'minDate', 'maxDate', 'totalDays', 'weekHeaders'));
    }
}
