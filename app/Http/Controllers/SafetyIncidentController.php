<?php

namespace App\Http\Controllers;

use App\Models\SafetyIncident;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SafetyIncidentController extends Controller
{
    public function index(): View
    {
        $incidents = SafetyIncident::with('project')->latest()->paginate(15);
        return view('safety_incidents.index', compact('incidents'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('name')->get();
        return view('safety_incidents.form', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'incident_date' => 'required|date',
            'severity' => 'required|string|in:minor,moderate,severe,critical',
            'type' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'reported_by' => 'nullable|string|max:255',
            'action_taken' => 'nullable|string',
            'status' => 'required|string|in:open,investigating,resolved,closed',
        ]);

        SafetyIncident::create($validated);

        return redirect()->route('safety-incidents.index')->with('success', 'Safety incident reported successfully.');
    }

    public function show(SafetyIncident $safetyIncident): View
    {
        $safetyIncident->load('project');
        return view('safety_incidents.show', compact('safetyIncident'));
    }

    public function edit(SafetyIncident $safetyIncident): View
    {
        $projects = Project::orderBy('name')->get();
        return view('safety_incidents.form', compact('safetyIncident', 'projects'));
    }

    public function update(Request $request, SafetyIncident $safetyIncident): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'incident_date' => 'required|date',
            'severity' => 'required|string|in:minor,moderate,severe,critical',
            'type' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'reported_by' => 'nullable|string|max:255',
            'action_taken' => 'nullable|string',
            'status' => 'required|string|in:open,investigating,resolved,closed',
        ]);

        $safetyIncident->update($validated);

        return redirect()->route('safety-incidents.index')->with('success', 'Safety incident updated successfully.');
    }

    public function destroy(SafetyIncident $safetyIncident): RedirectResponse
    {
        $safetyIncident->delete();
        return redirect()->route('safety-incidents.index')->with('success', 'Safety incident deleted successfully.');
    }
}
