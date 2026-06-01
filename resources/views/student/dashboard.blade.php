@extends('layouts.student')

@section('page-title', 'Student Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="p-8">
    <!-- Welcome & Stats -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-8 text-white mb-8">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h2>
                <p class="text-blue-100">Continue your learning journey. You're making great progress.</p>
            </div>
            <a href="{{ route('student.courses') }}"
               class="px-6 py-2.5 bg-white text-blue-700 rounded-lg font-semibold text-sm hover:bg-blue-50 transition-colors duration-150">
                Browse Courses
            </a>
        </div>
        <div class="grid grid-cols-3 gap-6 mt-8">
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                <p class="text-blue-200 text-sm">Active Courses</p>
                <p class="text-3xl font-bold mt-1">{{ $activeCourses->count() }}</p>
            </div>
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                <p class="text-blue-200 text-sm">Completed</p>
                <p class="text-3xl font-bold mt-1">{{ $completedCourses->count() }}</p>
            </div>
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                <p class="text-blue-200 text-sm">Total Enrolled</p>
                <p class="text-3xl font-bold mt-1">{{ $enrollments->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Active Courses -->
    @if($activeCourses->isNotEmpty())
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Active Courses</h3>
            <a href="{{ route('student.courses') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">View All</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($activeCourses as $enrollment)
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow duration-200">
                <div class="p-6">
                    <h4 class="font-semibold text-gray-800 mb-2">{{ $enrollment->course->title }}</h4>
                    <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $enrollment->course->description }}</p>

                    <!-- Progress Bar -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="text-gray-500">Progress</span>
                            <span class="font-medium text-blue-600">{{ $enrollment->progressPercentage() }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5">
                            <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-500"
                                 style="width: {{ $enrollment->progressPercentage() }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">{{ $enrollment->lessons_completed }}/{{ $enrollment->course->total_lessons }} lessons</p>
                    </div>

                    <a href="{{ route('student.learning-room', $enrollment->course) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Continue Learning
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Completed Courses -->
    @if($completedCourses->isNotEmpty())
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Completed Courses 🎉</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($completedCourses as $enrollment)
            <div class="bg-white rounded-xl border border-green-200 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h4 class="font-semibold text-gray-800">{{ $enrollment->course->title }}</h4>
                    </div>
                    <a href="{{ route('student.certificate', $enrollment->course) }}"
                       class="inline-flex items-center gap-2 text-sm text-green-600 hover:text-green-700 font-medium mt-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        View Certificate
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Empty State -->
    @if($enrollments->isEmpty())
    <div class="text-center py-16">
        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No Enrollments Yet</h3>
        <p class="text-gray-500 mb-6">Start your learning journey by enrolling in a course.</p>
        <a href="{{ route('student.courses') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-150">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Browse Available Courses
        </a>
    </div>
    @endif

    <!-- Available Courses (if not enrolled in any) -->
    @if($availableCourses->isNotEmpty() && $enrollments->isNotEmpty())
    <div>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">More Courses to Explore</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($availableCourses->take(3) as $course)
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h4 class="font-semibold text-gray-800 mb-2">{{ $course->title }}</h4>
                <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $course->description }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400">{{ $course->total_lessons }} lessons</span>
                    <form action="{{ route('student.enroll', $course) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors duration-150">
                            Enroll Now
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
