@extends('layouts.student')

@section('page-title', 'Leave Management')
@section('title', 'Time Off Requests')

@section('content')
<div class="p-6 space-y-6">

    {{-- ═══════════════════════════════════════════════════════════════
         HEADER
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Time Off Requests</h2>
            <p class="text-sm text-gray-500 mt-1">Manage and track all employee leave requests in one place</p>
        </div>
        <button onclick="document.getElementById('newLeaveModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl font-medium text-sm hover:from-blue-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all duration-150 shadow-lg shadow-blue-200/40 hover:shadow-xl active:scale-[0.97]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Leave Request
        </button>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         STATISTICS CARDS
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Requested --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-blue-200 transition-all duration-200 group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 rounded-full">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    +12%
                </span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $totalRequested }}</p>
            <p class="text-sm text-gray-500 mt-1">Requested Leaves</p>
        </div>

        {{-- Approved --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-green-200 transition-all duration-200 group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center group-hover:bg-green-100 transition-colors">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-green-50 text-green-700 rounded-full">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    +8%
                </span>
            </div>
            <p class="text-3xl font-bold text-green-600">{{ $totalApproved }}</p>
            <p class="text-sm text-gray-500 mt-1">Approved Leaves</p>
        </div>

        {{-- Rejected --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-red-200 transition-all duration-200 group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center group-hover:bg-red-100 transition-colors">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-red-50 text-red-700 rounded-full">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    -3%
                </span>
            </div>
            <p class="text-3xl font-bold text-red-600">{{ $totalRejected }}</p>
            <p class="text-sm text-gray-500 mt-1">Rejected Leaves</p>
        </div>

        {{-- Pending --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-yellow-200 transition-all duration-200 group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-yellow-50 flex items-center justify-center group-hover:bg-yellow-100 transition-colors">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-yellow-50 text-yellow-700 rounded-full">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/></svg>
                    Pending
                </span>
            </div>
            <p class="text-3xl font-bold text-yellow-600">{{ $totalPending }}</p>
            <p class="text-sm text-gray-500 mt-1">Pending Leaves</p>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         LEAVE TYPE ANALYTICS + MAIN TABLE
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Leave Type Analytics (Sidebar) --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 p-5 h-full">
                <h3 class="text-sm font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Leave Type Analytics
                </h3>
                <div class="space-y-4">
                    @php
                        $typeColors = [
                            'public_holiday' => ['bar' => 'bg-blue-500', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            'sick' => ['bar' => 'bg-red-500', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'icon' => 'M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4'],
                            'maternity' => ['bar' => 'bg-purple-500', 'bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                            'annual' => ['bar' => 'bg-green-500', 'bg' => 'bg-green-50', 'text' => 'text-green-700', 'icon' => 'M12 6v6l4 2'],
                            'personal' => ['bar' => 'bg-orange-500', 'bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                            'other' => ['bar' => 'bg-gray-500', 'bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ];
                        $maxCount = $leaveTypeData->max('count') ?: 1;
                        $typeLabels = [
                            'public_holiday' => 'Public Holiday',
                            'sick' => 'Sick Leave',
                            'maternity' => 'Maternity Leave',
                            'annual' => 'Annual Leave',
                            'personal' => 'Personal Leave',
                            'other' => 'Other',
                        ];
                    @endphp

                    @forelse($leaveTypeData as $type)
                        @php $colors = $typeColors[$type->leave_type] ?? $typeColors['other']; @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-md {{ $colors['bg'] }} flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5 {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $colors['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-700">{{ $typeLabels[$type->leave_type] ?? ucfirst($type->leave_type) }}</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-800">{{ $type->count }}</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="{{ $colors['bar'] }} h-2.5 rounded-full transition-all duration-700 ease-out" style="width: {{ ($type->count / $maxCount) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-400">No data yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Main Data Section --}}
        <div class="lg:col-span-3 space-y-5">
            {{-- Search & Filter Section --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <form method="GET" action="{{ route('student.leave-requests') }}" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search leave request..."
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm bg-gray-50/50">
                    </div>
                    <input type="month" name="month" value="{{ request('month') }}"
                        class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm bg-gray-50/50 w-full sm:w-40">
                    <select name="status"
                        class="px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm bg-gray-50/50 w-full sm:w-40">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium text-sm hover:bg-blue-700 transition-colors duration-150">
                        Filter
                    </button>
                    <a href="{{ route('student.leave-requests.export', request()->query()) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-lg font-medium text-sm hover:bg-gray-50 hover:border-gray-300 transition-colors duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export
                    </a>
                    @if(request('search') || request('month') || request('status'))
                    <a href="{{ route('student.leave-requests') }}"
                       class="px-4 py-2.5 border border-gray-200 text-gray-600 rounded-lg font-medium text-sm hover:bg-gray-50 transition-colors duration-150 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Clear
                    </a>
                    @endif
                </form>
            </div>

            {{-- Data Table --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                @if($leaveRequests->isEmpty())
                <div class="text-center py-16">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">No Leave Requests Yet</h3>
                    <p class="text-gray-500 mb-6">Submit your first leave request using the button above.</p>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="text-left px-5 py-3.5 font-semibold text-gray-600 text-xs uppercase tracking-wider">Employee</th>
                                <th class="text-left px-5 py-3.5 font-semibold text-gray-600 text-xs uppercase tracking-wider">Leave Type</th>
                                <th class="text-left px-5 py-3.5 font-semibold text-gray-600 text-xs uppercase tracking-wider">Start & End Date</th>
                                <th class="text-left px-5 py-3.5 font-semibold text-gray-600 text-xs uppercase tracking-wider">Reason</th>
                                <th class="text-center px-5 py-3.5 font-semibold text-gray-600 text-xs uppercase tracking-wider">Attachment</th>
                                <th class="text-center px-5 py-3.5 font-semibold text-gray-600 text-xs uppercase tracking-wider">Status</th>
                                <th class="text-right px-5 py-3.5 font-semibold text-gray-600 text-xs uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($leaveRequests as $lr)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-sm font-medium shadow-sm">
                                            {{ substr($lr->user?->name ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800 text-sm">{{ $lr->user?->name ?? 'Unknown' }}</p>
                                            <p class="text-xs text-gray-400">{{ $lr->user?->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-lg
                                        {{ $lr->leave_type === 'sick' ? 'bg-red-50 text-red-700' : '' }}
                                        {{ $lr->leave_type === 'annual' ? 'bg-green-50 text-green-700' : '' }}
                                        {{ $lr->leave_type === 'maternity' ? 'bg-purple-50 text-purple-700' : '' }}
                                        {{ $lr->leave_type === 'public_holiday' ? 'bg-blue-50 text-blue-700' : '' }}
                                        {{ $lr->leave_type === 'personal' ? 'bg-orange-50 text-orange-700' : '' }}
                                        {{ !in_array($lr->leave_type, ['sick','annual','maternity','public_holiday','personal']) ? 'bg-gray-50 text-gray-700' : '' }}">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $lr->leaveTypeLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-sm text-gray-700">
                                        <span class="font-medium">{{ $lr->start_date->format('M d, Y') }}</span>
                                        <span class="text-gray-400 mx-1">→</span>
                                        <span class="font-medium">{{ $lr->end_date->format('M d, Y') }}</span>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $lr->daysCount() }} day{{ $lr->daysCount() !== 1 ? 's' : '' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-sm text-gray-600 max-w-[200px] truncate" title="{{ $lr->reason ?? 'No reason provided' }}">
                                        {{ $lr->reason ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($lr->attachment)
                                    <a href="{{ $lr->attachment }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors"
                                       title="View attachment">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        View
                                    </a>
                                    @else
                                    <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @php
                                        $statusConfig = [
                                            'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'dot' => 'bg-green-500', 'label' => 'Approved'],
                                            'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'dot' => 'bg-red-500', 'label' => 'Rejected'],
                                            'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'dot' => 'bg-yellow-500', 'label' => 'Pending'],
                                        ];
                                        $cfg = $statusConfig[$lr->status] ?? $statusConfig['pending'];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full {{ $cfg['bg'] }} {{ $cfg['text'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}"></span>
                                        {{ $cfg['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($lr->status === 'pending' && $lr->user_id === auth()->id())
                                        <form action="{{ route('student.leave-requests.destroy', $lr) }}" method="POST"
                                              onsubmit="return confirm('Cancel this leave request?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="Cancel Request"
                                                class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                        @else
                                        <button type="button"
                                            onclick="document.getElementById('detailModal-{{ $lr->id }}').classList.remove('hidden')"
                                            class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="View Details">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50">
                    {{ $leaveRequests->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     NEW LEAVE REQUEST MODAL
═══════════════════════════════════════════════════════════════ --}}
<div id="newLeaveModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">New Leave Request</h3>
            <button onclick="document.getElementById('newLeaveModal').classList.add('hidden')"
                class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('student.leave-requests.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="leave_type" class="block text-sm font-medium text-gray-700 mb-1.5">Leave Type</label>
                <select name="leave_type" id="leave_type" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm bg-white">
                    <option value="annual">Annual Leave</option>
                    <option value="sick">Sick Leave</option>
                    <option value="maternity">Maternity Leave</option>
                    <option value="public_holiday">Public Holiday</option>
                    <option value="personal">Personal Leave</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1.5">Start Date</label>
                    <input type="date" name="start_date" id="start_date" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1.5">End Date</label>
                    <input type="date" name="end_date" id="end_date" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm">
                </div>
            </div>

            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700 mb-1.5">Reason</label>
                <textarea name="reason" id="reason" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm"
                    placeholder="Brief explanation for your leave request...">{{ old('reason') }}</textarea>
            </div>

            <div>
                <label for="attachment" class="block text-sm font-medium text-gray-700 mb-1.5">Attachment URL (optional)</label>
                <input type="url" name="attachment" id="attachment" value="{{ old('attachment') }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 text-sm"
                    placeholder="https://...">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="flex-1 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl font-medium text-sm hover:from-blue-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-500/30 transition-all duration-150 shadow-lg shadow-blue-200/40 active:scale-[0.97]">
                    Submit Request
                </button>
                <button type="button" onclick="document.getElementById('newLeaveModal').classList.add('hidden')"
                    class="px-5 py-2.5 text-gray-600 font-medium text-sm hover:bg-gray-50 rounded-xl transition-colors">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     VIEW DETAILS MODALS
═══════════════════════════════════════════════════════════════ --}}
@foreach($leaveRequests as $lr)
<div id="detailModal-{{ $lr->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">Leave Request Details</h3>
            <button onclick="document.getElementById('detailModal-{{ $lr->id }}').classList.add('hidden')"
                class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="space-y-4">
            {{-- Employee --}}
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-lg font-medium shadow-sm">
                    {{ substr($lr->user?->name ?? 'U', 0, 1) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $lr->user?->name ?? 'Unknown' }}</p>
                    <p class="text-sm text-gray-500">{{ $lr->user?->email ?? '' }}</p>
                </div>
            </div>

            {{-- Details Grid --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="p-3.5 bg-gray-50 rounded-xl">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Leave Type</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $lr->leaveTypeLabel() }}</p>
                </div>
                <div class="p-3.5 bg-gray-50 rounded-xl">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Duration</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $lr->daysCount() }} day{{ $lr->daysCount() !== 1 ? 's' : '' }}</p>
                </div>
                <div class="p-3.5 bg-gray-50 rounded-xl">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Start Date</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $lr->start_date->format('F d, Y') }}</p>
                </div>
                <div class="p-3.5 bg-gray-50 rounded-xl">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">End Date</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $lr->end_date->format('F d, Y') }}</p>
                </div>
            </div>

            {{-- Status --}}
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Status</p>
                @php
                    $detailStatusConfig = [
                        'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'dot' => 'bg-green-500', 'label' => 'Approved'],
                        'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'dot' => 'bg-red-500', 'label' => 'Rejected'],
                        'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'dot' => 'bg-yellow-500', 'label' => 'Pending'],
                    ];
                    $dcfg = $detailStatusConfig[$lr->status] ?? $detailStatusConfig['pending'];
                @endphp
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-full {{ $dcfg['bg'] }} {{ $dcfg['text'] }}">
                    <span class="w-2 h-2 rounded-full {{ $dcfg['dot'] }}"></span>
                    {{ $dcfg['label'] }}
                </span>
            </div>

            {{-- Reason --}}
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Reason</p>
                <p class="text-sm text-gray-800 leading-relaxed">{{ $lr->reason ?? 'No reason provided.' }}</p>
            </div>

            {{-- Attachment --}}
            @if($lr->attachment)
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Attachment</p>
                <a href="{{ $lr->attachment }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700 underline underline-offset-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                    </svg>
                    {{ pathinfo(parse_url($lr->attachment, PHP_URL_PATH), PATHINFO_BASENAME) ?: 'View Attachment' }}
                </a>
            </div>
            @endif

            {{-- Admin Notes (if any) --}}
            @if($lr->admin_notes)
            <div class="p-4 bg-gray-50 rounded-xl border-l-4 border-blue-400">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">Admin Notes</p>
                <p class="text-sm text-gray-800 leading-relaxed">{{ $lr->admin_notes }}</p>
                @if($lr->approvedBy)
                <p class="text-xs text-gray-400 mt-2">— {{ $lr->approvedBy->name }}
                   @if($lr->approved_at) · {{ $lr->approved_at->format('M d, Y \a\t g:i A') }}@endif
                </p>
                @endif
            </div>
            @endif

            {{-- Timestamps --}}
            <div class="flex justify-between text-xs text-gray-400 pt-2 border-t border-gray-100">
                <span>Submitted {{ $lr->created_at->diffForHumans() }}</span>
                @if($lr->created_at != $lr->updated_at)
                <span>Updated {{ $lr->updated_at->diffForHumans() }}</span>
                @endif
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button onclick="document.getElementById('detailModal-{{ $lr->id }}').classList.add('hidden')"
                class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-medium text-sm hover:bg-gray-200 transition-colors">
                Close
            </button>
        </div>
    </div>
</div>
@endforeach

@push('scripts')
<script>
    // Auto-set end_date min to start_date value
    document.getElementById('start_date')?.addEventListener('change', function() {
        document.getElementById('end_date').min = this.value;
        if (document.getElementById('end_date').value && document.getElementById('end_date').value < this.value) {
            document.getElementById('end_date').value = this.value;
        }
    });
</script>
@endpush
@endsection
