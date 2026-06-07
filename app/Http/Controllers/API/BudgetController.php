<?php

namespace App\Http\Controllers\API;

use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BudgetController extends BaseController
{
    public function index($projectId): JsonResponse
    {
        $budgets = Budget::where('project_id', $projectId)->get();
        return $this->sendResponse($budgets);
    }

    public function show($projectId, $id): JsonResponse
    {
        $budget = Budget::where('project_id', $projectId)->find($id);

        if (!$budget) {
            return $this->sendError('Budget not found', 404);
        }

        return $this->sendResponse($budget);
    }

    public function store(Request $request, $projectId): JsonResponse
    {
        $validated = $request->validate([
            'category' => 'required|string',
            'budgeted_amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['project_id'] = $projectId;
        $budget = Budget::create($validated);

        return $this->sendResponse($budget, 'Budget created successfully', 201);
    }

    public function update(Request $request, $projectId, $id): JsonResponse
    {
        $budget = Budget::where('project_id', $projectId)->find($id);

        if (!$budget) {
            return $this->sendError('Budget not found', 404);
        }

        $validated = $request->validate([
            'category' => 'sometimes|string',
            'budgeted_amount' => 'sometimes|numeric|min:0',
            'spent_amount' => 'sometimes|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $budget->update($validated);
        return $this->sendResponse($budget, 'Budget updated successfully');
    }

    public function destroy($projectId, $id): JsonResponse
    {
        $budget = Budget::where('project_id', $projectId)->find($id);

        if (!$budget) {
            return $this->sendError('Budget not found', 404);
        }

        $budget->delete();
        return $this->sendResponse([], 'Budget deleted successfully');
    }
}
