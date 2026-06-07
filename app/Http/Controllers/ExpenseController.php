<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Expense::with(['project', 'task', 'submittedBy']);
        $projectId = $request->get('project_id');
        $status = $request->get('status');

        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        if ($status) {
            $query->where('status', $status);
        }

        $expenses = $query->latest()->paginate(15);
        $projects = Project::orderBy('name')->get();
        $selectedProject = $projectId ? Project::find($projectId) : null;

        return view('expenses.index', compact('expenses', 'projects', 'selectedProject', 'projectId', 'status'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $tasks = collect();
        $selectedProjectId = $request->get('project_id');

        if ($selectedProjectId) {
            $tasks = Task::where('project_id', $selectedProjectId)->orderBy('name')->get();
        }

        return view('expenses.form', compact('projects', 'tasks', 'selectedProjectId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'task_id' => 'nullable|exists:tasks,id',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'expense_date' => 'required|date',
        ]);

        $validated['submitted_by'] = Auth::id();
        $validated['status'] = 'pending';

        Expense::create($validated);

        return redirect('/expenses')->with('success', 'Expense submitted for approval!');
    }

    public function show(Expense $expense): View
    {
        $expense->load(['project', 'task', 'submittedBy']);
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense): View
    {
        if ($expense->status !== 'pending') {
            return redirect('/expenses')->with('error', 'Cannot edit a processed expense.');
        }

        $projects = Project::orderBy('name')->get();
        $tasks = Task::where('project_id', $expense->project_id)->orderBy('name')->get();
        return view('expenses.form', compact('expense', 'projects', 'tasks'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        if ($expense->status !== 'pending') {
            return redirect('/expenses')->with('error', 'Cannot edit a processed expense.');
        }

        $validated = $request->validate([
            'project_id' => 'sometimes|exists:projects,id',
            'task_id' => 'nullable|exists:tasks,id',
            'category' => 'sometimes|string|max:255',
            'amount' => 'sometimes|numeric|min:0.01',
            'description' => 'nullable|string',
            'expense_date' => 'sometimes|date',
        ]);

        $expense->update($validated);
        return redirect("/expenses/{$expense->id}")->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        if ($expense->status !== 'pending') {
            return redirect('/expenses')->with('error', 'Cannot delete a processed expense.');
        }
        $expense->delete();
        return redirect('/expenses')->with('success', 'Expense deleted successfully!');
    }

    public function approve(Expense $expense): RedirectResponse
    {
        if ($expense->status !== 'pending') {
            return redirect('/expenses')->with('error', 'Expense already processed.');
        }
        $expense->update(['status' => 'approved']);
        return redirect('/expenses')->with('success', 'Expense approved!');
    }

    public function reject(Request $request, Expense $expense): RedirectResponse
    {
        if ($expense->status !== 'pending') {
            return redirect('/expenses')->with('error', 'Expense already processed.');
        }
        $reason = $request->input('reason', $request->input('rejection_reason', ''));
        $expense->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);
        return redirect('/expenses')->with('success', 'Expense rejected.');
    }
}
