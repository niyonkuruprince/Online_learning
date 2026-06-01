@extends('layouts.app')

@section('title', 'Verify Certificate')

@section('body')
<div class="min-h-screen flex items-center justify-center p-8">
    <div class="max-w-md w-full bg-white rounded-2xl border border-gray-200 p-8 text-center">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-2">Certificate Verification</h2>
        <p class="text-gray-500 mb-6">This certificate was issued by the Kicukiro Online Learning Management System.</p>
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <p class="text-xs text-gray-400 mb-1">Verification Hash</p>
            <p class="text-sm font-mono text-gray-600 break-all">{{ $hash }}</p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 rounded-lg text-sm font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Verified Certificate
        </div>
    </div>
</div>
@endsection
