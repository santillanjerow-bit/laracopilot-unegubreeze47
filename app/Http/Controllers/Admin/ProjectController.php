<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Team;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $projects = Project::with('team')->withCount('tasks')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $teams = Team::where('status', 'active')->get();
        return view('admin.projects.create', compact('teams'));
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'team_id'     => 'required|exists:teams,id',
            'status'      => 'required|in:planning,active,on_hold,completed,cancelled',
            'priority'    => 'required|in:low,medium,high,critical',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after:start_date',
            'budget'      => 'nullable|numeric|min:0',
        ]);

        Project::create($validated);
        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

    public function edit($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $project = Project::findOrFail($id);
        $teams   = Team::where('status', 'active')->get();
        return view('admin.projects.edit', compact('project', 'teams'));
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'team_id'     => 'required|exists:teams,id',
            'status'      => 'required|in:planning,active,on_hold,completed,cancelled',
            'priority'    => 'required|in:low,medium,high,critical',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after:start_date',
            'budget'      => 'nullable|numeric|min:0',
        ]);

        Project::findOrFail($id)->update($validated);
        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        Project::findOrFail($id)->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }
}