<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\Project;
use App\Models\Task;
use App\Models\TeamMember;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProjects = Project::count();
        $activeProjects = Project::where('status', 'active')->count();
        $totalBudget = Project::sum('budget');
        $totalSpent = Expense::where('status', 'approved')->sum('amount');
        $teamMembers = TeamMember::count();
        $totalTasks = Task::count();
        $pendingExpenses = Expense::where('status', 'pending')->count();
        $overdueTasks = Task::where('due_date', '<', now())->where('status', '!=', 'completed')->count();

        $recentProjects = Project::with('manager')->latest('updated_at')->limit(5)->get();

        $statusCounts = [
            'planning' => Project::where('status', 'planning')->count(),
            'active' => Project::where('status', 'active')->count(),
            'on_hold' => Project::where('status', 'on_hold')->count(),
            'completed' => Project::where('status', 'completed')->count(),
            'cancelled' => Project::where('status', 'cancelled')->count(),
        ];

        $projectBudgets = Project::select('name', 'budget')->where('budget', '>', 0)->orderByDesc('budget')->limit(10)->get();

        $monthlySpending = Expense::where('status', 'approved')
            ->whereYear('created_at', now()->year)
            ->selectRaw("strftime('%m', created_at) as month, SUM(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $monthlyBudget = range(1, 12);
        $monthlySpendData = [];
        foreach ($monthlyBudget as $m) {
            $monthlySpendData[] = (float)($monthlySpending[sprintf('%02d', $m)] ?? 0);
        }

        $recentActivities = ActivityLog::with('user')->latest()->limit(10)->get();

        $notifications = Auth::user()->notifications()->where('is_read', false)->latest()->limit(5)->get();
        $notificationCount = Auth::user()->notifications()->where('is_read', false)->count();

        return view('dashboard', compact(
            'totalProjects',
            'activeProjects',
            'totalBudget',
            'totalSpent',
            'teamMembers',
            'totalTasks',
            'pendingExpenses',
            'overdueTasks',
            'recentProjects',
            'statusCounts',
            'projectBudgets',
            'monthlySpendData',
            'recentActivities',
            'notifications',
            'notificationCount'
        ));
    }
}
