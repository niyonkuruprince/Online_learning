@extends('layouts.admin')

@section('page-title', 'Admin Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="p-8">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Total Students</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalStudents }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Total Courses</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalCourses }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Completed</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $completedEnrollments }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Active</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $activeEnrollments }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-400">Total Enrollments</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalEnrollments }}</p>
        </div>
    </div>

    <!-- Quick Link to Progress Overview -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl p-6 mb-8 text-white flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-lg">Student Progress Overview</h3>
                <p class="text-blue-200 text-sm">Identify at-risk students, bottleneck lessons, and course health at a glance.</p>
            </div>
        </div>
        <a href="{{ route('admin.progress.overview') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-blue-700 rounded-lg font-semibold text-sm hover:bg-blue-50 transition-colors duration-150 flex-shrink-0">
            View Details
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Course Distribution -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Course Distribution</h3>
            @if($courseDistribution->isEmpty())
                <p class="text-gray-500 text-sm">No courses created yet.</p>
            @else
            <div class="space-y-4">
                @foreach($courseDistribution as $course)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700 truncate">{{ $course['title'] }}</span>
                        <span class="text-gray-500">{{ $course['enrollments_count'] }} enrolled</span>
                    </div>
                    @php
                        $maxEnrollments = $courseDistribution->max('enrollments_count') ?: 1;
                        $width = ($course['enrollments_count'] / $maxEnrollments) * 100;
                    @endphp
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $width }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Average Progress -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Average Progress per Course</h3>
            @if($averageProgress->isEmpty())
                <p class="text-gray-500 text-sm">No enrollment data yet.</p>
            @else
            <div class="space-y-4">
                @foreach($averageProgress as $progress)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700 truncate">{{ $progress->title }}</span>
                        <span class="text-gray-500">{{ round($progress->avg_progress, 1) }}%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="h-2 rounded-full {{ $progress->avg_progress >= 75 ? 'bg-green-500' : ($progress->avg_progress >= 50 ? 'bg-yellow-500' : 'bg-red-500') }}"
                             style="width: {{ $progress->avg_progress }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Enrollments -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Enrollments</h3>
            @if($recentEnrollments->isEmpty())
                <p class="text-gray-500 text-sm">No recent enrollments.</p>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-400">
                            <th class="pb-3 pr-4">Student</th>
                            <th class="pb-3 pr-4">Course</th>
                            <th class="pb-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentEnrollments as $enrollment)
                        <tr>
                            <td class="py-3 pr-4 font-medium text-gray-700">{{ $enrollment->user_name }}</td>
                            <td class="py-3 pr-4 text-gray-500">{{ $enrollment->course_title }}</td>
                            <td class="py-3">
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full
                                    {{ $enrollment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <!-- Enrollment Trends -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Enrollment Trends (Last 7 Days)</h3>
            @if($trends->isEmpty())
                <p class="text-gray-500 text-sm">No enrollment data in the last 7 days.</p>
            @else
            <div class="space-y-3">
                @foreach($trends as $trend)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="text-gray-600">{{ \Carbon\Carbon::parse($trend->date)->format('D, M d') }}</span>
                        <span class="font-medium text-gray-700">{{ $trend->count }} enrollments</span>
                    </div>
                    @php
                        $maxTrend = $trends->max('count') ?: 1;
                        $trendWidth = ($trend->count / $maxTrend) * 100;
                    @endphp
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $trendWidth }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
