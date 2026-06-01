@extends('layouts.admin')

@section('page-title', $lesson->title)
@section('title', 'Lesson Preview')

@section('content')
<div class="p-8 max-w-4xl">
    <div class="flex items-center gap-2 text-sm text-blue-600 mb-4">
        <a href="{{ route('admin.courses.index') }}" class="hover:underline">Courses</a>
        <span>/</span>
        <a href="{{ route('admin.courses.lessons.index', $course) }}" class="hover:underline">{{ $course->title }}</a>
        <span>/</span>
        <span class="text-gray-500">{{ $lesson->title }}</span>
    </div>

    <!-- Video -->
    @if($lesson->video_url)
    <div class="bg-black rounded-xl overflow-hidden mb-8 aspect-video">
        <iframe src="{{ $lesson->video_url }}" class="w-full h-full" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen></iframe>
    </div>
    @endif

    <!-- Content -->
    <div class="bg-white rounded-xl border border-gray-200 p-8 mb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="text-xs text-gray-400 font-medium">Lesson {{ $lesson->order }}</span>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">{{ $lesson->title }}</h1>
            </div>
            <a href="{{ route('admin.courses.lessons.edit', [$course, $lesson]) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                Edit Lesson
            </a>
        </div>

        <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed whitespace-pre-wrap">
            {{ $lesson->content }}
        </div>

        @if($lesson->attachments && count($lesson->attachments) > 0)
        <div class="mt-8 pt-6 border-t border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">📎 Attachments</h3>
            <div class="space-y-2">
                @foreach($lesson->attachments as $url)
                <a href="{{ $url }}" target="_blank"
                   class="flex items-center gap-3 px-4 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-sm">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="text-blue-600 hover:underline truncate">{{ $url }}</span>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
