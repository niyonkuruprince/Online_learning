<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    /**
     * Display the HR Leave Management Dashboard with stats and data table.
     */

    /**
     * Export leave requests as CSV.
     */
    public function export(Request $request)
    {
        try {
            $query = LeaveRequest::with(['user', 'approver']);

            // Apply same filters as index
            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })->orWhere('reason', 'like', "%{$search}%");
                });
            }

            if ($month = $request->input('month')) {
                $query->whereYear('created_at', substr($month, 0, 4))
                    ->whereMonth('created_at', substr($month, 5, 2));
            }

            if ($status = $request->input('status')) {
                $query->where('status', $status);
            }

            $leaveRequests = $query->latest()->get();

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="leave-requests-' . now()->format('Y-m-d') . '.csv"',
            ];

            $callback = function () use ($leaveRequests) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['Employee', 'Email', 'Leave Type', 'Start Date', 'End Date', 'Days', 'Reason', 'Status']);

                foreach ($leaveRequests as $lr) {
                    fputcsv($handle, [
                        $lr->user?->name ?? 'Unknown',
                        $lr->user?->email ?? '',
                        $lr->leaveTypeLabel(),
                        $lr->start_date->format('Y-m-d'),
                        $lr->end_date->format('Y-m-d'),
                        $lr->daysCount(),
                        $lr->reason ?? '',
                        ucfirst($lr->status),
                    ]);
                }

                fclose($handle);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            logger()->error('Failed to export leave requests', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('student.leave-requests')
                ->with('error', 'An error occurred while exporting leave requests.');
        }
    }
    public function index(Request $request): View
    {
        try {
            $user = auth()->user();

            // ── Statistics Cards ──
            $totalRequested = LeaveRequest::count();
            $totalApproved = LeaveRequest::approved()->count();
            $totalRejected = LeaveRequest::rejected()->count();
            $totalPending = LeaveRequest::pending()->count();

            // ── Leave Type Analytics ──
            $leaveTypeData = LeaveRequest::select('leave_type', DB::raw('COUNT(*) as count'))
                ->groupBy('leave_type')
                ->orderBy('count', 'desc')
                ->get();

            // ── Query Builder with Filters ──
            $query = LeaveRequest::with(['user', 'approver']);

            // Search filter (properly grouped to avoid leaking across users)
            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })->orWhere('reason', 'like', "%{$search}%");
                });
            }

            // Month filter (YYYY-MM format)
            if ($month = $request->input('month')) {
                $query->whereYear('created_at', substr($month, 0, 4))
                    ->whereMonth('created_at', substr($month, 5, 2));
            }

            // Status filter
            if ($status = $request->input('status')) {
                $query->where('status', $status);
            }

            $leaveRequests = $query->latest()->paginate(10)->withQueryString();

            return view('student.leave-requests', compact(
                'totalRequested',
                'totalApproved',
                'totalRejected',
                'totalPending',
                'leaveTypeData',
                'leaveRequests',
            ));
        } catch (\Exception $e) {
            logger()->error('Failed to load leave requests dashboard', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return view('student.leave-requests', [
                'totalRequested' => 0,
                'totalApproved' => 0,
                'totalRejected' => 0,
                'totalPending' => 0,
                'leaveTypeData' => collect(),
                'leaveRequests' => collect(),
            ]);
        }
    }

    /**
     * Store a new leave request.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'leave_type' => ['required', 'string', 'in:annual,sick,maternity,public_holiday,personal,other'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'attachment' => ['nullable', 'string', 'max:2048'],
        ]);

        try {
            LeaveRequest::create([
                'user_id' => auth()->id(),
                'leave_type' => $validated['leave_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'reason' => $validated['reason'] ?? null,
                'attachment' => $validated['attachment'] ?? null,
                'status' => 'pending',
            ]);

            return redirect()->route('student.leave-requests')
                ->with('success', 'Leave request submitted successfully. It is now pending approval.');
        } catch (\Exception $e) {
            logger()->error('Failed to create leave request', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while submitting your leave request. Please try again.')
                ->withInput();
        }
    }

    /**
     * Cancel a pending leave request.
     */
    public function destroy(LeaveRequest $leaveRequest): RedirectResponse
    {
        try {
            // Only the owner can cancel their own pending request
            if ($leaveRequest->user_id !== auth()->id()) {
                return back()->with('error', 'You can only cancel your own leave requests.');
            }

            if ($leaveRequest->status !== 'pending') {
                return back()->with('error', 'Only pending leave requests can be cancelled.');
            }

            $leaveRequest->delete();

            return redirect()->route('student.leave-requests')
                ->with('success', 'Leave request cancelled successfully.');
        } catch (\Exception $e) {
            logger()->error('Failed to cancel leave request', [
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while cancelling the leave request. Please try again.');
        }
    }
}
