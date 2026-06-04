@extends('layouts.student')

@section('page-title', 'My History')
@section('title', 'Enrollment History')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Enrollment History</h2>
            <p class="text-gray-500 text-sm mt-1">Track your learning journey</p>
        </div>
    </div>

    @if($enrollments->isEmpty())
    <div class="text-center py-16">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No History Yet</h3>
        <p class="text-gray-500 mb-6">Enroll in a course to start tracking your progress.</p>
        <a href="{{ route('student.courses') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">Browse Courses</a>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="divide-y divide-gray-100">
            @foreach($enrollments as $enrollment)
            <div class="p-6 hover:bg-gray-50 transition-colors duration-150">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-1">
                            <h4 class="font-semibold text-gray-800">{{ $enrollment->course->title }}</h4>
                            <span class="px-2.5 py-0.5 text-xs font-medium rounded-full
                                {{ $enrollment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <span>Enrolled: {{ $enrollment->created_at->format('M d, Y') }}</span>
                            <span>Progress: {{ $enrollment->lessons_completed }}/{{ $enrollment->course->total_lessons }}</span>
                        </div>
                        @if($enrollment->status === 'active')
                        <div class="mt-3 w-full bg-gray-100 rounded-full h-2 max-w-md">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $enrollment->progressPercentage() }}%"></div>
                        </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 ml-4">
                        @if($enrollment->status === 'active')
                        <a href="{{ route('student.learning-room', $enrollment->course) }}"
                           class="px-4 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                            Continue
                        </a>
                        <form action="{{ route('student.unenroll', $enrollment->course) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to unenroll from \"{{ $enrollment->course->title }}\"? Your progress will be lost.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3 py-2 text-sm font-medium text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                title="Unenroll">
                                Unenroll
                            </button>
                        </form>
                        @else
                        <a href="{{ route('student.certificate', $enrollment->course) }}"
                           class="px-4 py-2 text-sm font-medium text-green-600 hover:bg-green-50 rounded-lg transition-colors">
                            Certificate
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
