@extends('layouts.admin')

@section('page-title', 'New Enrollment')
@section('title', 'Enrollments')

@section('content')
<div class="p-8 max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 p-8">
        <div class="flex items-center gap-2 text-sm text-blue-600 mb-6">
            <a href="{{ route('admin.enrollments') }}" class="hover:underline">Enrollments</a>
            <span>/</span>
            <span class="text-gray-500">New Enrollment</span>
        </div>

        <h2 class="text-xl font-bold text-gray-800 mb-6">Enroll Student in Course</h2>

        <form action="{{ route('admin.enrollments.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Student</label>
                <select name="user_id" id="user_id" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                    <option value="">Select a student...</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->name }} ({{ $student->email }})
                    </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="course_id" class="block text-sm font-medium text-gray-700 mb-1">Course</label>
                <select name="course_id" id="course_id" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                    <option value="">Select a course...</option>
                    @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->title }} ({{ $course->total_lessons }} lessons)
                    </option>
                    @endforeach
                </select>
                @error('course_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg text-sm flex items-start gap-2">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>The student will receive an SMS notification about the enrollment (if a phone number is on file).</span>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-150">
                    Enroll Student
                </button>
                <a href="{{ route('admin.enrollments') }}"
                   class="px-6 py-2.5 text-gray-600 font-medium hover:text-gray-800 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
