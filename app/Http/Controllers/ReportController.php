<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('name')->get();
        return view('reports.index', compact('projects'));
    }

    public function projectsCsv()
    {
        $projects = Project::with('manager')->latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="projects.csv"',
        ];

        $callback = function () use ($projects) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Status', 'Progress', 'Budget', 'Manager', 'Location', 'Start Date', 'End Date']);

            foreach ($projects as $project) {
                fputcsv($file, [
                    $project->name,
                    $project->status,
                    $project->progress . '%',
                    '$' . number_format($project->budget, 2),
                    $project->manager->name ?? 'N/A',
                    $project->location ?? 'N/A',
                    $project->start_date->format('Y-m-d'),
                    $project->end_date->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function budgetCsv(Request $request)
    {
        $query = Budget::with('project');

        if ($request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        $budgets = $query->latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="budget_report.csv"',
        ];

        $callback = function () use ($budgets) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Project', 'Category', 'Budgeted', 'Spent', 'Remaining', 'Utilization %']);

            foreach ($budgets as $budget) {
                fputcsv($file, [
                    $budget->project->name,
                    $budget->category,
                    '$' . number_format($budget->budgeted_amount, 2),
                    '$' . number_format($budget->spent_amount, 2),
                    '$' . number_format($budget->remaining, 2),
                    $budget->utilization_percentage . '%',
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function tasksCsv(Request $request)
    {
        $query = Task::with('project');

        if ($request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        $tasks = $query->latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tasks_report.csv"',
        ];

        $callback = function () use ($tasks) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Task', 'Project', 'Status', 'Priority', 'Start Date', 'Due Date', 'Progress', 'Est. Hours', 'Est. Cost']);

            foreach ($tasks as $task) {
                fputcsv($file, [
                    $task->name,
                    $task->project->name,
                    $task->status,
                    $task->priority,
                    $task->start_date->format('Y-m-d'),
                    $task->due_date->format('Y-m-d'),
                    $task->progress . '%',
                    $task->estimated_hours ?? 'N/A',
                    '$' . number_format($task->estimated_cost ?? 0, 2),
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
