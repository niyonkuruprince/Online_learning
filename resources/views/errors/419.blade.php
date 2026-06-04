<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>419 - Session Expired - {{ config('app.name', 'Kicukiro LMS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-orange-50 text-gray-900 min-h-screen flex items-center justify-center p-6">
    <div class="text-center max-w-md">
        <div class="w-28 h-28 bg-gradient-to-br from-orange-100 to-amber-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-orange-100/50">
            <svg class="w-14 h-14 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-7xl font-extrabold text-gray-900 mb-2">419</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Session Expired</h2>
        <div class="bg-white/80 backdrop-blur rounded-xl border border-gray-200 p-5 mb-8 shadow-sm">
            <p class="text-gray-600 text-sm leading-relaxed">
                Your session has timed out due to inactivity. For security, sessions automatically expire after a period of time. Please sign in again to continue.
            </p>
        </div>
        <div class="flex items-center justify-center gap-3 flex-wrap">
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 focus:ring-2 focus:ring-blue-500/30 transition-all duration-150 shadow-lg shadow-blue-200/40 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Sign In Again
            </a>
            <a href="{{ url()->current() }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl font-medium hover:bg-gray-50 focus:ring-2 focus:ring-gray-200 transition-all duration-150 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Refresh Page
            </a>
        </div>
        <p class="text-xs text-gray-400 mt-8">
            &copy; {{ date('Y') }} {{ config('app.name', 'Kicukiro LMS') }}
        </p>
    </div>
</body>
</html>
