@extends('layouts.user')

@section('title', 'My Tasks')
@section('page-title', 'My Tasks')
@section('page-subtitle', 'All tasks assigned to you')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Task</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Project</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Priority</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Update Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($tasks as $task)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $task->title }}</p>
                        <p class="text-xs text-gray-400">{{ Str::limit($task->description, 50) }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $task->project ? $task->project->name : 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $task->priority === 'high' ? 'bg-red-100 text-red-700' : ($task->priority === 'medium' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-700') }}">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $task->due_date ? $task->due_date->format('M d, Y') : 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('user.tasks.status', $task->id) }}" method="POST" class="inline flex items-center justify-end space-x-2">
                            @csrf
                            @method('PUT')
                            <select name="status" class="border border-gray-300 rounded-lg px-2 py-1 text-xs focus:outline-none focus:border-emerald-500">
                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            <button type="submit" class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg text-xs font-medium hover:bg-emerald-200 transition">
                                <i class="fas fa-check mr-1"></i>Update
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                        <i class="fas fa-tasks text-4xl mb-3 opacity-50 block"></i>
                        No tasks have been assigned to you yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">{{ $tasks->links() }}</div>
</div>
@endsection
