<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $tasks = Task::with('project')->orderBy('created_at', 'desc')->paginate(12);
        return view('admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $projects = Project::where('status', 'active')->orWhere('status', 'planning')->get();
        return view('admin.tasks.create', compact('projects'));
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'project_id'  => 'required|exists:projects,id',
            'assigned_to' => 'nullable|string|max:255',
            'status'      => 'required|in:pending,in_progress,review,completed,cancelled',
            'priority'    => 'required|in:low,medium,high,critical',
            'due_date'    => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0|max:999',
        ]);

        Task::create($validated);
        return redirect()->route('admin.tasks.index')->with('success', 'Task created successfully!');
    }

    public function edit($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $task     = Task::findOrFail($id);
        $projects = Project::all();
        return view('admin.tasks.edit', compact('task', 'projects'));
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'project_id'  => 'required|exists:projects,id',
            'assigned_to' => 'nullable|string|max:255',
            'status'      => 'required|in:pending,in_progress,review,completed,cancelled',
            'priority'    => 'required|in:low,medium,high,critical',
            'due_date'    => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0|max:999',
        ]);

        Task::findOrFail($id)->update($validated);
        return redirect()->route('admin.tasks.index')->with('success', 'Task updated successfully!');
    }

    public function destroy($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        Task::findOrFail($id)->delete();
        return redirect()->route('admin.tasks.index')->with('success', 'Task deleted successfully!');
    }
}