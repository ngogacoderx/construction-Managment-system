<?php

namespace App\Http\Controllers\API;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends BaseController
{
    public function index($projectId): JsonResponse
    {
        $tasks = Task::where('project_id', $projectId)
            ->with('assignments', 'assignedUsers')
            ->get();
        return $this->sendResponse($tasks);
    }

    public function show($projectId, $id): JsonResponse
    {
        $task = Task::where('project_id', $projectId)
            ->with('assignments', 'assignedUsers', 'subtasks', 'expenses')
            ->find($id);

        if (!$task) {
            return $this->sendError('Task not found', 404);
        }

        return $this->sendResponse($task);
    }

    public function store(Request $request, $projectId): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'parent_task_id' => 'nullable|exists:tasks,id',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after:start_date',
            'estimated_hours' => 'nullable|integer|min:0',
            'estimated_cost' => 'nullable|numeric|min:0',
            'priority' => 'required|in:low,medium,high,critical',
        ]);

        $validated['project_id'] = $projectId;
        $task = Task::create($validated);

        return $this->sendResponse($task, 'Task created successfully', 201);
    }

    public function update(Request $request, $projectId, $id): JsonResponse
    {
        $task = Task::where('project_id', $projectId)->find($id);

        if (!$task) {
            return $this->sendError('Task not found', 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed,blocked',
            'progress' => 'sometimes|integer|min:0|max:100',
            'actual_hours' => 'sometimes|integer|min:0',
            'start_date' => 'sometimes|date',
            'due_date' => 'sometimes|date',
            'priority' => 'sometimes|in:low,medium,high,critical',
        ]);

        $task->update($validated);
        return $this->sendResponse($task, 'Task updated successfully');
    }

    public function destroy($projectId, $id): JsonResponse
    {
        $task = Task::where('project_id', $projectId)->find($id);

        if (!$task) {
            return $this->sendError('Task not found', 404);
        }

        $task->delete();
        return $this->sendResponse([], 'Task deleted successfully');
    }
}
