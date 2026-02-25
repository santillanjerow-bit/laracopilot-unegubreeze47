@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'System Overview & Analytics')

@section('content')
<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-slate-700 to-slate-900 rounded-2xl p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Welcome back, {{ session('auth_name') }}! 👋</h2>
            <p class="text-slate-300 mt-1">Here's a complete overview of your system today.</p>
        </div>
        <div class="w-16 h-16 bg-red-500 rounded-2xl flex items-center justify-center">
            <i class="fas fa-shield-alt text-3xl"></i>
        </div>
    </div>
</div>

<!-- KPI Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Users</p>
                <p class="text-3xl font-extrabold text-gray-800">{{ $totalUsers }}</p>
                <p class="text-xs text-blue-500 mt-1">Team Members</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-blue-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Managers</p>
                <p class="text-3xl font-extrabold text-gray-800">{{ $totalManagers }}</p>
                <p class="text-xs text-purple-500 mt-1">Project Managers</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-tie text-purple-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-indigo-500 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Teams</p>
                <p class="text-3xl font-extrabold text-gray-800">{{ $totalTeams }}</p>
                <p class="text-xs text-indigo-500 mt-1">Active Teams</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-layer-group text-indigo-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Projects</p>
                <p class="text-3xl font-extrabold text-gray-800">{{ $totalProjects }}</p>
                <p class="text-xs text-green-500 mt-1">All Projects</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-project-diagram text-green-500 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Task Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-md transition">
        <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-clock text-yellow-500 text-xl"></i>
        </div>
        <p class="text-3xl font-extrabold text-yellow-600">{{ $pendingTasks }}</p>
        <p class="text-gray-500 text-sm mt-1">Pending Tasks</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-md transition">
        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-spinner text-blue-500 text-xl"></i>
        </div>
        <p class="text-3xl font-extrabold text-blue-600">{{ $inProgressTasks }}</p>
        <p class="text-gray-500 text-sm mt-1">In Progress</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-md transition">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
        <p class="text-3xl font-extrabold text-green-600">{{ $completedTasks }}</p>
        <p class="text-gray-500 text-sm mt-1">Completed Tasks</p>
    </div>
</div>

<!-- Recent Data Tables -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800"><i class="fas fa-users text-blue-500 mr-2"></i>Recent Users</h3>
            <a href="{{ route('admin.users') }}" class="text-indigo-600 text-sm hover:underline">View All</a>
        </div>
        <div class="divide-y divide-gray-50">
            @foreach($recentUsers as $user)
            <div class="px-6 py-3 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold
                        {{ $user->role === 'admin' ? 'bg-red-500' : ($user->role === 'manager' ? 'bg-indigo-500' : 'bg-emerald-500') }}">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-800 text-sm">{{ $user->name }}</p>
                        <p class="text-gray-400 text-xs">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                    {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : ($user->role === 'manager' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700') }}">
                    {{ strtoupper($user->role) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800"><i class="fas fa-project-diagram text-green-500 mr-2"></i>Recent Projects</h3>
            <a href="{{ route('admin.projects') }}" class="text-indigo-600 text-sm hover:underline">View All</a>
        </div>
        <div class="divide-y divide-gray-50">
            @foreach($recentProjects as $project)
            <div class="px-6 py-3 flex items-center justify-between hover:bg-gray-50 transition">
                <div>
                    <p class="font-medium text-gray-800 text-sm">{{ $project->name }}</p>
                    <p class="text-gray-400 text-xs">{{ $project->deadline ? 'Due: ' . $project->deadline->format('M d, Y') : 'No deadline' }}</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                    {{ $project->status === 'active' ? 'bg-green-100 text-green-700' : ($project->status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection