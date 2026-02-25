@extends('layouts.manager')

@section('title', 'Manager Dashboard')
@section('page-title', 'Manager Dashboard')
@section('page-subtitle', 'Project & Team Overview')

@section('content')
<div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-2xl p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Hello, {{ session('auth_name') }}! 👔</h2>
            <p class="text-indigo-200 mt-1">Here's your team's current status and progress.</p>
        </div>
        <div class="w-16 h-16 bg-indigo-500 rounded-2xl flex items-center justify-center">
            <i class="fas fa-user-tie text-3xl"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Projects</p>
                <p class="text-3xl font-extrabold text-gray-800">{{ $totalProjects }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-project-diagram text-indigo-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Pending Tasks</p>
                <p class="text-3xl font-extrabold text-yellow-600">{{ $pendingTasks }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-yellow-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">In Progress</p>
                <p class="text-3xl font-extrabold text-blue-600">{{ $inProgressTasks }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-spinner text-blue-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Completed</p>
                <p class="text-3xl font-extrabold text-green-600">{{ $completedTasks }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h3 class="font-bold text-gray-800"><i class="fas fa-project-diagram text-indigo-500 mr-2"></i>Recent Projects</h3>
            <a href="{{ route('manager.projects') }}" class="text-indigo-600 text-sm hover:underline">View All</a>
        </div>
        @foreach($myProjects as $project)
        <div class="px-6 py-3 border-b border-gray-50 flex items-center justify-between hover:bg-gray-50">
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
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h3 class="font-bold text-gray-800"><i class="fas fa-tasks text-indigo-500 mr-2"></i>Recent Tasks</h3>
            <a href="{{ route('manager.tasks') }}" class="text-indigo-600 text-sm hover:underline">View All</a>
        </div>
        @foreach($recentTasks as $task)
        <div class="px-6 py-3 border-b border-gray-50 flex items-center justify-between hover:bg-gray-50">
            <div>
                <p class="font-medium text-gray-800 text-sm">{{ $task->title }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full
                    {{ $task->priority === 'high' ? 'bg-red-100 text-red-600' : ($task->priority === 'medium' ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-600') }}">
                    {{ ucfirst($task->priority) }} priority
                </span>
            </div>
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>
        @endforeach
    </div>
</div>
@endsection
