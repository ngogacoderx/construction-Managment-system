<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::with('manager')->latest()->paginate(12);
        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        $managers = User::where('is_active', true)->get();
        return view('projects.form', compact('managers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'manager_id' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'required|numeric|min:0',
            'location' => 'nullable|string|max:255',
        ]);

        Project::create($validated);

        return redirect('/projects')->with('success', 'Project created successfully!');
    }

    public function show(Project $project): View
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        $managers = User::where('is_active', true)->get();
        return view('projects.form', compact('project', 'managers'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'manager_id' => 'sometimes|exists:users,id',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'budget' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:planning,active,on_hold,completed,cancelled',
            'progress' => 'sometimes|integer|min:0|max:100',
            'location' => 'nullable|string|max:255',
        ]);

        $project->update($validated);

        return redirect("/projects/{$project->id}")->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return redirect('/projects')->with('success', 'Project deleted successfully!');
    }
}
