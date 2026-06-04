<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>500 - Server Error - {{ config('app.name', 'Kicukiro LMS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-red-50 text-gray-900 min-h-screen flex items-center justify-center p-6">
    <div class="text-center max-w-md">
        <div class="w-28 h-28 bg-gradient-to-br from-red-100 to-rose-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-100/50">
            <svg class="w-14 h-14 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
        </div>
        <h1 class="text-7xl font-extrabold text-gray-900 mb-2">500</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Server Error</h2>
        <div class="bg-white/80 backdrop-blur rounded-xl border border-gray-200 p-5 mb-8 shadow-sm">
            <p class="text-gray-600 text-sm leading-relaxed">
                Something went wrong on our end. We apologize for the inconvenience. Please try again in a few moments. If the problem persists, contact your system administrator.
            </p>
        </div>
        <div class="flex items-center justify-center gap-3 flex-wrap">
            <button onclick="window.location.reload()"
               class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 focus:ring-2 focus:ring-blue-500/30 transition-all duration-150 shadow-lg shadow-blue-200/40 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Try Again
            </button>
            <a href="/"
               class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl font-medium hover:bg-gray-50 focus:ring-2 focus:ring-gray-200 transition-all duration-150 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Go Home
            </a>
        </div>
        <p class="text-xs text-gray-400 mt-8">
            &copy; {{ date('Y') }} {{ config('app.name', 'Kicukiro LMS') }}
        </p>
    </div>
</body>
</html>
