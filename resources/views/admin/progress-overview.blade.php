@extends('layouts.admin')

@section('page-title', 'Student Progress Overview')
@section('title', 'Progress Overview')

@section('content')
<div class="p-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Student Progress Overview</h2>
            <p class="text-gray-500 text-sm mt-1">Monitor student engagement and identify at-risk learners across all courses</p>
        </div>
        <div class="flex items-center gap-2 text-sm text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Updated: {{ now()->format('M d, Y H:i') }}
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Active Enrollments</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalActive }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">On Track</span>
            </div>
            <p class="text-2xl font-bold text-green-600">{{ $totalOnTrack }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Slowing Down</span>
            </div>
            <p class="text-2xl font-bold text-yellow-600">{{ $totalSlowing }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">At Risk ({{ $stuckThresholdDays }}+ days)</span>
            </div>
            <p class="text-2xl font-bold text-red-600">{{ $totalStuck }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Stuck Rate</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $stuckRate }}%</p>
        </div>
    </div>

    <!-- Alert Banner -->
    @if($totalStuck > 0)
    <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-8 flex items-center gap-3">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
        </svg>
        <div>
            <strong>{{ $totalStuck }} {{ Str::plural('student', $totalStuck) }} at risk</strong> — no progress in {{ $stuckThresholdDays }}+ days.
            <a href="#stuck-students" class="underline font-medium">View details below</a>.
        </div>
    </div>
    @endif

    <!-- Course Breakdown -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Course Health Overview</h3>
        @if($courseBreakdown->isEmpty())
            <p class="text-gray-500 text-sm">No active enrollments across any courses.</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-400 border-b border-gray-100">
                        <th class="pb-3 pr-6 font-semibold">Course</th>
                        <th class="pb-3 pr-6 font-semibold text-center">Enrolled</th>
                        <th class="pb-3 pr-6 font-semibold text-center">On Track</th>
                        <th class="pb-3 pr-6 font-semibold text-center">Slowing</th>
                        <th class="pb-3 pr-6 font-semibold text-center">At Risk</th>
                        <th class="pb-3 font-semibold text-center">Health</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($courseBreakdown as $breakdown)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 pr-6 font-medium text-gray-700">{{ $breakdown->course->title }}</td>
                        <td class="py-3 pr-6 text-center text-gray-600">{{ $breakdown->total }}</td>
                        <td class="py-3 pr-6 text-center text-green-600 font-medium">{{ $breakdown->active }}</td>
                        <td class="py-3 pr-6 text-center text-yellow-600 font-medium">{{ $breakdown->slowing }}</td>
                        <td class="py-3 pr-6 text-center">
                            @if($breakdown->stuck > 0)
                            <span class="text-red-600 font-medium">{{ $breakdown->stuck }}</span>
                            @else
                            <span class="text-gray-400">0</span>
                            @endif
                        </td>
                        <td class="py-3 text-center">
                            @php
                                $healthColor = $breakdown->stuck_pct <= 10 ? 'bg-green-500' : ($breakdown->stuck_pct <= 30 ? 'bg-yellow-500' : 'bg-red-500');
                                $healthLabel = $breakdown->stuck_pct <= 10 ? 'Good' : ($breakdown->stuck_pct <= 30 ? 'Fair' : 'Needs Attention');
                            @endphp
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-20 bg-gray-100 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $healthColor }}" style="width: {{ 100 - $breakdown->stuck_pct }}%"></div>
                                </div>
                                <span class="text-xs {{ $breakdown->stuck_pct <= 10 ? 'text-green-600' : ($breakdown->stuck_pct <= 30 ? 'text-yellow-600' : 'text-red-600') }}">
                                    {{ $healthLabel }}
                                </span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <!-- Stuck Lessons Hotspots -->
    @if($stuckLessons->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">🔴 Bottleneck Lessons — Where Students Get Stuck</h3>
            <span class="text-xs text-gray-400">Lessons with most students stalled</span>
        </div>
        <div class="space-y-4">
            @foreach($stuckLessons as $bottleneck)
            <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg border border-red-100">
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-gray-800">{{ $bottleneck->lesson->title }}</span>
                        <span class="text-xs text-gray-400">— {{ $bottleneck->course->title }}</span>
                    </div>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-sm text-red-600 font-medium">{{ $bottleneck->stuck_count }} {{ Str::plural('student', $bottleneck->stuck_count) }} stuck here</span>
                        @if(count($bottleneck->students) > 0)
                        <span class="text-xs text-gray-400">· {{ implode(', ', $bottleneck->students) }}@if(count($bottleneck->students) >= 5){{ ', ...' }}@endif</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('admin.courses.lessons.show', [$bottleneck->course, $bottleneck->lesson]) }}"
                   class="px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-100 rounded-lg transition-colors flex-shrink-0">
                    Review Lesson
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- All Active Students Detailed Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden" id="stuck-students">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">All Active Students — Detailed Progress</h3>
            <div class="flex items-center gap-2">
                <!-- Filter chips -->
                <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full cursor-pointer hover:bg-gray-200 transition-colors"
                      onclick="filterTable('all')">All</span>
                <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-600 rounded-full cursor-pointer hover:bg-red-200 transition-colors"
                      onclick="filterTable('stuck')">At Risk</span>
                <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-600 rounded-full cursor-pointer hover:bg-yellow-200 transition-colors"
                      onclick="filterTable('slowing')">Slowing</span>
                <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-600 rounded-full cursor-pointer hover:bg-green-200 transition-colors"
                      onclick="filterTable('active')">On Track</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="progress-table">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-6 py-4 font-semibold text-gray-600">Student</th>
                        <th class="text-left px-6 py-4 font-semibold text-gray-600">Course</th>
                        <th class="text-left px-6 py-4 font-semibold text-gray-600">Current Lesson</th>
                        <th class="text-center px-6 py-4 font-semibold text-gray-600">Progress</th>
                        <th class="text-center px-6 py-4 font-semibold text-gray-600">Last Activity</th>
                        <th class="text-center px-6 py-4 font-semibold text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sorted as $entry)
                    <tr class="hover:bg-gray-50 transition-colors"
                        data-status="{{ $entry->status }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium
                                    {{ $entry->status === 'stuck' ? 'bg-red-100 text-red-700' : ($entry->status === 'slowing' ? 'bg-yellow-100 text-yellow-700' : ($entry->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600')) }}">
                                    {{ substr($entry->student->name, 0, 1) }}
                                </div>
                                <div>
                                    <a href="{{ route('admin.students.show', $entry->student) }}"
                                       class="font-medium text-gray-700 hover:text-blue-600 transition-colors">
                                        {{ $entry->student->name }}
                                    </a>
                                    <p class="text-xs text-gray-400">{{ $entry->student->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.courses.show', $entry->course) }}"
                               class="text-blue-600 hover:underline">
                                {{ $entry->course->title }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-gray-600 max-w-[200px] truncate">
                            @if($entry->current_lesson)
                            <span title="{{ $entry->current_lesson->title }}">{{ $entry->current_lesson->title }}</span>
                            @else
                            <span class="text-gray-400 italic">Not started</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-16 bg-gray-100 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $entry->progress_pct >= 75 ? 'bg-green-500' : ($entry->progress_pct >= 50 ? 'bg-blue-500' : ($entry->progress_pct >= 25 ? 'bg-yellow-500' : 'bg-red-500')) }}"
                                         style="width: {{ $entry->progress_pct }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500">{{ $entry->progress_pct }}%</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $entry->lessons_completed }}/{{ $entry->total_lessons }} lessons</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($entry->days_since_activity === 0)
                            <span class="text-green-600 text-sm font-medium">Today</span>
                            @elseif($entry->days_since_activity === 1)
                            <span class="text-gray-600 text-sm">Yesterday</span>
                            @else
                            <span class="text-gray-500 text-sm">{{ $entry->days_since_activity }} days ago</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($entry->total_lessons === 0)
                                <span class="px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-500 rounded-full">No Content</span>
                            @elseif($entry->status === 'stuck')
                                <span class="px-2.5 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">At Risk</span>
                            @elseif($entry->status === 'slowing')
                                <span class="px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">Slowing</span>
                            @elseif($entry->status === 'active')
                                <span class="px-2.5 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">On Track</span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-500 rounded-full">Unknown</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            No active enrollments found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function filterTable(status) {
        const rows = document.querySelectorAll('#progress-table tbody tr[data-status]');
        rows.forEach(row => {
            if (status === 'all' || row.dataset.status === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endpush
@endsection
