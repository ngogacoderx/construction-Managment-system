<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DailyLogController extends Controller
{
    public function index(): View
    {
        $dailyLogs = DailyLog::with('project', 'createdBy')->latest()->paginate(15);
        return view('daily_logs.index', compact('dailyLogs'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('name')->get();
        return view('daily_logs.form', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'log_date' => 'required|date',
            'weather_conditions' => 'nullable|string',
            'workers_on_site' => 'required|integer|min:0',
            'work_description' => 'required|string',
            'equipment_used' => 'nullable|string',
            'materials_received' => 'nullable|string',
            'issues_notes' => 'nullable|string',
            'plans_for_tomorrow' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();

        DailyLog::create($validated);

        return redirect()->route('daily-logs.index')->with('success', 'Daily log created successfully.');
    }

    public function show(DailyLog $dailyLog): View
    {
        $dailyLog->load('project', 'createdBy');
        return view('daily_logs.show', compact('dailyLog'));
    }

    public function edit(DailyLog $dailyLog): View
    {
        $projects = Project::orderBy('name')->get();
        return view('daily_logs.form', compact('dailyLog', 'projects'));
    }

    public function update(Request $request, DailyLog $dailyLog): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'log_date' => 'required|date',
            'weather_conditions' => 'nullable|string',
            'workers_on_site' => 'required|integer|min:0',
            'work_description' => 'required|string',
            'equipment_used' => 'nullable|string',
            'materials_received' => 'nullable|string',
            'issues_notes' => 'nullable|string',
            'plans_for_tomorrow' => 'nullable|string',
        ]);

        $dailyLog->update($validated);

        return redirect()->route('daily-logs.index')->with('success', 'Daily log updated successfully.');
    }

    public function destroy(DailyLog $dailyLog): RedirectResponse
    {
        $dailyLog->delete();
        return redirect()->route('daily-logs.index')->with('success', 'Daily log deleted successfully.');
    }
}
