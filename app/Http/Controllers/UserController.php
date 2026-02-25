<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private function checkUser()
    {
        if (!session('auth_logged_in')) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }
        return null;
    }

    public function dashboard()
    {
        $check = $this->checkUser();
        if ($check) return $check;

        $userId = session('auth_user_id');
        $myTasks = Task::where('assigned_to', $userId)->orderBy('created_at', 'desc')->take(5)->get();
        $totalMyTasks = Task::where('assigned_to', $userId)->count();
        $completedMyTasks = Task::where('assigned_to', $userId)->where('status', 'completed')->count();
        $pendingMyTasks = Task::where('assigned_to', $userId)->where('status', 'pending')->count();
        $inProgressMyTasks = Task::where('assigned_to', $userId)->where('status', 'in_progress')->count();
        $totalProjects = Project::count();

        return view('user.dashboard', compact(
            'myTasks', 'totalMyTasks', 'completedMyTasks',
            'pendingMyTasks', 'inProgressMyTasks', 'totalProjects'
        ));
    }

    public function myTasks()
    {
        $check = $this->checkUser();
        if ($check) return $check;
        $userId = session('auth_user_id');
        $tasks = Task::with('project')->where('assigned_to', $userId)->orderBy('created_at', 'desc')->paginate(12);
        return view('user.tasks', compact('tasks'));
    }

    public function updateTaskStatus(Request $request, $id)
    {
        $check = $this->checkUser();
        if ($check) return $check;
        $request->validate(['status' => 'required|in:pending,in_progress,completed']);
        $task = Task::where('id', $id)->where('assigned_to', session('auth_user_id'))->firstOrFail();
        $task->update(['status' => $request->status]);
        return redirect()->route('user.tasks')->with('success', 'Task status updated.');
    }

    public function myProjects()
    {
        $check = $this->checkUser();
        if ($check) return $check;
        $projects = Project::orderBy('created_at', 'desc')->paginate(12);
        return view('user.projects', compact('projects'));
    }

    public function profile()
    {
        $check = $this->checkUser();
        if ($check) return $check;
        $user = User::findOrFail(session('auth_user_id'));
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $check = $this->checkUser();
        if ($check) return $check;
        $userId = session('auth_user_id');
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => 'nullable|min:6|confirmed'
        ]);
        $user = User::findOrFail($userId);
        $data = ['name' => $request->name, 'email' => $request->email];
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        session(['auth_name' => $request->name, 'auth_email' => $request->email]);
        return redirect()->route('user.profile')->with('success', 'Profile updated successfully.');
    }
}