@extends('layouts.admin')

@section('page-title', "Lessons: {$course->title}")
@section('title', 'Course Lessons')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="flex items-center gap-2 text-sm text-blue-600 mb-2">
                <a href="{{ route('admin.courses.index') }}" class="hover:underline">Courses</a>
                <span>/</span>
                <a href="{{ route('admin.courses.show', $course) }}" class="hover:underline">{{ $course->title }}</a>
                <span>/</span>
                <span class="text-gray-500">Lessons</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $course->title }} — Lessons</h2>
            <p class="text-gray-500 text-sm mt-1">{{ $lessons->count() }} of {{ $course->total_lessons }} lessons created</p>
        </div>
        <a href="{{ route('admin.courses.lessons.create', $course) }}"
           class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Lesson
        </a>
    </div>

    @if($lessons->isEmpty())
    <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No Lessons Yet</h3>
        <p class="text-gray-500 mb-6">Create the first lesson for this course.</p>
        <a href="{{ route('admin.courses.lessons.create', $course) }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
            Create First Lesson
        </a>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600 w-16">#</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Title</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Content Preview</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Media</th>
                    <th class="text-right px-6 py-4 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($lessons as $lesson)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-gray-400 font-medium">{{ $lesson->order }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.courses.lessons.show', [$course, $lesson]) }}"
                           class="font-medium text-blue-600 hover:text-blue-700">
                            {{ $lesson->title }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-gray-500 max-w-xs truncate">
                        {{ Str::limit(strip_tags($lesson->content), 80) }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            @if($lesson->video_url)
                            <span class="px-2 py-0.5 text-xs font-medium bg-purple-100 text-purple-700 rounded-full">Video</span>
                            @endif
                            @if($lesson->attachments)
                            <span class="px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-600 rounded-full">Files</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.courses.lessons.edit', [$course, $lesson]) }}"
                               class="px-3 py-1.5 text-sm font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form action="{{ route('admin.courses.lessons.destroy', [$course, $lesson]) }}" method="POST"
                                  onsubmit="return confirm('Delete this lesson? Students will lose progress on it.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Re-order info -->
    <p class="text-xs text-gray-400 mt-4">Lessons are displayed in order. Edit a lesson to change its position.</p>
    @endif
</div>
@endsection
