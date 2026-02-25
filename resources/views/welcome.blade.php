@extends('layouts.app')

@section('title', 'TaskFlow Pro - Smart Project Management')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white py-24">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="inline-flex items-center bg-white bg-opacity-20 rounded-full px-4 py-2 mb-6">
            <i class="fas fa-rocket text-yellow-300 mr-2"></i>
            <span class="text-sm font-medium">Smart Task & Project Management</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">
            Manage Teams,<br><span class="text-yellow-300">Deliver Results</span>
        </h1>
        <p class="text-xl text-indigo-200 mb-10 max-w-2xl mx-auto">TaskFlow Pro brings admins, managers, and team members together in one powerful platform with dedicated dashboards for every role.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="bg-white text-indigo-700 font-bold px-8 py-4 rounded-xl hover:bg-indigo-50 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-user-plus mr-2"></i> Get Started Free
            </a>
            <a href="{{ route('login') }}" class="border-2 border-white text-white font-bold px-8 py-4 rounded-xl hover:bg-white hover:text-indigo-700 transition-all duration-300">
                <i class="fas fa-sign-in-alt mr-2"></i> Sign In
            </a>
        </div>
    </div>
</section>

<!-- Role Cards Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-14">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4">3 Dedicated Dashboards</h2>
            <p class="text-gray-500 text-lg">Each role gets a tailored experience with the right tools and access.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-slate-700 to-slate-900 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-red-500 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-shield-alt text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">Admin Dashboard</h3>
                <p class="text-slate-300 mb-6">Full control over the entire system. Manage users, teams, monitor all projects and tasks system-wide.</p>
                <ul class="space-y-2 text-slate-300 text-sm">
                    <li><i class="fas fa-check text-green-400 mr-2"></i>User Management & Role Assignment</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Team Creation & Management</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>System-wide Analytics</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Complete Project & Task Overview</li>
                </ul>
            </div>
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-900 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-blue-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-user-tie text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">Manager Dashboard</h3>
                <p class="text-indigo-300 mb-6">Organize projects, assign tasks to team members, and track progress effectively.</p>
                <ul class="space-y-2 text-indigo-200 text-sm">
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Create & Manage Projects</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Assign Tasks to Team Members</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Track Project Progress</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>View Team Member Activity</li>
                </ul>
            </div>
            <div class="bg-gradient-to-br from-emerald-600 to-emerald-900 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-emerald-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-user text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">User Dashboard</h3>
                <p class="text-emerald-300 mb-6">View your assigned tasks, update progress, and stay on top of deadlines.</p>
                <ul class="space-y-2 text-emerald-200 text-sm">
                    <li><i class="fas fa-check text-green-400 mr-2"></i>View Assigned Tasks</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Update Task Status</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Browse Active Projects</li>
                    <li><i class="fas fa-check text-green-400 mr-2"></i>Manage Personal Profile</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Quick Access Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-4">Quick Access</h2>
        <p class="text-gray-500 mb-10">Sign in to your role-specific dashboard or create a new account.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('login') }}" class="bg-white border-2 border-indigo-200 rounded-xl p-6 hover:border-indigo-500 hover:shadow-lg transition group">
                <i class="fas fa-sign-in-alt text-3xl text-indigo-500 mb-3 group-hover:scale-110 transition transform inline-block"></i>
                <h3 class="font-bold text-gray-800 text-lg">Login to Your Account</h3>
                <p class="text-gray-500 text-sm mt-1">Access your personalized dashboard</p>
            </a>
            <a href="{{ route('register') }}" class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl p-6 hover:shadow-lg transition text-white group">
                <i class="fas fa-user-plus text-3xl mb-3 group-hover:scale-110 transition transform inline-block"></i>
                <h3 class="font-bold text-lg">Create New Account</h3>
                <p class="text-indigo-200 text-sm mt-1">Register as User or Manager</p>
            </a>
        </div>
    </div>
</section>
@endsection
