<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Project;
use App\Models\Task;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $totalTeams      = Team::count();
        $totalProjects   = Project::count();
        $totalTasks      = Task::count();
        $completedTasks  = Task::where('status', 'completed')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();
        $pendingTasks    = Task::where('status', 'pending')->count();
        $completionRate  = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

        $recentProjects = Project::with('team')->latest()->take(5)->get();
        $recentTasks    = Task::with('project')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalTeams', 'totalProjects', 'totalTasks',
            'completedTasks', 'inProgressTasks', 'pendingTasks',
            'completionRate', 'recentProjects', 'recentTasks'
        ));
    }
}