@extends('layouts.admin')

@section('page-title', 'Create Course')
@section('title', 'Create Course')

@section('content')
<div class="p-8 max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">New Course</h2>

        <form action="{{ route('admin.courses.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Course Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                    placeholder="e.g., Introduction to Web Development">
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" id="description" rows="4" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                    placeholder="Describe what students will learn...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="instructor" class="block text-sm font-medium text-gray-700 mb-1">Instructor (optional)</label>
                    <input type="text" name="instructor" id="instructor" value="{{ old('instructor') }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="e.g., Dr. Jane Smith">
                    @error('instructor')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (optional)</label>
                    <input type="text" name="duration" id="duration" value="{{ old('duration') }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="e.g., 8 weeks or 40 hours">
                    @error('duration')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="total_lessons" class="block text-sm font-medium text-gray-700 mb-1">Total Lessons</label>
                <input type="number" name="total_lessons" id="total_lessons" value="{{ old('total_lessons') }}" required min="1" max="100"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                @error('total_lessons')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Image URL (optional)</label>
                <input type="url" name="image" id="image" value="{{ old('image') }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                    placeholder="https://example.com/course-image.jpg">
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-150">
                    Create Course
                </button>
                <a href="{{ route('admin.courses.index') }}"
                   class="px-6 py-2.5 text-gray-600 font-medium hover:text-gray-800 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
