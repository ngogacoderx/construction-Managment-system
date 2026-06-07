<?php

namespace App\Http\Controllers\API;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProjectController extends BaseController
{
    public function index(): JsonResponse
    {
        $projects = Project::with('manager', 'teams')->get();
        return $this->sendResponse($projects);
    }

    public function show($id): JsonResponse
    {
        $project = Project::with('manager', 'teams', 'tasks', 'budgets', 'documents')
            ->find($id);

        if (!$project) {
            return $this->sendError('Project not found', 404);
        }

        return $this->sendResponse($project);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'manager_id' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'required|numeric|min:0',
            'location' => 'nullable|string',
        ]);

        $project = Project::create($validated);
        return $this->sendResponse($project, 'Project created successfully', 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->sendError('Project not found', 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'description' => 'nullable|string',
            'manager_id' => 'sometimes|exists:users,id',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date',
            'budget' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:planning,active,on_hold,completed,cancelled',
            'progress' => 'sometimes|integer|min:0|max:100',
            'location' => 'nullable|string',
        ]);

        $project->update($validated);
        return $this->sendResponse($project, 'Project updated successfully');
    }

    public function destroy($id): JsonResponse
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->sendError('Project not found', 404);
        }

        $project->delete();
        return $this->sendResponse([], 'Project deleted successfully');
    }
}
