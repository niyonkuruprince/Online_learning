<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the student dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();

        $enrollments = $user->enrollments()
            ->with('course')
            ->latest()
            ->get();

        $activeCourses = $enrollments->where('status', 'active');
        $completedCourses = $enrollments->where('status', 'completed');

        $availableCourses = Course::whereNotIn('id', $enrollments->pluck('course_id'))
            ->latest()
            ->get();

        return view('student.dashboard', compact(
            'enrollments',
            'activeCourses',
            'completedCourses',
            'availableCourses'
        ));
    }
}
