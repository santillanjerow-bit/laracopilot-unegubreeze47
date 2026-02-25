@extends('layouts.app')

@section('title', 'Login - TaskFlow Pro')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl shadow-lg mb-4">
                <i class="fas fa-tasks text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-900">Welcome Back</h1>
            <p class="text-gray-500 mt-2">Sign in to your TaskFlow Pro account</p>
        </div>

        <!-- Test Credentials Info Box -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <h4 class="font-bold text-blue-800 mb-3"><i class="fas fa-info-circle mr-2"></i>Test Credentials</h4>
            <div class="space-y-2 text-sm">
                <div class="bg-white rounded-lg p-3 border border-red-200">
                    <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-bold mr-2">ADMIN</span>
                    <span class="font-mono text-gray-700">admin@system.com</span>
                    <span class="text-gray-400 mx-2">|</span>
                    <span class="font-mono text-gray-700">admin123</span>
                </div>
                <div class="bg-white rounded-lg p-3 border border-indigo-200">
                    <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded text-xs font-bold mr-2">MANAGER</span>
                    <span class="font-mono text-gray-700">manager@system.com</span>
                    <span class="text-gray-400 mx-2">|</span>
                    <span class="font-mono text-gray-700">manager123</span>
                </div>
                <div class="bg-white rounded-lg p-3 border border-emerald-200">
                    <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded text-xs font-bold mr-2">USER</span>
                    <span class="font-mono text-gray-700">alice@system.com</span>
                    <span class="text-gray-400 mx-2">|</span>
                    <span class="font-mono text-gray-700">user123</span>
                </div>
            </div>
        </div>

        <!-- Login Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif
            <form action="{{ route('auth.login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-envelope mr-1 text-indigo-500"></i> Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none transition @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><i class="fas fa-lock mr-1 text-indigo-500"></i> Password</label>
                    <input type="password" name="password" placeholder="Enter your password"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none transition @error('password') border-red-400 @enderror">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                </button>
            </form>
            <p class="text-center text-gray-500 text-sm mt-6">
                Don't have an account? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Create one here</a>
            </p>
        </div>
    </div>
</div>
@endsection
