<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>404 - Page Not Found - {{ config('app.name', 'Kicukiro LMS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-yellow-50 text-gray-900 min-h-screen flex items-center justify-center p-6">
    <div class="text-center max-w-md">
        <div class="w-28 h-28 bg-gradient-to-br from-yellow-100 to-amber-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-yellow-100/50">
            <svg class="w-14 h-14 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-7xl font-extrabold text-gray-900 mb-2">404</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Page Not Found</h2>
        <div class="bg-white/80 backdrop-blur rounded-xl border border-gray-200 p-5 mb-8 shadow-sm">
            <p class="text-gray-600 text-sm leading-relaxed">
                The page you are looking for doesn't exist or has been moved. Please check the URL or navigate to a known page.
            </p>
        </div>
        <div class="flex items-center justify-center gap-3 flex-wrap">
            <a href="/"
               class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 focus:ring-2 focus:ring-blue-500/30 transition-all duration-150 shadow-lg shadow-blue-200/40 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Go Home
            </a>
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl font-medium hover:bg-gray-50 focus:ring-2 focus:ring-gray-200 transition-all duration-150 active:scale-[0.97]">
                Sign In
            </a>
        </div>
        <p class="text-xs text-gray-400 mt-8">
            &copy; {{ date('Y') }} {{ config('app.name', 'Kicukiro LMS') }}
        </p>
    </div>
</body>
</html>
