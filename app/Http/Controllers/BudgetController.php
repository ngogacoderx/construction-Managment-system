<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $projectId = $request->get('project_id');
        if ($projectId) {
            $budgets = Budget::with('project')->where('project_id', $projectId)->latest()->paginate(15);
            $project = Project::findOrFail($projectId);
        } else {
            $budgets = Budget::with('project')->latest()->paginate(15);
            $project = null;
        }
        $projects = Project::orderBy('name')->get();
        return view('budgets.index', compact('budgets', 'project', 'projects'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $selectedProjectId = $request->get('project_id');
        return view('budgets.form', compact('projects', 'selectedProjectId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'category' => 'required|string|max:255',
            'budgeted_amount' => 'required|numeric|min:0',
            'spent_amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Budget::create($validated);

        return redirect('/budgets')->with('success', 'Budget created successfully!');
    }

    public function show(Budget $budget): View
    {
        $budget->load('project');
        return view('budgets.show', compact('budget'));
    }

    public function edit(Budget $budget): View
    {
        $projects = Project::orderBy('name')->get();
        return view('budgets.form', compact('budget', 'projects'));
    }

    public function update(Request $request, Budget $budget): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'sometimes|exists:projects,id',
            'category' => 'sometimes|string|max:255',
            'budgeted_amount' => 'sometimes|numeric|min:0',
            'spent_amount' => 'sometimes|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $budget->update($validated);

        return redirect("/budgets/{$budget->id}")->with('success', 'Budget updated successfully!');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        $budget->delete();
        return redirect('/budgets')->with('success', 'Budget deleted successfully!');
    }
}
