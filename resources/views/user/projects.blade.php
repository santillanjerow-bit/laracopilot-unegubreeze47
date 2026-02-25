@extends('layouts.user')

@section('title', 'Projects')
@section('page-title', 'Projects')
@section('page-subtitle', 'Browse all active projects')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($projects as $project)
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition p-6 border border-gray-100">
        <div class="flex items-start justify-between mb-3">
            <h3 class="font-bold text-gray-800 text-lg">{{ $project->name }}</h3>
            <span class="px-2 py-1 rounded-full text-xs font-semibold flex-shrink-0
                {{ $project->status === 'active' ? 'bg-green-100 text-green-700' : ($project->status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                {{ ucfirst($project->status) }}
            </span>
        </div>
        <p class="text-gray-500 text-sm mb-4">{{ Str::limit($project->description, 100) }}</p>
        @if($project->deadline)
        <div class="flex items-center text-sm text-gray-500">
            <i class="fas fa-calendar-alt text-emerald-400 mr-2"></i>
            Deadline: {{ $project->deadline->format('M d, Y') }}
        </div>
        @endif
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-gray-400">
        <i class="fas fa-folder-open text-5xl mb-4 opacity-50 block"></i>
        <p>No projects available yet.</p>
    </div>
    @endforelse
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
