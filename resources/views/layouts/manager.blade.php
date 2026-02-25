<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manager Panel') - TaskFlow Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-gradient-to-b from-indigo-800 to-indigo-900 text-white flex flex-col flex-shrink-0">
            <div class="p-6 border-b border-indigo-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-tie text-white"></i>
                    </div>
                    <div>
                        <p class="font-bold text-white">Manager Panel</p>
                        <p class="text-indigo-300 text-xs">{{ session('auth_name') }}</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('manager.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('manager.dashboard') ? 'bg-indigo-600 text-white' : 'text-indigo-300 hover:bg-indigo-700' }} transition">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('manager.projects') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('manager.projects*') ? 'bg-indigo-600 text-white' : 'text-indigo-300 hover:bg-indigo-700' }} transition">
                    <i class="fas fa-project-diagram w-5"></i>
                    <span>Projects</span>
                </a>
                <a href="{{ route('manager.tasks') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('manager.tasks*') ? 'bg-indigo-600 text-white' : 'text-indigo-300 hover:bg-indigo-700' }} transition">
                    <i class="fas fa-tasks w-5"></i>
                    <span>Tasks</span>
                </a>
                <a href="{{ route('manager.team-members') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('manager.team-members*') ? 'bg-indigo-600 text-white' : 'text-indigo-300 hover:bg-indigo-700' }} transition">
                    <i class="fas fa-users w-5"></i>
                    <span>Team Members</span>
                </a>
            </nav>
            <div class="p-4 border-t border-indigo-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-indigo-300 hover:bg-indigo-600 hover:text-white transition">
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
                    <p class="text-sm text-gray-500">@yield('page-subtitle', 'Manager Control Panel')</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-semibold">MANAGER</span>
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
