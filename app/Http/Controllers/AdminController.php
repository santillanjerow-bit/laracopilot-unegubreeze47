<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Team;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (!session('auth_logged_in') || session('auth_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Access denied. Admin only.');
        }
        return null;
    }

    public function dashboard()
    {
        $check = $this->checkAdmin();
        if ($check) return $check;

        $totalUsers = User::where('role', 'user')->count();
        $totalManagers = User::where('role', 'manager')->count();
        $totalTeams = Team::count();
        $totalProjects = Project::count();
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $pendingTasks = Task::where('status', 'pending')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        $recentProjects = Project::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalManagers', 'totalTeams', 'totalProjects',
            'totalTasks', 'completedTasks', 'pendingTasks', 'inProgressTasks',
            'recentUsers', 'recentProjects'
        ));
    }

    public function users()
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function editUser($id)
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,manager,user'
        ]);
        $user->update(['name' => $request->name, 'email' => $request->email, 'role' => $request->role]);
        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function destroyUser($id)
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        if ($id == session('auth_user_id')) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account.');
        }
        User::findOrFail($id)->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function teams()
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $teams = Team::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.teams.index', compact('teams'));
    }

    public function createTeam()
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        return view('admin.teams.create');
    }

    public function storeTeam(Request $request)
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $request->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string']);
        Team::create(['name' => $request->name, 'description' => $request->description]);
        return redirect()->route('admin.teams')->with('success', 'Team created successfully.');
    }

    public function editTeam($id)
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $team = Team::findOrFail($id);
        return view('admin.teams.edit', compact('team'));
    }

    public function updateTeam(Request $request, $id)
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $request->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string']);
        Team::findOrFail($id)->update(['name' => $request->name, 'description' => $request->description]);
        return redirect()->route('admin.teams')->with('success', 'Team updated successfully.');
    }

    public function destroyTeam($id)
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        Team::findOrFail($id)->delete();
        return redirect()->route('admin.teams')->with('success', 'Team deleted successfully.');
    }

    public function projects()
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $projects = Project::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.projects.index', compact('projects'));
    }

    public function tasks()
    {
        $check = $this->checkAdmin();
        if ($check) return $check;
        $tasks = Task::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.tasks.index', compact('tasks'));
    }
}