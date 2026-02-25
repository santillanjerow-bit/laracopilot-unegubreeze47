@extends('layouts.user')

@section('title', 'My Dashboard')
@section('page-title', 'My Dashboard')
@section('page-subtitle', 'Your personal workspace overview')

@section('content')
<div class="bg-gradient-to-r from-emerald-600 to-emerald-800 rounded-2xl p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Hello, {{ session('auth_name') }}! 👋</h2>
            <p class="text-emerald-200 mt-1">Here's a summary of your tasks and progress.</p>
        </div>
        <div class="w-16 h-16 bg-emerald-500 rounded-2xl flex items-center justify-center">
            <i class="fas fa-user text-3xl"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">My Total Tasks</p>
                <p class="text-3xl font-extrabold text-gray-800">{{ $totalMyTasks }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-tasks text-indigo-500 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Pending</p>
                <p class="text-3xl font-extrabold text-yellow-600">{{ $pendingMyTasks }}</p>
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
                <p class="text-3xl font-extrabold text-blue-600">{{ $inProgressMyTasks }}</p>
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
                <p class="text-3xl font-extrabold text-green-600">{{ $completedMyTasks }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-bold text-gray-800"><i class="fas fa-tasks text-emerald-500 mr-2"></i>My Recent Tasks</h3>
        <a href="{{ route('user.tasks') }}" class="text-emerald-600 text-sm hover:underline">View All</a>
    </div>
    @forelse($myTasks as $task)
    <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between hover:bg-gray-50 transition">
        <div>
            <p class="font-medium text-gray-800">{{ $task->title }}</p>
            <p class="text-xs text-gray-400 mt-0.5">{{ $task->due_date ? 'Due: ' . $task->due_date->format('M d, Y') : 'No deadline' }}</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-2 py-1 rounded-full text-xs font-semibold
                {{ $task->priority === 'high' ? 'bg-red-100 text-red-700' : ($task->priority === 'medium' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-700') }}">
                {{ ucfirst($task->priority) }}
            </span>
            <span class="px-2 py-1 rounded-full text-xs font-semibold
                {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>
    </div>
    @empty
    <div class="px-6 py-8 text-center text-gray-400">
        <i class="fas fa-tasks text-4xl mb-3 opacity-50"></i>
        <p>No tasks assigned to you yet.</p>
    </div>
    @endforelse
</div>
@endsection
