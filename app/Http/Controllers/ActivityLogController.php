<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::with(['user', 'project']);
        $selectedProjectId = $request->get('project_id');
        $selectedModelType = $request->get('model_type');

        if ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId);
        }
        if ($selectedModelType) {
            $query->where('model_type', $selectedModelType);
        }

        $activities = $query->latest()->paginate(30);
        $projects = Project::orderBy('name')->get();
        $modelTypes = ActivityLog::select('model_type')->distinct()->orderBy('model_type')->pluck('model_type');

        return view('activities.index', compact('activities', 'projects', 'modelTypes', 'selectedProjectId', 'selectedModelType'));
    }
}
