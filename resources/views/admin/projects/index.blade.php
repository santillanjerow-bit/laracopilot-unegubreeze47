@extends('layouts.admin')

@section('title', 'All Projects')
@section('page-title', 'All Projects')
@section('page-subtitle', 'System-wide project overview')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Project Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deadline</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($projects as $project)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $project->id }}</td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $project->name }}</p>
                        <p class="text-gray-400 text-xs">{{ Str::limit($project->description, 50) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $project->status === 'active' ? 'bg-green-100 text-green-700' : ($project->status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $project->deadline ? $project->deadline->format('M d, Y') : 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $project->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">{{ $projects->links() }}</div>
</div>
@endsection
