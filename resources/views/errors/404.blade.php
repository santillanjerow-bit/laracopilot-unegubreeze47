@extends('layouts.app')
@section('title', '404 - Page Not Found')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="text-center">
        <div class="text-9xl font-extrabold text-indigo-200 mb-4">404</div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Page Not Found</h1>
        <p class="text-gray-500 mb-8">The page you're looking for doesn't exist or has been moved.</p>
        <a href="/" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3 rounded-xl font-medium hover:opacity-90 transition">
            <i class="fas fa-home mr-2"></i>Back to Home
        </a>
    </div>
</div>
@endsection
