@extends('layouts.manager')

@section('title', 'Projects')
@section('page-title', 'Projects')
@section('page-subtitle', 'Manage all your projects')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('manager.projects.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-5 py-2.5 rounded-xl font-medium hover:opacity-90 transition shadow">
        <i class="fas fa-plus mr-2"></i>New Project
    </a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($projects as $project)
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden border border-gray-100">
        <div class="p-6">
            <div class="flex items-start justify-between mb-3">
                <h3 class="font-bold text-gray-800 text-lg">{{ $project->name }}</h3>
                <span class="px-2 py-1 rounded-full text-xs font-semibold flex-shrink-0
                    {{ $project->status === 'active' ? 'bg-green-100 text-green-700' : ($project->status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
            <p class="text-gray-500 text-sm mb-4">{{ Str::limit($project->description, 80) }}</p>
            @if($project->deadline)
            <div class="flex items-center text-sm text-gray-500 mb-4">
                <i class="fas fa-calendar-alt text-indigo-400 mr-2"></i>
                Due: {{ $project->deadline->format('M d, Y') }}
            </div>
            @endif
            <div class="flex space-x-2">
                <a href="{{ route('manager.projects.edit', $project->id) }}" class="flex-1 text-center bg-indigo-50 text-indigo-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-indigo-100 transition">
                    <i class="fas fa-edit mr-1"></i>Edit
                </a>
                <form action="{{ route('manager.projects.destroy', $project->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this project?')" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-red-100 transition">
                        <i class="fas fa-trash mr-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
