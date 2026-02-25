@extends('layouts.app')

@section('title', 'Register - TaskFlow Pro')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl shadow-lg mb-4">
                <i class="fas fa-user-plus text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-900">Create Account</h1>
            <p class="text-gray-500 mt-2">Join TaskFlow Pro and get started today</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('auth.register') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-user mr-1 text-indigo-500"></i> Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Your full name"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none transition @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-envelope mr-1 text-indigo-500"></i> Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none transition @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-id-badge mr-1 text-indigo-500"></i> Role</label>
                    <select name="role" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none transition bg-white @error('role') border-red-400 @enderror">
                        <option value="">-- Select your role --</option>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>👤 User - Team Member</option>
                        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>👔 Manager - Project Manager</option>
                    </select>
                    <p class="text-gray-400 text-xs mt-1"><i class="fas fa-info-circle mr-1"></i>Admin accounts are pre-configured and not available via registration.</p>
                    @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-lock mr-1 text-indigo-500"></i> Password</label>
                    <input type="password" name="password" placeholder="Minimum 6 characters"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none transition @error('password') border-red-400 @enderror">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-lock mr-1 text-indigo-500"></i> Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Repeat your password"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none transition">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-user-plus mr-2"></i> Create My Account
                </button>
            </form>
            <p class="text-center text-gray-500 text-sm mt-6">
                Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
