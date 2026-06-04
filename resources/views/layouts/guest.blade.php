<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1e40af">

    <title>@yield('title', config('app.name', 'Kicukiro LMS'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex flex-col">
    <!-- Flash Messages -->
    @if (session('success'))
        <div data-flash class="fixed top-4 right-4 z-50 bg-green-50 border border-green-200 text-green-700 px-5 py-3.5 rounded-xl shadow-lg text-sm flex items-center gap-2.5 cursor-pointer max-w-sm" title="Click to dismiss">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div data-flash class="fixed top-4 right-4 z-50 bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-xl shadow-lg text-sm flex items-center gap-2.5 cursor-pointer max-w-sm" title="Click to dismiss">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @yield('body')

    @vite(['resources/js/app.js'])
    @stack('scripts')

    <!-- Auto-dismiss flash messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const flashMessages = document.querySelectorAll('[data-flash]');
            flashMessages.forEach(function(msg) {
                setTimeout(function() {
                    msg.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    msg.style.opacity = '0';
                    msg.style.transform = 'translateY(-10px)';
                    setTimeout(function() { msg.remove(); }, 500);
                }, 5000);
                msg.addEventListener('click', function() {
                    msg.style.transition = 'opacity 0.3s ease';
                    msg.style.opacity = '0';
                    setTimeout(function() { msg.remove(); }, 300);
                });
            });
        });
    </script>
</body>
</html>
