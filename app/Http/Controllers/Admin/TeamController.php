<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $teams = Team::withCount('projects')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.teams.index', compact('teams'));
    }

    public function create()
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'department'  => 'required|string|max:255',
            'lead_name'   => 'required|string|max:255',
            'status'      => 'required|in:active,inactive',
        ]);

        Team::create($validated);
        return redirect()->route('admin.teams.index')->with('success', 'Team created successfully!');
    }

    public function edit($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $team = Team::findOrFail($id);
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'department'  => 'required|string|max:255',
            'lead_name'   => 'required|string|max:255',
            'status'      => 'required|in:active,inactive',
        ]);

        Team::findOrFail($id)->update($validated);
        return redirect()->route('admin.teams.index')->with('success', 'Team updated successfully!');
    }

    public function destroy($id)
    {
        if (!session('admin_logged_in')) return redirect()->route('admin.login');

        Team::findOrFail($id)->delete();
        return redirect()->route('admin.teams.index')->with('success', 'Team deleted successfully!');
    }
}