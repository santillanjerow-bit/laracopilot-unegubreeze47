<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Dashboard') - TaskFlow Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-gradient-to-b from-emerald-700 to-emerald-900 text-white flex flex-col flex-shrink-0">
            <div class="p-6 border-b border-emerald-600">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <p class="font-bold text-white">My Workspace</p>
                        <p class="text-emerald-300 text-xs">{{ session('auth_name') }}</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.dashboard') ? 'bg-emerald-600 text-white' : 'text-emerald-300 hover:bg-emerald-700' }} transition">
                    <i class="fas fa-home w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('user.tasks') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.tasks*') ? 'bg-emerald-600 text-white' : 'text-emerald-300 hover:bg-emerald-700' }} transition">
                    <i class="fas fa-tasks w-5"></i>
                    <span>My Tasks</span>
                </a>
                <a href="{{ route('user.projects') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.projects*') ? 'bg-emerald-600 text-white' : 'text-emerald-300 hover:bg-emerald-700' }} transition">
                    <i class="fas fa-folder-open w-5"></i>
                    <span>Projects</span>
                </a>
                <a href="{{ route('user.profile') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.profile*') ? 'bg-emerald-600 text-white' : 'text-emerald-300 hover:bg-emerald-700' }} transition">
                    <i class="fas fa-user-circle w-5"></i>
                    <span>My Profile</span>
                </a>
            </nav>
            <div class="p-4 border-t border-emerald-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-emerald-300 hover:bg-emerald-600 hover:text-white transition">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between flex-shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500">@yield('page-subtitle', 'My Workspace')</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">USER</span>
                    <span class="text-gray-600 text-sm">{{ session('auth_email') }}</span>
                </div>
            </header>
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4">
                        <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                        <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
