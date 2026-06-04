<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>403 - Access Denied - {{ config('app.name', 'Kicukiro LMS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-blue-50 text-gray-900 min-h-screen flex items-center justify-center p-6">
    <div class="text-center max-w-md">
        {{-- Icon --}}
        <div class="w-28 h-28 bg-gradient-to-br from-red-100 to-red-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-100/50">
            <svg class="w-14 h-14 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
        </div>

        {{-- Heading --}}
        <h1 class="text-7xl font-extrabold text-gray-900 mb-2">403</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-3">Access Forbidden</h2>

        {{-- Message --}}
        <div class="bg-white/80 backdrop-blur rounded-xl border border-gray-200 p-5 mb-8 shadow-sm">
            <p class="text-gray-600 text-sm leading-relaxed">
                @if(isset($exception) && $exception->getMessage() !== '')
                    {{ $exception->getMessage() }}
                @else
                    You do not have permission to access this page. If you believe this is a mistake, please contact your system administrator.
                @endif
            </p>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-center gap-3 flex-wrap">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 focus:ring-2 focus:ring-blue-500/30 transition-all duration-150 shadow-lg shadow-blue-200/40 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Go Back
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
