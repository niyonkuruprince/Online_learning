@extends('layouts.admin')

@section('page-title', $user->name)
@section('title', 'Student Details')

@section('content')
<div class="p-8">
    <div class="flex items-start justify-between mb-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                <span class="text-2xl font-bold text-blue-700">{{ substr($user->name, 0, 1) }}</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500">{{ $user->email }}</p>
                @if($user->phone)
                    <p class="text-gray-400 text-sm">{{ $user->phone }}</p>
                @endif
            </div>
        </div>
        <a href="{{ route('admin.students') }}" class="px-4 py-2 text-gray-600 text-sm font-medium hover:text-gray-800">
            Back to Students
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-400">Total Enrollments</p>
            <p class="text-2xl font-bold text-gray-800">{{ $user->enrollments->count() }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-400">Active Courses</p>
            <p class="text-2xl font-bold text-gray-800">{{ $user->enrollments->where('status', 'active')->count() }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-400">Completed</p>
            <p class="text-2xl font-bold text-green-600">{{ $user->enrollments->where('status', 'completed')->count() }}</p>
        </div>
    </div>

    <!-- Enrollments -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Course Enrollments</h3>
        </div>
        @if($user->enrollments->isEmpty())
        <div class="p-6 text-center text-gray-500 text-sm">No enrollments yet.</div>
        @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Course</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Progress</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-600">Enrolled</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($user->enrollments as $enrollment)
                <tr>
                    <td class="px-6 py-3 font-medium text-gray-700">{{ $enrollment->course->title }}</td>
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-24 bg-gray-100 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $enrollment->progressPercentage() }}%"></div>
                            </div>
                            <span class="text-gray-500">{{ $enrollment->lessons_completed }}/{{ $enrollment->course->total_lessons }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-0.5 text-xs font-medium rounded-full
                            {{ $enrollment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-gray-500">{{ $enrollment->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
