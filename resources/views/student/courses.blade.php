@extends('layouts.student')

@section('page-title', 'Browse Courses')
@section('title', 'Browse Courses')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Available Courses</h2>
            <p class="text-gray-500 text-sm mt-1">Choose a course to start learning</p>
        </div>
    </div>

    @if($courses->isEmpty())
    <div class="text-center py-16">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No Courses Available</h3>
        <p class="text-gray-500">Courses will appear here once they are created by the admin.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($courses as $course)
        @php
            $isEnrolled = auth()->user()->courses()->where('course_id', $course->id)->exists();
        @endphp
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-200 group">
            @if($course->image)
            <div class="h-40 bg-cover bg-center" style="background-image: url('{{ $course->image }}')"></div>
            @else
            <div class="h-40 bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            @endif
            <div class="p-6">
                <h3 class="font-semibold text-gray-800 text-lg mb-2 group-hover:text-blue-600 transition-colors">
                    {{ $course->title }}
                </h3>
                @if($course->instructor)
                <p class="text-xs text-gray-400 mb-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ $course->instructor }}
                </p>
                @endif
                <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $course->description }}</p>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $course->total_lessons }} Lessons</span>
                        @if($course->duration)
                        <span class="text-gray-300">·</span>
                        <span>{{ $course->duration }}</span>
                        @endif
                    </div>
                    <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full">{{ $course->enrollments_count ?? 0 }} enrolled</span>
                </div>

                @if($isEnrolled)
                <div class="flex items-center gap-2">
                    <a href="{{ route('student.learning-room', $course) }}"
                       class="flex-1 text-center px-4 py-2.5 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition-colors duration-150">
                        Continue Learning
                    </a>
                    <form action="{{ route('student.unenroll', $course) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to unenroll from \"{{ $course->title }}\"? Your progress will be lost.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-3 py-2.5 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                            title="Unenroll from this course">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
                @else
                <form action="{{ route('student.enroll', $course) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors duration-150">
                        Enroll Now
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $courses->links() }}
    </div>
    @endif
</div>
@endsection
