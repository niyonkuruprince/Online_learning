@extends('layouts.admin')

@section('page-title', 'Manage Enrollments')
@section('title', 'Enrollments')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">All Enrollments</h2>
            <p class="text-gray-500 text-sm mt-1">Track all student enrollments across courses</p>
        </div>
        <a href="{{ route('admin.enrollments.create') }}"
           class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-150 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Enrollment
        </a>
    </div>

    @if($enrollments->isEmpty())
    <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
        <p class="text-gray-500">No enrollments yet.</p>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Student</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Course</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Progress</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Enrolled</th>
                    <th class="text-right px-6 py-4 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($enrollments as $enrollment)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">{{ substr($enrollment->user->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-gray-700">{{ $enrollment->user->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $enrollment->course->title }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-20 bg-gray-100 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $enrollment->progressPercentage() }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500">{{ $enrollment->lessons_completed }}/{{ $enrollment->course->total_lessons }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full
                            {{ $enrollment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $enrollment->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        @if($enrollment->status === 'active')
                        <form action="{{ route('admin.enrollments.force-complete', $enrollment) }}" method="POST"
                              onsubmit="return confirm('Mark {{ $enrollment->user->name }} as completed for \"{{ $enrollment->course->title }}\"? A certificate will be generated and a notification sent.');">
                            @csrf
                            <button type="submit"
                                class="px-3 py-1.5 text-xs font-medium text-green-600 hover:bg-green-50 rounded-lg transition-colors">
                                Force Complete
                            </button>
                        </form>
                        @else
                        <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $enrollments->links() }}
    </div>
    @endif
</div>
@endsection
