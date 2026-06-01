@extends('layouts.admin')

@section('page-title', 'Create Lesson')
@section('title', 'Create Lesson')

@section('content')
<div class="p-8 max-w-3xl">
    <div class="flex items-center gap-2 text-sm text-blue-600 mb-4">
        <a href="{{ route('admin.courses.index') }}" class="hover:underline">Courses</a>
        <span>/</span>
        <a href="{{ route('admin.courses.lessons.index', $course) }}" class="hover:underline">{{ $course->title }}</a>
        <span>/</span>
        <span class="text-gray-500">New Lesson</span>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">New Lesson for "{{ $course->title }}"</h2>

        <form action="{{ route('admin.courses.lessons.store', $course) }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Lesson Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="e.g., Introduction to HTML">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order / Position</label>
                    <input type="number" name="order" id="order" value="{{ old('order', $nextOrder) }}" required min="1"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @error('order')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Lesson Content</label>
                <textarea name="content" id="content" rows="15" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm font-mono"
                    placeholder="Write your lesson content here...">{{ old('content') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Plain text supported. Line breaks will be preserved.</p>
                @error('content')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="video_url" class="block text-sm font-medium text-gray-700 mb-1">Video URL (optional)</label>
                <input type="url" name="video_url" id="video_url" value="{{ old('video_url') }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                    placeholder="https://www.youtube.com/embed/... or https://player.vimeo.com/video/...">
                @error('video_url')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Attachments (optional)</label>
                <div id="attachments-container">
                    <div class="flex items-center gap-2 mb-2 attachment-row">
                        <input type="url" name="attachments[]" placeholder="https://example.com/document.pdf"
                            class="flex-1 px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <button type="button" onclick="this.parentElement.remove()"
                            class="px-3 py-2.5 text-red-500 hover:bg-red-50 rounded-lg text-sm">Remove</button>
                    </div>
                </div>
                <button type="button" onclick="addAttachment()"
                    class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    + Add another attachment
                </button>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    Create Lesson
                </button>
                <a href="{{ route('admin.courses.lessons.index', $course) }}"
                   class="px-6 py-2.5 text-gray-600 font-medium hover:text-gray-800 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function addAttachment() {
        const container = document.getElementById('attachments-container');
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2 mb-2 attachment-row';
        row.innerHTML = `
            <input type="url" name="attachments[]" placeholder="https://example.com/document.pdf"
                class="flex-1 px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
            <button type="button" onclick="this.parentElement.remove()"
                class="px-3 py-2.5 text-red-500 hover:bg-red-50 rounded-lg text-sm">Remove</button>
        `;
        container.appendChild(row);
    }
</script>
@endpush
@endsection
