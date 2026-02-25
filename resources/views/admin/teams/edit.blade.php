@extends('layouts.admin')

@section('title', 'Edit Team')
@section('page-title', 'Edit Team')
@section('page-subtitle', 'Update team information')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm p-8">
        <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Team Name</label>
                <input type="text" name="name" value="{{ old('name', $team->name) }}"
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none @error('name') border-red-400 @enderror">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none">{{ old('description', $team->description) }}</textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.teams') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium hover:opacity-90 transition">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
