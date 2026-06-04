@extends('layouts.admin')

@section('page-title', 'Manage Courses')
@section('title', 'Courses')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">All Courses</h2>
            <p class="text-gray-500 text-sm mt-1">Manage your course catalog</p>
        </div>
        <a href="{{ route('admin.courses.create') }}"
           class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-150 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Course
        </a>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <form action="{{ route('admin.courses.index') }}" method="GET" class="flex gap-3">
            <div class="relative flex-1 max-w-md">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search courses by title, description, or instructor..."
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>
            <button type="submit"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors text-sm">
                Search
            </button>
            @if(request('search'))
            <a href="{{ route('admin.courses.index') }}"
               class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg font-medium hover:bg-gray-50 transition-colors text-sm flex items-center">
                Clear
            </a>
            @endif
        </form>
    </div>

    @if($courses->isEmpty())
    <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No Courses Yet</h3>
        <p class="text-gray-500 mb-6">Create your first course to get started.</p>
        <a href="{{ route('admin.courses.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">Create Course</a>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Title</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Lessons</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Enrollments</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Created</th>
                    <th class="text-right px-6 py-4 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($courses as $course)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-700">
                            {{ $course->title }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $course->total_lessons }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">
                            {{ $course->enrollments_count }} enrolled
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $course->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.courses.edit', $course) }}"
                               class="px-3 py-1.5 text-sm font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this course?');">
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
    <div class="mt-4">
        {{ $courses->links() }}
    </div>
    @endif
</div>
@endsection
