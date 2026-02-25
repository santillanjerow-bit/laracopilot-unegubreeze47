<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    private function checkManager()
    {
        if (!session('auth_logged_in') || !in_array(session('auth_role'), ['admin', 'manager'])) {
            return redirect()->route('login')->with('error', 'Access denied. Manager only.');
        }
        return null;
    }

    public function dashboard()
    {
        $check = $this->checkManager();
        if ($check) return $check;

        $myProjects = Project::orderBy('created_at', 'desc')->take(5)->get();
        $totalProjects = Project::count();
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $pendingTasks = Task::where('status', 'pending')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();
        $teamMembers = User::where('role', 'user')->count();
        $recentTasks = Task::orderBy('created_at', 'desc')->take(5)->get();

        return view('manager.dashboard', compact(
            'myProjects', 'totalProjects', 'totalTasks', 'completedTasks',
            'pendingTasks', 'inProgressTasks', 'teamMembers', 'recentTasks'
        ));
    }

    public function projects()
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $projects = Project::orderBy('created_at', 'desc')->paginate(12);
        return view('manager.projects.index', compact('projects'));
    }

    public function createProject()
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $teams = Team::all();
        return view('manager.projects.create', compact('teams'));
    }

    public function storeProject(Request $request)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,completed',
            'deadline' => 'nullable|date'
        ]);
        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'deadline' => $request->deadline
        ]);
        return redirect()->route('manager.projects')->with('success', 'Project created successfully.');
    }

    public function editProject($id)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $project = Project::findOrFail($id);
        $teams = Team::all();
        return view('manager.projects.edit', compact('project', 'teams'));
    }

    public function updateProject(Request $request, $id)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,completed',
            'deadline' => 'nullable|date'
        ]);
        Project::findOrFail($id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'deadline' => $request->deadline
        ]);
        return redirect()->route('manager.projects')->with('success', 'Project updated successfully.');
    }

    public function destroyProject($id)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        Project::findOrFail($id)->delete();
        return redirect()->route('manager.projects')->with('success', 'Project deleted successfully.');
    }

    public function tasks()
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $tasks = Task::with('project')->orderBy('created_at', 'desc')->paginate(12);
        $projects = Project::all();
        return view('manager.tasks.index', compact('tasks', 'projects'));
    }

    public function createTask()
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $projects = Project::all();
        $users = User::where('role', 'user')->get();
        return view('manager.tasks.create', compact('projects', 'users'));
    }

    public function storeTask(Request $request)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date'
        ]);
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'project_id' => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date
        ]);
        return redirect()->route('manager.tasks')->with('success', 'Task created successfully.');
    }

    public function editTask($id)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $task = Task::findOrFail($id);
        $projects = Project::all();
        $users = User::where('role', 'user')->get();
        return view('manager.tasks.edit', compact('task', 'projects', 'users'));
    }

    public function updateTask(Request $request, $id)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date'
        ]);
        Task::findOrFail($id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'project_id' => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date
        ]);
        return redirect()->route('manager.tasks')->with('success', 'Task updated successfully.');
    }

    public function destroyTask($id)
    {
        $check = $this->checkManager();
        if ($check) return $check;
        Task::findOrFail($id)->delete();
        return redirect()->route('manager.tasks')->with('success', 'Task deleted successfully.');
    }

    public function teamMembers()
    {
        $check = $this->checkManager();
        if ($check) return $check;
        $members = User::where('role', 'user')->orderBy('name')->paginate(15);
        return view('manager.team-members', compact('members'));
    }
}