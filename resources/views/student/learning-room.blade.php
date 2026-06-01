@extends('layouts.student')

@section('page-title', $course->title)
@section('title', $course->title)

@section('content')
<div class="flex h-[calc(100vh-4rem)]">
    <!-- Lesson Sidebar -->
    <aside class="w-80 bg-white border-r border-gray-200 flex flex-col flex-shrink-0 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <div class="flex items-center gap-2 text-sm text-blue-600 mb-2">
                <a href="{{ route('student.courses') }}" class="hover:underline">Courses</a>
                <span>/</span>
            </div>
            <h2 class="font-semibold text-gray-800 truncate">{{ $course->title }}</h2>
            <!-- Progress Summary -->
            <div class="mt-3">
                <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                    <span>{{ $enrollment->lessons_completed }}/{{ $course->total_lessons }} lessons</span>
                    <span class="font-medium {{ $progress == 100 ? 'text-green-600' : 'text-blue-600' }}">{{ $progress }}%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-1.5">
                    <div class="h-1.5 rounded-full transition-all duration-500 {{ $progress == 100 ? 'bg-green-500' : 'bg-blue-600' }}"
                         style="width: {{ $progress }}%"></div>
                </div>
            </div>
        </div>

        <!-- Lesson List -->
        <div class="flex-1 overflow-y-auto">
            @if(isset($noLessons) && $noLessons)
            <div class="p-6 text-center text-sm text-gray-400">
                <p>No lessons available yet for this course.</p>
            </div>
            @else
            <div class="py-2">
                @foreach($allLessons as $index => $lesson)
                    @php
                        $isCompleted = in_array($lesson->id, $completedLessonIds ?? []);
                        $isCurrent = isset($currentLesson) && $currentLesson->id === $lesson->id;
                        $isLocked = !$isCompleted && !$isCurrent && $index > 0 && !in_array($allLessons[$index - 1]->id, $completedLessonIds ?? []) && $allLessons[$index - 1]->id !== ($currentLesson->id ?? null);
                    @endphp
                    <a href="{{ route('student.learning-room-with-lesson', [$course, $lesson]) }}"
                       class="flex items-center gap-3 px-4 py-3 mx-2 rounded-lg transition-colors duration-150 {{ $isCurrent ? 'bg-blue-50 ring-1 ring-blue-200' : 'hover:bg-gray-50' }} {{ $isLocked ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                        <!-- Status Dot -->
                        <div class="flex-shrink-0 w-7 h-7 rounded-full flex items-center justify-center text-xs font-medium
                            {{ $isCompleted ? 'bg-green-500 text-white' : ($isCurrent ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-500') }}">
                            @if($isCompleted)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            @else
                            {{ $index + 1 }}
                            @endif
                        </div>
                        <!-- Lesson Info -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate {{ $isCurrent ? 'text-blue-800' : ($isCompleted ? 'text-green-800' : 'text-gray-600') }}">
                                {{ $lesson->title }}
                            </p>
                            <p class="text-xs {{ $isCompleted ? 'text-green-600' : ($isCurrent ? 'text-blue-600' : 'text-gray-400') }}">
                                @if($isCompleted) Completed
                                @elseif($isCurrent) In Progress
                                @elseif($isLocked) Locked
                                @else Not Started
                                @endif
                            </p>
                        </div>
                        @if($isCompleted)
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        @endif
                    </a>
                @endforeach
            </div>
            @endif
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto bg-gray-50">
        @if(isset($noLessons) && $noLessons)
        <div class="p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">No Lessons Yet</h3>
            <p class="text-gray-500">This course doesn't have any lessons yet. Check back later.</p>
        </div>
        @elseif(isset($currentLesson))
        <div class="max-w-4xl mx-auto p-8">
            <!-- Lesson Header -->
            <div class="mb-6">
                <div class="flex items-center gap-2 text-sm text-gray-400 mb-2">
                    <span>Lesson {{ $allLessons->firstWhere('id', $currentLesson->id) ? $allLessons->search(function($l) use ($currentLesson) { return $l->id === $currentLesson->id; }) + 1 : '?' }}</span>
                    <span>of {{ $course->total_lessons }}</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $currentLesson->title }}</h1>
            </div>

            <!-- Video Section -->
            @if($currentLesson->video_url)
            <div class="bg-black rounded-xl overflow-hidden mb-8 aspect-video">
                <iframe
                    src="{{ $currentLesson->video_url }}"
                    class="w-full h-full"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            </div>
            @endif

            <!-- Lesson Content -->
            <div class="bg-white rounded-xl border border-gray-200 p-8 mb-8">
                <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed whitespace-pre-wrap">
                    {{ $currentLesson->content }}
                </div>

                <!-- Attachments -->
                @if($currentLesson->attachments && count($currentLesson->attachments) > 0)
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">📎 Attachments</h3>
                    <div class="space-y-2">
                        @foreach($currentLesson->attachments as $index => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center gap-3 px-4 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-sm">
                            <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="text-blue-600 hover:underline truncate">Attachment {{ $index + 1 }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Navigation & Complete Buttons -->
            <div class="flex items-center justify-between">
                <div>
                    @if($currentLesson->previous())
                    <a href="{{ route('student.learning-room-with-lesson', [$course, $currentLesson->previous()]) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Previous Lesson
                    </a>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    @php
                        $isLessonCompleted = in_array($currentLesson->id, $completedLessonIds ?? []);
                    @endphp

                    @if(!$isLessonCompleted && $enrollment->status === 'active')
                    <form action="{{ route('student.lesson.complete', [$course, $currentLesson]) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Mark as Complete & Continue
                        </button>
                    </form>
                    @elseif($isLessonCompleted)
                    <span class="inline-flex items-center gap-2 px-4 py-2.5 bg-green-50 text-green-700 rounded-lg text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Completed
                    </span>
                    @endif

                    @if($currentLesson->next() && $isLessonCompleted)
                    <a href="{{ route('student.learning-room-with-lesson', [$course, $currentLesson->next()]) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors text-sm">
                        Next Lesson
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Course Completed Banner -->
            @if($enrollment->status === 'completed')
            <div class="mt-8 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-8 border border-green-200 text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">🎉 Congratulations!</h3>
                <p class="text-gray-600 mb-4">You have successfully completed all {{ $course->total_lessons }} lessons in this course.</p>
                <a href="{{ route('student.certificate', $course) }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    View Your Certificate
                </a>
            </div>
            @endif
        </div>
        @endif
    </main>
</div>

@push('scripts')
<script>
    // Auto-scroll lesson sidebar to show current lesson
    document.addEventListener('DOMContentLoaded', function() {
        const currentLessonLink = document.querySelector('.bg-blue-50');
        if (currentLessonLink) {
            currentLessonLink.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>
@endpush
@endsection
