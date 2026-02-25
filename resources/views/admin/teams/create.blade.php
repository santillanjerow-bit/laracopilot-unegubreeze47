@extends('layouts.admin')

@section('title', 'Create Team')
@section('page-title', 'Create New Team')
@section('page-subtitle', 'Add a new team to the system')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm p-8">
        <form action="{{ route('admin.teams.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Team Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Development Team"
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none @error('name') border-red-400 @enderror">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4" placeholder="Describe the team's purpose and responsibilities..."
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.teams') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium hover:opacity-90 transition">
                    <i class="fas fa-plus mr-2"></i>Create Team
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
