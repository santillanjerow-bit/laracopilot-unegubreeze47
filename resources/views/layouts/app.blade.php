<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow Pro')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <a href="/" class="flex items-center space-x-2">
                    <i class="fas fa-tasks text-white text-2xl"></i>
                    <span class="text-white text-xl font-bold">TaskFlow Pro</span>
                </a>
                <div class="flex items-center space-x-4">
                    @if(session('auth_logged_in'))
                        <span class="text-indigo-200 text-sm">Welcome, {{ session('auth_name') }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-white text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-50 transition">
                                <i class="fas fa-sign-out-alt mr-1"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-indigo-200 font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-white text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-50 transition">Register</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i class="fas fa-tasks text-indigo-400 text-xl"></i>
                    <span class="text-lg font-bold">TaskFlow Pro</span>
                </div>
                <p class="text-gray-400 text-sm">Streamline your team's productivity with intelligent task and project management.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-3 text-indigo-300">Platform</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="/" class="hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">Register</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-3 text-indigo-300">Features</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>Task Management</li>
                    <li>Project Tracking</li>
                    <li>Team Collaboration</li>
                    <li>Progress Reports</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-3 text-indigo-300">Support</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>Documentation</li>
                    <li>Help Center</li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 py-6 text-center text-sm text-gray-400">
            <p>© {{ date('Y') }} TaskFlow Pro. All rights reserved.</p>
            <p class="mt-2">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="text-indigo-400 hover:underline">LaraCopilot</a></p>
        </div>
    </footer>
</body>
</html>
