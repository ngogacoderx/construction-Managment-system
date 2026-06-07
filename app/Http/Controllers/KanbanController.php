<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KanbanController extends Controller
{
    public function index(Request $request): View
    {
        $projectId = $request->get('project_id');
        $projects = Project::orderBy('name')->get();
        $selectedProject = null;

        if ($projectId) {
            $selectedProject = Project::findOrFail($projectId);
            $tasks = Task::where('project_id', $projectId)->with('assignments.user')->get();
        } else {
            $tasks = collect();
        }

        $columns = [
            'pending' => ['label' => 'Pending', 'color' => 'gray'],
            'in_progress' => ['label' => 'In Progress', 'color' => 'blue'],
            'completed' => ['label' => 'Completed', 'color' => 'green'],
            'on_hold' => ['label' => 'On Hold', 'color' => 'yellow'],
        ];

        $board = [];
        foreach ($columns as $key => $col) {
            $board[$key] = [
                'label' => $col['label'],
                'color' => $col['color'],
                'tasks' => $tasks->where('status', $key),
            ];
        }

        return view('kanban.index', compact('board', 'projects', 'selectedProject', 'projectId', 'columns'));
    }

    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate(['status' => 'required|in:pending,in_progress,completed,on_hold,cancelled']);
        $task->update($validated);
        return response()->json(['success' => true]);
    }
}
