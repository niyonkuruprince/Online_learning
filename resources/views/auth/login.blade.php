@extends('layouts.guest')

@section('title', 'Sign In - Kicukiro LMS')

@section('body')
<div id="login-container" class="min-h-screen flex items-center justify-center p-4 sm:p-6 relative overflow-hidden">
    {{-- Dynamic background — light (student) or dark (admin) --}}
    <div id="bg-gradient" class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-indigo-50">
        <div id="bg-pattern" class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(99, 102, 241, 0.1) 0%, transparent 50%);"></div>
    </div>

    {{-- Decorative floating elements --}}
    <div id="deco-1" class="absolute top-20 left-10 w-64 h-64 bg-blue-200/20 rounded-full blur-3xl animate-pulse" style="animation-duration: 4s;"></div>
    <div id="deco-2" class="absolute bottom-20 right-10 w-48 h-48 bg-indigo-200/20 rounded-full blur-3xl animate-pulse" style="animation-duration: 5s; animation-delay: 1s;"></div>

    <div class="w-full max-w-sm relative z-10">
        {{-- Main Card --}}
        <div id="login-card" class="bg-white/80 backdrop-blur-xl rounded-2xl border border-white/50 shadow-xl shadow-blue-900/5 p-8 transition-all duration-500">
            {{-- Role Toggle --}}
            <div class="flex bg-gray-100/80 rounded-xl p-1 mb-8" role="tablist">
                <button type="button" id="role-student"
                    class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 active-tab"
                    onclick="setRole('student')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                    Student
                </button>
                <button type="button" id="role-admin"
                    class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200"
                    onclick="setRole('admin')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Admin
                </button>
            </div>

            {{-- Logo & Header (changes with role) --}}
            <div class="text-center mb-8">
                <div id="logo-box" class="w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-blue-200/50 transform hover:scale-105 transition-all duration-500">
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h2 id="welcome-title" class="text-2xl font-bold text-gray-900 transition-colors duration-500">Welcome Back</h2>
                <p id="welcome-sub" class="text-gray-500 text-sm mt-1.5 transition-colors duration-500">Sign in to continue your learning journey</p>
            </div>

            {{-- Flash Messages --}}
            @if (session('error'))
                <div class="bg-red-50/90 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-sm mb-5 flex items-start gap-3 animate-slideDown" role="alert">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-50/90 border border-green-200 text-green-700 px-4 py-3.5 rounded-xl text-sm mb-5 flex items-start gap-3 animate-slideDown" role="alert">
                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm bg-white/50 @error('email') border-red-300 ring-1 ring-red-200 @enderror transition-all duration-150"
                        placeholder="you@example.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" id="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm bg-white/50 @error('password') border-red-300 ring-1 ring-red-200 @enderror transition-all duration-150"
                        placeholder="Enter your password">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember & Submit --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500/30 transition-shadow cursor-pointer">
                        <span class="text-sm text-gray-600">Remember me</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold text-sm hover:from-blue-700 hover:to-indigo-700 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all duration-150 shadow-lg shadow-blue-200/40 hover:shadow-xl hover:shadow-blue-200/50 active:scale-[0.98]">
                    <span class="flex items-center justify-center gap-2">
                        Sign In
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </span>
                </button>
            </form>

            {{-- Footer --}}
            <p class="text-center text-sm text-gray-500 mt-7">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline transition-colors">Create one</a>
            </p>
        </div>

        {{-- Branding --}}
        <p class="text-center text-xs text-gray-400 mt-6">
            &copy; {{ date('Y') }} Kicukiro Online Learning Management System
        </p>
    </div>
</div>

@push('styles')
<style>
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slideDown { animation: slideDown 0.3s ease-out; }

    /* Role toggle active state */
    .active-tab {
        background: white;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        color: #1e40af;
    }
</style>
@endpush

@push('scripts')
<script>
function setRole(role) {
    const studentBtn = document.getElementById('role-student');
    const adminBtn = document.getElementById('role-admin');
    const card = document.getElementById('login-card');
    const bgGradient = document.getElementById('bg-gradient');
    const bgPattern = document.getElementById('bg-pattern');
    const deco1 = document.getElementById('deco-1');
    const deco2 = document.getElementById('deco-2');
    const logoBox = document.getElementById('logo-box');
    const welcomeTitle = document.getElementById('welcome-title');
    const welcomeSub = document.getElementById('welcome-sub');

    if (role === 'student') {
        // Student theme — light & bright
        studentBtn.classList.add('active-tab');
        studentBtn.classList.remove('text-gray-500');
        adminBtn.classList.remove('active-tab');
        adminBtn.classList.add('text-gray-500');

        bgGradient.className = 'absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-indigo-50';
        bgPattern.style.opacity = '0.3';
        bgPattern.style.backgroundImage = "radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(99, 102, 241, 0.1) 0%, transparent 50%)";

        deco1.className = 'absolute top-20 left-10 w-64 h-64 bg-blue-200/20 rounded-full blur-3xl animate-pulse';
        deco2.className = 'absolute bottom-20 right-10 w-48 h-48 bg-indigo-200/20 rounded-full blur-3xl animate-pulse';

        card.className = 'bg-white/80 backdrop-blur-xl rounded-2xl border border-white/50 shadow-xl shadow-blue-900/5 p-8 transition-all duration-500';

        logoBox.className = 'w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-blue-200/50 transform hover:scale-105 transition-all duration-500';

        welcomeTitle.className = 'text-2xl font-bold text-gray-900 transition-colors duration-500';
        welcomeTitle.textContent = 'Welcome Back';

        welcomeSub.className = 'text-gray-500 text-sm mt-1.5 transition-colors duration-500';
        welcomeSub.textContent = 'Sign in to continue your learning journey';
    } else {
        // Admin theme — dark & bold
        adminBtn.classList.add('active-tab');
        adminBtn.classList.remove('text-gray-500');
        studentBtn.classList.remove('active-tab');
        studentBtn.classList.add('text-gray-500');

        bgGradient.className = 'absolute inset-0 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900';
        bgPattern.style.opacity = '0.2';
        bgPattern.style.backgroundImage = "radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.3) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(99, 102, 241, 0.2) 0%, transparent 50%)";

        deco1.className = 'absolute top-20 left-10 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl animate-pulse';
        deco2.className = 'absolute bottom-20 right-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl animate-pulse';

        card.className = 'bg-white/5 backdrop-blur-xl rounded-2xl border border-blue-700/30 shadow-2xl shadow-blue-900/40 p-8 transition-all duration-500';

        logoBox.className = 'w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-blue-500/20 transform hover:scale-105 transition-all duration-500';

        welcomeTitle.className = 'text-2xl font-bold text-white transition-colors duration-500';
        welcomeTitle.textContent = 'Admin Portal';

        welcomeSub.className = 'text-blue-200/70 text-sm mt-1.5 transition-colors duration-500';
        welcomeSub.textContent = 'Administrator access to the management panel';
    }
}
</script>
@endpush
@endsection
