@extends('layouts.manager')

@section('title', 'Team Members')
@section('page-title', 'Team Members')
@section('page-subtitle', 'View all team members assigned to projects')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($members as $member)
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition p-6 border border-gray-100">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                {{ strtoupper(substr($member->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="font-bold text-gray-800">{{ $member->name }}</h3>
                <p class="text-gray-500 text-sm">{{ $member->email }}</p>
                <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full text-xs font-semibold">USER</span>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100">
            <p class="text-sm text-gray-500"><i class="fas fa-calendar-alt text-indigo-400 mr-2"></i>Joined {{ $member->created_at->format('M d, Y') }}</p>
            <p class="text-sm text-gray-500 mt-1">
                <i class="fas fa-tasks text-indigo-400 mr-2"></i>
                {{ $member->assignedTasks()->count() }} tasks assigned
            </p>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-6">{{ $members->links() }}</div>
@endsection
