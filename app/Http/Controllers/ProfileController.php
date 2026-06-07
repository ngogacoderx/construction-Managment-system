<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TaskAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load('role');
        $managedProjects = Project::where('manager_id', $user->id)->count();
        $assignedTasks = TaskAssignment::where('user_id', $user->id)->count();
        $recentActivities = $user->activityLogs()->latest()->limit(10)->get();

        return view('profile.index', compact('user', 'managedProjects', 'assignedTasks', 'recentActivities'));
    }

    public function edit(): View
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
        ]);

        $user->update($validated);
        return redirect('/profile')->with('success', 'Profile updated successfully!');
    }

    public function password(): View
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::user()->update(['password' => Hash::make($validated['password'])]);
        return redirect('/profile')->with('success', 'Password changed successfully!');
    }
}
