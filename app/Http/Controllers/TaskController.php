<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $projectId = $request->get('project_id');
        if ($projectId) {
            $tasks = Task::with('project')->where('project_id', $projectId)->latest()->paginate(15);
            $project = Project::findOrFail($projectId);
        } else {
            $tasks = Task::with('project')->latest()->paginate(15);
            $project = null;
        }
        $projects = Project::orderBy('name')->get();
        return view('tasks.index', compact('tasks', 'project', 'projects'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $selectedProjectId = $request->get('project_id');
        $tasks = Task::orderBy('name')->get();
        return view('tasks.form', compact('projects', 'selectedProjectId', 'tasks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed,on_hold,cancelled',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'priority' => 'required|in:low,medium,high,critical',
            'estimated_hours' => 'nullable|numeric|min:0',
            'estimated_cost' => 'nullable|numeric|min:0',
            'parent_task_id' => 'nullable|exists:tasks,id',
        ]);

        Task::create($validated);

        return redirect('/tasks')->with('success', 'Task created successfully!');
    }

    public function show(Task $task): View
    {
        $task->load(['project', 'assignments.user', 'subtasks']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $projects = Project::orderBy('name')->get();
        $tasks = Task::where('id', '!=', $task->id)->orderBy('name')->get();
        return view('tasks.form', compact('task', 'projects', 'tasks'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'sometimes|exists:projects,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed,on_hold,cancelled',
            'start_date' => 'sometimes|date',
            'due_date' => 'sometimes|date|after_or_equal:start_date',
            'progress' => 'sometimes|integer|min:0|max:100',
            'actual_hours' => 'nullable|numeric|min:0',
            'priority' => 'sometimes|in:low,medium,high,critical',
            'estimated_hours' => 'nullable|numeric|min:0',
            'estimated_cost' => 'nullable|numeric|min:0',
            'parent_task_id' => 'nullable|exists:tasks,id',
        ]);

        $task->update($validated);

        return redirect("/tasks/{$task->id}")->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();
        return redirect('/tasks')->with('success', 'Task deleted successfully!');
    }
}
