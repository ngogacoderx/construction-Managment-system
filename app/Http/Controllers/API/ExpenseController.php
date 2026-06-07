<?php

namespace App\Http\Controllers\API;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ExpenseController extends BaseController
{
    public function index($projectId): JsonResponse
    {
        $expenses = Expense::where('project_id', $projectId)
            ->with('submittedBy', 'task')
            ->get();
        return $this->sendResponse($expenses);
    }

    public function show($projectId, $id): JsonResponse
    {
        $expense = Expense::where('project_id', $projectId)
            ->with('submittedBy', 'task')
            ->find($id);

        if (!$expense) {
            return $this->sendError('Expense not found', 404);
        }

        return $this->sendResponse($expense);
    }

    public function store(Request $request, $projectId): JsonResponse
    {
        $validated = $request->validate([
            'task_id' => 'nullable|exists:tasks,id',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
            'expense_date' => 'required|date',
            'submitted_by' => 'required|exists:users,id',
        ]);

        $validated['project_id'] = $projectId;
        $expense = Expense::create($validated);

        return $this->sendResponse($expense, 'Expense created successfully', 201);
    }

    public function update(Request $request, $projectId, $id): JsonResponse
    {
        $expense = Expense::where('project_id', $projectId)->find($id);

        if (!$expense) {
            return $this->sendError('Expense not found', 404);
        }

        $validated = $request->validate([
            'category' => 'sometimes|string',
            'amount' => 'sometimes|numeric|min:0',
            'description' => 'sometimes|string',
            'expense_date' => 'sometimes|date',
            'status' => 'sometimes|in:pending,approved,rejected',
        ]);

        $expense->update($validated);
        return $this->sendResponse($expense, 'Expense updated successfully');
    }

    public function destroy($projectId, $id): JsonResponse
    {
        $expense = Expense::where('project_id', $projectId)->find($id);

        if (!$expense) {
            return $this->sendError('Expense not found', 404);
        }

        $expense->delete();
        return $this->sendResponse([], 'Expense deleted successfully');
    }
}
