@extends('layouts.admin')

@section('page-title', $course->title)
@section('title', 'Course Details')

@section('content')
<div class="p-8">
    <div class="flex items-start justify-between mb-6">
        <div>
            <div class="flex items-center gap-2 text-sm text-blue-600 mb-2">
                <a href="{{ route('admin.courses.index') }}" class="hover:underline">Courses</a>
                <span>/</span>
                <span class="text-gray-500">{{ $course->title }}</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $course->title }}</h2>
            <p class="text-gray-500 mt-1">{{ $course->description }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.courses.lessons.index', $course) }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors">
                Manage Lessons
            </a>
            <a href="{{ route('admin.courses.edit', $course) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                Edit Course
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-400">Total Lessons</p>
            <p class="text-2xl font-bold text-gray-800">{{ $course->total_lessons }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-400">Enrolled Students</p>
            <p class="text-2xl font-bold text-gray-800">{{ $course->enrollments_count }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-400">Completion Rate</p>
            <p class="text-2xl font-bold text-gray-800">{{ $course->completionRate() }}%</p>
        </div>
        @if($course->duration)
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-400">Duration</p>
            <p class="text-2xl font-bold text-gray-800">{{ $course->duration }}</p>
        </div>
        @endif
    </div>

    @if($course->instructor)
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-8 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-400">Instructor</p>
            <p class="font-medium text-gray-700">{{ $course->instructor }}</p>
        </div>
    </div>
    @endif

    <!-- Enrolled Students -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Enrolled Students ({{ $course->enrollments_count }})</h3>
        </div>
        @if($course->enrollments->isEmpty())
        <div class="p-6 text-center text-gray-500 text-sm">No students enrolled yet.</div>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Student</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Progress</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Enrolled</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($course->enrollments as $enrollment)
                <tr>
                    <td class="px-6 py-3 font-medium text-gray-700">{{ $enrollment->user->name }}</td>
                    <td class="px-6 py-3">{{ $enrollment->lessons_completed }}/{{ $course->total_lessons }}</td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-0.5 text-xs font-medium rounded-full
                            {{ $enrollment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-gray-500">{{ $enrollment->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
