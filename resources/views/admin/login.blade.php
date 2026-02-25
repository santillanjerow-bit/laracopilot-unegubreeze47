<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | WorkFlow Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-purple-900 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-white bg-opacity-10 rounded-2xl flex items-center justify-center mx-auto mb-4 backdrop-blur-sm border border-white border-opacity-20">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <h1 class="text-3xl font-extrabold text-white">WorkFlow Pro</h1>
        <p class="text-indigo-300 mt-2">Sign in to your admin dashboard</p>
    </div>

    @if($errors->any())
        <div class="bg-red-500 bg-opacity-20 border border-red-400 border-opacity-50 text-red-200 px-4 py-3 rounded-xl mb-6">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email', 'admin@app.com') }}" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-gray-900"
                    placeholder="admin@app.com">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" value="admin123" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-gray-900"
                    placeholder="Enter your password">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all transform hover:scale-[1.02] shadow-md">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-6 p-4 bg-indigo-50 rounded-xl border border-indigo-100">
            <p class="text-xs font-semibold text-indigo-800 mb-3 uppercase tracking-wide">Demo Credentials</p>
            <div class="space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Admin:</span>
                    <code class="bg-white px-2 py-1 rounded border text-indigo-700 font-mono">admin@app.com / admin123</code>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Manager:</span>
                    <code class="bg-white px-2 py-1 rounded border text-indigo-700 font-mono">manager@app.com / manager123</code>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Editor:</span>
                    <code class="bg-white px-2 py-1 rounded border text-indigo-700 font-mono">editor@app.com / editor123</code>
                </div>
            </div>
        </div>
    </div>

    <p class="text-center text-indigo-300 text-sm mt-6">
        <a href="{{ route('home') }}" class="hover:text-white transition-colors">&larr; Back to Homepage</a>
    </p>
</div>

</body>
</html>
