<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return view('search.index', [
                'query' => $query,
                'projects' => collect(),
                'tasks' => collect(),
                'teams' => collect(),
                'documents' => collect(),
                'total' => 0,
            ]);
        }

        $projects = Project::with('manager')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('location', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $tasks = Task::with('project')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $teams = Team::with('project', 'lead')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $documents = Document::with('project')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('category', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $total = $projects->count() + $tasks->count() + $teams->count() + $documents->count();

        return view('search.index', compact('query', 'projects', 'tasks', 'teams', 'documents', 'total'));
    }
}
