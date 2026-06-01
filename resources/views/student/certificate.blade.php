@extends('layouts.student')

@section('page-title', 'Certificate of Completion')
@section('title', 'Certificate')

@section('content')
<div class="p-8 max-w-4xl mx-auto">
    <!-- Certificate -->
    <div class="bg-white rounded-2xl border-2 border-gray-200 p-12 shadow-xl" id="certificate">
        <!-- Top Border Decoration -->
        <div class="h-2 bg-gradient-to-r from-blue-600 via-yellow-500 to-green-600 rounded-full mb-8"></div>

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Certificate of Completion</h1>
            <p class="text-gray-500">This certifies that</p>
        </div>

        <!-- Name -->
        <div class="text-center mb-6">
            <div class="inline-block border-b-2 border-blue-600 pb-2 px-12">
                <h2 class="text-3xl font-bold text-blue-700">{{ $user->name }}</h2>
            </div>
        </div>

        <div class="text-center mb-8">
            <p class="text-gray-600 text-lg">has successfully completed the course</p>
        </div>

        <!-- Course Title -->
        <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-800">{{ $course->title }}</h3>
            <p class="text-gray-500 mt-2">{{ $course->description }}</p>
        </div>

        <!-- Details -->
        <div class="flex items-center justify-center gap-12 mb-8">
            <div class="text-center">
                <p class="text-sm text-gray-400">Completion Date</p>
                <p class="font-semibold text-gray-700">{{ $enrollment->updated_at->format('F d, Y') }}</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-gray-400">Lessons Completed</p>
                <p class="font-semibold text-gray-700">{{ $course->total_lessons }} Lessons</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-gray-400">Certificate ID</p>
                <p class="font-semibold text-gray-700">{{ $certificateId }}</p>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 pt-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-400">Issued by</p>
                    <p class="font-semibold text-gray-700">Kicukiro Online Learning Management System</p>
                    <p class="text-xs text-gray-400 mt-1">Education Center, Kicukiro District, Rwanda</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-400">Verification Hash</p>
                    <p class="text-xs font-mono text-gray-500 max-w-[200px] break-all">{{ $verificationHash }}</p>
                    <a href="{{ route('certificate.verify', $verificationHash) }}"
                       class="text-xs text-blue-600 hover:underline mt-1 inline-block">
                        Verify Certificate →
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Border Decoration -->
        <div class="h-2 bg-gradient-to-r from-green-600 via-yellow-500 to-blue-600 rounded-full mt-8"></div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-center gap-4 mt-8">
        <button onclick="window.print()"
            class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-150 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print Certificate
        </button>
        <a href="{{ route('student.dashboard') }}"
           class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors duration-150">
            Back to Dashboard
        </a>
    </div>
</div>

@push('styles')
<style media="print">
    body { background: white; }
    @page { margin: 0; }
    .min-h-screen { display: flex; align-items: center; justify-content: center; }
    aside, header, .p-8 > .flex, button, a:not([href*="certificate"]) { display: none !important; }
</style>
@endpush
@endsection
