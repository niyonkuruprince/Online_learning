@extends('layouts.app')

@section('title', 'Offline')

@section('body')
<div class="min-h-screen flex items-center justify-center p-8">
    <div class="text-center max-w-md">
        <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728m-2.829-2.829a5 5 0 000-7.07m-4.243 4.243a1 1 0 010-1.414m-5.657 5.657a9 9 0 010-12.728"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">You're Offline</h2>
        <p class="text-gray-500 mb-6">Please check your internet connection. Some previously loaded content may still be available.</p>
        <button onclick="window.location.reload()"
            class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
            Try Again
        </button>
    </div>
</div>
@endsection
