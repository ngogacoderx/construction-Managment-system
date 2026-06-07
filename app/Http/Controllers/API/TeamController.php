<?php

namespace App\Http\Controllers\API;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TeamController extends BaseController
{
    public function index($projectId): JsonResponse
    {
        $teams = Team::where('project_id', $projectId)
            ->with('lead', 'members.user')
            ->get();
        return $this->sendResponse($teams);
    }

    public function show($projectId, $id): JsonResponse
    {
        $team = Team::where('project_id', $projectId)
            ->with('lead', 'members.user')
            ->find($id);

        if (!$team) {
            return $this->sendError('Team not found', 404);
        }

        return $this->sendResponse($team);
    }

    public function store(Request $request, $projectId): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'lead_id' => 'nullable|exists:users,id',
        ]);

        $validated['project_id'] = $projectId;
        $team = Team::create($validated);

        return $this->sendResponse($team, 'Team created successfully', 201);
    }

    public function update(Request $request, $projectId, $id): JsonResponse
    {
        $team = Team::where('project_id', $projectId)->find($id);

        if (!$team) {
            return $this->sendError('Team not found', 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'description' => 'nullable|string',
            'lead_id' => 'nullable|exists:users,id',
        ]);

        $team->update($validated);
        return $this->sendResponse($team, 'Team updated successfully');
    }

    public function destroy($projectId, $id): JsonResponse
    {
        $team = Team::where('project_id', $projectId)->find($id);

        if (!$team) {
            return $this->sendError('Team not found', 404);
        }

        $team->delete();
        return $this->sendResponse([], 'Team deleted successfully');
    }
}
