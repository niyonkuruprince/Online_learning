@extends('layouts.student')

@section('page-title', 'Student Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="p-8 space-y-8">

    {{-- ═══════════════════════════════════════════════════════════════
         WELCOME HERO
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 rounded-2xl p-8 text-white shadow-xl shadow-blue-200/40 relative overflow-hidden">
        {{-- Decorative circles --}}
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/5 rounded-full"></div>
        <div class="absolute -bottom-6 -left-6 w-28 h-28 bg-white/5 rounded-full"></div>

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 relative z-10">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold mb-1">
                    Welcome back, {{ auth()->user()->name }}! 👋
                </h2>
                <p class="text-blue-100 text-sm sm:text-base">
                    @if($streak > 0)
                        You're on a <strong>{{ $streak }}-day learning streak</strong>! Keep the momentum going.
                    @elseif($activeCourses->count() > 0)
                        You have <strong>{{ $activeCourses->count() }} active course(s)</strong> waiting for you.
                    @else
                        Start your learning journey today — browse available courses below.
                    @endif
                </p>
            </div>
            <a href="{{ route('student.courses') }}"
               class="inline-flex items-center gap-2 px-6 py-2.5 bg-white text-blue-700 rounded-xl font-semibold text-sm hover:bg-blue-50 hover:scale-105 transition-all duration-150 shadow-lg flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Browse Courses
            </a>
        </div>

        {{-- Stats grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mt-8 relative z-10">
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm hover:bg-white/15 transition-colors">
                <p class="text-blue-200 text-xs font-medium uppercase tracking-wider">Active</p>
                <p class="text-2xl font-bold mt-1">{{ $activeCourses->count() }}</p>
                <p class="text-blue-200/70 text-xs mt-0.5">courses</p>
            </div>
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm hover:bg-white/15 transition-colors">
                <p class="text-blue-200 text-xs font-medium uppercase tracking-wider">Completed</p>
                <p class="text-2xl font-bold mt-1">{{ $completedCourses->count() }}</p>
                <p class="text-blue-200/70 text-xs mt-0.5">courses</p>
            </div>
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm hover:bg-white/15 transition-colors">
                <p class="text-blue-200 text-xs font-medium uppercase tracking-wider">Lessons Done</p>
                <p class="text-2xl font-bold mt-1">{{ $totalLessonsCompleted }}</p>
                <p class="text-blue-200/70 text-xs mt-0.5">of {{ $totalLessonsAvailable }}</p>
            </div>
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm hover:bg-white/15 transition-colors">
                <p class="text-blue-200 text-xs font-medium uppercase tracking-wider">🔥 Streak</p>
                <p class="text-2xl font-bold mt-1">{{ $streak }}</p>
                <p class="text-blue-200/70 text-xs mt-0.5">day{{ $streak !== 1 ? 's' : '' }}</p>
            </div>
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm hover:bg-white/15 transition-colors">
                <p class="text-blue-200 text-xs font-medium uppercase tracking-wider">Certificates</p>
                <p class="text-2xl font-bold mt-1">{{ $certificatesCount }}</p>
                <p class="text-blue-200/70 text-xs mt-0.5">earned</p>
            </div>
            <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm hover:bg-white/15 transition-colors">
                <p class="text-blue-200 text-xs font-medium uppercase tracking-wider">Materials</p>
                <p class="text-2xl font-bold mt-1">{{ $materialsCount }}</p>
                <p class="text-blue-200/70 text-xs mt-0.5">available</p>
            </div>
        </div>

        {{-- Overall progress bar --}}
        @if($totalLessonsAvailable > 0)
        <div class="mt-6 bg-white/10 rounded-xl p-4 backdrop-blur-sm relative z-10">
            <div class="flex items-center justify-between text-sm mb-2">
                <span class="text-blue-100 font-medium">Overall Progress</span>
                <span class="text-white font-bold">{{ $overallProgress }}%</span>
            </div>
            <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-300 to-green-400 h-3 rounded-full transition-all duration-700 ease-out"
                     style="width: {{ $overallProgress }}%"></div>
            </div>
        </div>
        @endif
    </div>


    {{-- ═══════════════════════════════════════════════════════════════
         EMPTY STATE — No Enrollments
    ═══════════════════════════════════════════════════════════════ --}}
    @if($enrollments->isEmpty())
    <div class="text-center py-16 bg-white rounded-2xl border border-gray-200 shadow-sm">
        <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-blue-50 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
            <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">No Enrollments Yet</h3>
        <p class="text-gray-500 mb-8 max-w-md mx-auto">
            Start your learning journey by enrolling in a course. Explore our catalog and find something that interests you.
        </p>

        {{-- Show available courses even when not enrolled --}}
        @if(isset($availableCourses) && $availableCourses->isNotEmpty())
        <div class="max-w-4xl mx-auto text-left">
            <h4 class="text-base font-semibold text-gray-700 mb-4">Available Courses</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($availableCourses as $course)
                <div class="bg-gray-50 rounded-xl border border-gray-200 p-5 hover:shadow-md hover:border-blue-200 transition-all duration-200 group">
                    <h5 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $course->title }}</h5>
                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $course->description }}</p>
                    <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                        <span class="text-xs text-gray-400 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $course->total_lessons }} lessons
                        </span>
                        <form action="{{ route('student.enroll', $course) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="px-4 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 hover:scale-105 transition-all duration-150">
                                Enroll
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <a href="{{ route('student.courses') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 hover:scale-105 transition-all duration-150 shadow-lg shadow-blue-200/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Browse Available Courses
        </a>
        @endif
    </div>
    @endif


    {{-- ═══════════════════════════════════════════════════════════════
         ACTIVE COURSES
    ═══════════════════════════════════════════════════════════════ --}}
    @if($activeCourses->isNotEmpty())
    <section>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Active Courses
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Continue where you left off</p>
            </div>
            <a href="{{ route('student.courses') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                View All &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($activeCourses as $enrollment)
            @php
                $course = $enrollment->course;
                $pct = $enrollment->progressPercentage();
                $nextLesson = $nextLessons[$course->id] ?? null;
            @endphp
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-blue-200 transition-all duration-200 group">
                {{-- Course header with gradient --}}
                <div class="h-2 bg-gradient-to-r from-blue-500 to-blue-600"></div>

                <div class="p-6">
                    {{-- Title & meta --}}
                    <div class="flex items-start justify-between mb-3">
                        <h4 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors leading-snug">
                            {{ $course->title }}
                        </h4>
                        <span class="text-xs font-medium px-2 py-1 bg-blue-50 text-blue-700 rounded-full ml-2 flex-shrink-0">
                            {{ $pct }}%
                        </span>
                    </div>

                    @if($course->instructor)
                    <p class="text-xs text-gray-400 mb-3 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $course->instructor }}
                    </p>
                    @endif

                    {{-- Progress --}}
                    <div class="mb-4">
                        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-700 ease-out"
                                 style="width: {{ $pct }}%"></div>
                        </div>
                        <div class="flex items-center justify-between mt-1.5">
                            <span class="text-xs text-gray-400">{{ $enrollment->lessons_completed }}/{{ $course->total_lessons }} lessons</span>
                            @if($nextLesson)
                            <span class="text-xs text-blue-500 font-medium">Up next: {{ \Illuminate\Support\Str::limit($nextLesson->title, 22) }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2">
                        <a href="{{ route('student.learning-room', $course) }}"
                           class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-800 hover:scale-[1.02] transition-all duration-150 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            </svg>
                            Continue Learning
                        </a>
                        <form action="{{ route('student.unenroll', $course) }}" method="POST"
                              onsubmit="return confirm('Unenroll from &quot;{{ $course->title }}&quot;? Your progress will be lost.');">
                            @csrf @method('DELETE')
                            <button type="submit" title="Unenroll"
                                class="p-2.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    {{-- Next lesson shortcut --}}
                    @if($nextLesson)
                    <a href="{{ route('student.learning-room-with-lesson', [$course, $nextLesson]) }}"
                       class="mt-3 flex items-center gap-2 text-xs text-blue-600 hover:text-blue-700 font-medium group/link">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                        </svg>
                        Jump to next lesson: <span class="truncate group-hover/link:underline">{{ $nextLesson->title }}</span>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif


    {{-- ═══════════════════════════════════════════════════════════════
         RECENT ACTIVITY
    ═══════════════════════════════════════════════════════════════ --}}
    @if($recentActivity->isNotEmpty())
    <section>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Recent Activity
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Your latest lesson completions</p>
            </div>
            <a href="{{ route('student.history') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                View History &rarr;
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="divide-y divide-gray-50">
                @foreach($recentActivity as $activity)
                <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 transition-colors duration-100">
                    {{-- Checkmark icon --}}
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    {{-- Details --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $activity->lesson_title }}</p>
                        <p class="text-xs text-gray-400">{{ $activity->course_title }}</p>
                    </div>
                    {{-- Time --}}
                    <span class="text-xs text-gray-400 flex-shrink-0">
                        {{ \Carbon\Carbon::parse($activity->completed_at)->diffForHumans() }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif


    {{-- ═══════════════════════════════════════════════════════════════
         COMPLETED COURSES
    ═══════════════════════════════════════════════════════════════ --}}
    @if($completedCourses->isNotEmpty())
    <section>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Completed Courses 🎉
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Certificates available for download</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($completedCourses as $enrollment)
            <div class="bg-white rounded-xl border border-green-200 overflow-hidden hover:shadow-md hover:border-green-300 transition-all duration-200 group">
                <div class="h-1.5 bg-gradient-to-r from-green-400 to-emerald-500"></div>
                <div class="p-5">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-gray-800 group-hover:text-green-700 transition-colors">{{ $enrollment->course->title }}</h4>
                            <p class="text-xs text-gray-400 mt-0.5">
                                Completed {{ $enrollment->updated_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-2">
                        <a href="{{ route('student.certificate', $enrollment->course) }}"
                           class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg text-sm font-medium hover:from-green-600 hover:to-emerald-700 hover:scale-[1.02] transition-all duration-150 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                            View Certificate
                        </a>
                        <a href="{{ route('student.learning-room', $enrollment->course) }}"
                           class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Review course">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif


    {{-- ═══════════════════════════════════════════════════════════════
         MORE COURSES TO EXPLORE (only if enrolled in something)
    ═══════════════════════════════════════════════════════════════ --}}
    @if($availableCourses->isNotEmpty() && $enrollments->isNotEmpty())
    <section>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    More Courses to Explore
                </h3>
                @if($availableCoursesCount > 3)
                <p class="text-xs text-gray-400 mt-0.5">{{ $availableCoursesCount }} courses available</p>
                @endif
            </div>
            <a href="{{ route('student.courses') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                Browse All &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($availableCourses as $course)
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md hover:border-blue-200 transition-all duration-200 group">
                @if($course->image)
                <div class="h-28 rounded-lg bg-cover bg-center mb-3" style="background-image: url('{{ $course->image }}')"></div>
                @endif
                <h4 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $course->title }}</h4>
                @if($course->instructor)
                <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ $course->instructor }}
                </p>
                @endif
                <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $course->description }}</p>
                <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $course->total_lessons }} lessons
                        @if($course->duration)
                        <span class="text-gray-300">·</span>
                        <span>{{ $course->duration }}</span>
                        @endif
                    </span>
                    <form action="{{ route('student.enroll', $course) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-4 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 hover:scale-105 transition-all duration-150">
                            Enroll
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif


    {{-- ═══════════════════════════════════════════════════════════════
         RECENT LEARNING MATERIALS / E-BOOKS
    ═══════════════════════════════════════════════════════════════ --}}
    @if($recentMaterials->isNotEmpty())
    <section>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    E-Books & Learning Materials
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Recently added resources</p>
            </div>
            @if($materialsCount > 6)
            <a href="{{ route('student.materials') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                View All ({{ $materialsCount }}) &rarr;
            </a>
            @else
            <a href="{{ route('student.materials') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                Browse Materials &rarr;
            </a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($recentMaterials as $material)
            <div class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md hover:border-blue-200 transition-all duration-200 flex items-start gap-3 group">
                {{-- Type icon --}}
                <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors duration-150
                    {{ $material->type === 'pdf' ? 'bg-red-50 group-hover:bg-red-100' : '' }}
                    {{ $material->type === 'video' ? 'bg-purple-50 group-hover:bg-purple-100' : '' }}
                    {{ $material->type === 'link' ? 'bg-green-50 group-hover:bg-green-100' : '' }}
                    {{ !in_array($material->type, ['pdf','video','link']) ? 'bg-blue-50 group-hover:bg-blue-100' : '' }}">
                    <svg class="w-6 h-6 {{ $material->type === 'pdf' ? 'text-red-500' : ($material->type === 'video' ? 'text-purple-500' : ($material->type === 'link' ? 'text-green-500' : 'text-blue-500')) }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($material->type === 'pdf')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        @elseif($material->type === 'video')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        @elseif($material->type === 'link')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        @endif
                    </svg>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-medium text-gray-800 truncate group-hover:text-blue-700 transition-colors">{{ $material->title }}</h4>
                    @if($material->description)
                    <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $material->description }}</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-0.5">
                        <span class="font-medium uppercase tracking-wide text-[10px]">{{ $material->type }}</span>
                        @if($material->course)
                            <span class="text-gray-300">·</span>
                            <span>{{ $material->course->title }}</span>
                        @endif
                    </p>

                    @if($material->file_path)
                    <a href="{{ $material->file_path }}" target="_blank"
                       class="inline-flex items-center gap-1 text-xs font-medium mt-2 transition-colors
                              {{ $material->type === 'pdf' ? 'text-red-600 hover:text-red-700' : '' }}
                              {{ $material->type === 'video' ? 'text-purple-600 hover:text-purple-700' : '' }}
                              {{ $material->type === 'link' ? 'text-green-600 hover:text-green-700' : '' }}
                              {{ !in_array($material->type, ['pdf','video','link']) ? 'text-blue-600 hover:text-blue-700' : '' }}">
                        {{ $material->type === 'link' ? 'Open Link' : 'Open' }}
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
