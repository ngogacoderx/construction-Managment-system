<?php

namespace App\Http\Controllers;

use App\Models\ChangeOrder;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChangeOrderController extends Controller
{
    public function index(): View
    {
        $changeOrders = ChangeOrder::with('project')->latest()->paginate(15);
        return view('change_orders.index', compact('changeOrders'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('name')->get();
        return view('change_orders.form', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'cost_change' => 'required|numeric',
            'schedule_impact_days' => 'required|integer',
            'status' => 'required|string|in:pending,approved,rejected',
            'requested_by' => 'nullable|string|max:255',
            'approved_by' => 'nullable|string|max:255',
            'request_date' => 'required|date',
            'approval_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        ChangeOrder::create($validated);

        return redirect()->route('change-orders.index')->with('success', 'Change order created successfully.');
    }

    public function show(ChangeOrder $changeOrder): View
    {
        $changeOrder->load('project');
        return view('change_orders.show', compact('changeOrder'));
    }

    public function edit(ChangeOrder $changeOrder): View
    {
        $projects = Project::orderBy('name')->get();
        return view('change_orders.form', compact('changeOrder', 'projects'));
    }

    public function update(Request $request, ChangeOrder $changeOrder): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'cost_change' => 'required|numeric',
            'schedule_impact_days' => 'required|integer',
            'status' => 'required|string|in:pending,approved,rejected',
            'requested_by' => 'nullable|string|max:255',
            'approved_by' => 'nullable|string|max:255',
            'request_date' => 'required|date',
            'approval_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $changeOrder->update($validated);

        return redirect()->route('change-orders.index')->with('success', 'Change order updated successfully.');
    }

    public function destroy(ChangeOrder $changeOrder): RedirectResponse
    {
        $changeOrder->delete();
        return redirect()->route('change-orders.index')->with('success', 'Change order deleted successfully.');
    }
}
