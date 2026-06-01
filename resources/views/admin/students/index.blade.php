@extends('layouts.admin')

@section('page-title', 'Manage Students')
@section('title', 'Students')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">All Students</h2>
            <p class="text-gray-500 text-sm mt-1">View and manage student accounts</p>
        </div>
        <span class="text-sm text-gray-500">{{ $students->total() }} total students</span>
    </div>

    @if($students->isEmpty())
    <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
        <p class="text-gray-500">No students registered yet.</p>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Name</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Email</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Phone</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Enrollments</th>
                    <th class="text-left px-6 py-4 font-semibold text-gray-600">Joined</th>
                    <th class="text-right px-6 py-4 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $student)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-blue-700">{{ substr($student->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-gray-700">{{ $student->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $student->email }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $student->phone ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">
                            {{ $student->enrollments_count }} enrolled
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $student->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.students.show', $student) }}"
                           class="px-3 py-1.5 text-sm font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                            View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $students->links() }}
    </div>
    @endif
</div>
@endsection
