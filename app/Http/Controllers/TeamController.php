<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request): View
    {
        $projectId = $request->get('project_id');
        if ($projectId) {
            $teams = Team::with(['project', 'lead'])->where('project_id', $projectId)->latest()->paginate(15);
            $project = Project::findOrFail($projectId);
        } else {
            $teams = Team::with(['project', 'lead'])->latest()->paginate(15);
            $project = null;
        }
        $projects = Project::orderBy('name')->get();
        return view('teams.index', compact('teams', 'project', 'projects'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();
        $selectedProjectId = $request->get('project_id');
        return view('teams.form', compact('projects', 'users', 'selectedProjectId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'lead_id' => 'required|exists:users,id',
        ]);

        Team::create($validated);

        return redirect('/teams')->with('success', 'Team created successfully!');
    }

    public function show(Team $team): View
    {
        $team->load(['project', 'lead', 'members.user']);
        return view('teams.show', compact('team'));
    }

    public function edit(Team $team): View
    {
        $projects = Project::orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();
        return view('teams.form', compact('team', 'projects', 'users'));
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'sometimes|exists:projects,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'lead_id' => 'sometimes|exists:users,id',
        ]);

        $team->update($validated);

        return redirect("/teams/{$team->id}")->with('success', 'Team updated successfully!');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $team->delete();
        return redirect('/teams')->with('success', 'Team deleted successfully!');
    }
}
