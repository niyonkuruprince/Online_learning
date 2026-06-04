<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with analytics.
     */
    public function dashboard(): View
    {
        try {
            // Key Performance Indicators
            $totalStudents = User::where('role', 'student')->count();
            $totalCourses = Course::count();
            $totalEnrollments = DB::table('enrollments')->count();
            $completedEnrollments = DB::table('enrollments')->where('status', 'completed')->count();
            $activeEnrollments = $totalEnrollments - $completedEnrollments;

            // Course distribution data
            $courseDistribution = Course::withCount('enrollments')
                ->get()
                ->map(fn ($course) => [
                    'title' => $course->title,
                    'enrollments_count' => $course->enrollments_count,
                ]);

            // Average progress per course
            $averageProgress = DB::table('enrollments')
                ->join('courses', 'enrollments.course_id', '=', 'courses.id')
                ->select('courses.title', DB::raw('AVG(enrollments.lessons_completed * 100.0 / NULLIF(courses.total_lessons, 0)) as avg_progress'))
                ->groupBy('courses.id', 'courses.title')
                ->get();

            // Recent enrollments
            $recentEnrollments = DB::table('enrollments')
                ->join('users', 'enrollments.user_id', '=', 'users.id')
                ->join('courses', 'enrollments.course_id', '=', 'courses.id')
                ->select('enrollments.*', 'users.name as user_name', 'courses.title as course_title')
                ->latest('enrollments.created_at')
                ->take(10)
                ->get();

            // Enrollment trends (last 7 days)
            $trends = DB::table('enrollments')
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            return view('admin.dashboard', compact(
                'totalStudents',
                'totalCourses',
                'totalEnrollments',
                'completedEnrollments',
                'activeEnrollments',
                'courseDistribution',
                'averageProgress',
                'recentEnrollments',
                'trends'
            ));
        } catch (\Exception $e) {
            logger()->error('Failed to load admin dashboard', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Return view with empty data so the page still renders
            return view('admin.dashboard', [
                'totalStudents' => 0,
                'totalCourses' => 0,
                'totalEnrollments' => 0,
                'completedEnrollments' => 0,
                'activeEnrollments' => 0,
                'courseDistribution' => collect(),
                'averageProgress' => collect(),
                'recentEnrollments' => collect(),
                'trends' => collect(),
            ]);
        }
    }

    /**
     * Display progress overview showing which students are stuck on which lessons.
     */
    public function progressOverview(): View
    {
        try {
            $stuckThresholdDays = 7;

            // All active enrollments with student, course, and current lesson info
            $activeEnrollments = Enrollment::with([
                'user',
                'course',
                'currentLesson',
            ])
            ->where('status', 'active')
            ->latest('updated_at')
            ->get();

            // Enrich each enrollment with days since last activity and progress
            $enriched = $activeEnrollments->map(function ($enrollment) use ($stuckThresholdDays) {
                $daysSinceActivity = $enrollment->updated_at->diffInDays(now());
                $completedLessonIds = DB::table('lesson_user')
                    ->where('user_id', $enrollment->user_id)
                    ->whereIn('lesson_id', $enrollment->course->lessons()->pluck('id'))
                    ->pluck('lesson_id');

                $allLessons = $enrollment->course->lessons()->orderBy('order')->get();
                $totalLessons = $allLessons->count();

                // Find the first uncompleted lesson (where the student is actually stuck)
                $firstUncompleted = $allLessons->first(fn ($l) => !$completedLessonIds->contains($l->id));

                // Determine status
                if ($totalLessons === 0) {
                    $status = 'no_content';
                } elseif ($daysSinceActivity >= $stuckThresholdDays) {
                    $status = 'stuck';
                } elseif ($daysSinceActivity >= 3) {
                    $status = 'slowing';
                } else {
                    $status = 'active';
                }

                return (object) [
                    'enrollment' => $enrollment,
                    'student' => $enrollment->user,
                    'course' => $enrollment->course,
                    'current_lesson' => $firstUncompleted ?? $enrollment->currentLesson,
                    'lessons_completed' => $completedLessonIds->count(),
                    'total_lessons' => $totalLessons,
                    'progress_pct' => $totalLessons > 0 ? round(($completedLessonIds->count() / $totalLessons) * 100) : 0,
                    'days_since_activity' => $daysSinceActivity,
                    'status' => $status,
                ];
            });

            // Per-course aggregation
            $courseBreakdown = $enriched->groupBy(fn ($e) => $e->course->id)->map(function ($entries) {
                $course = $entries->first()->course;
                $stuckCount = $entries->where('status', 'stuck')->count();
                $activeCount = $entries->where('status', 'active')->count();
                $slowingCount = $entries->where('status', 'slowing')->count();

                return (object) [
                    'course' => $course,
                    'total' => $entries->count(),
                    'stuck' => $stuckCount,
                    'active' => $activeCount,
                    'slowing' => $slowingCount,
                    'stuck_pct' => $entries->count() > 0 ? round(($stuckCount / $entries->count()) * 100) : 0,
                ];
            })->sortByDesc('stuck');

            // Lessons with the most students stuck on them
            $stuckLessons = $enriched
                ->where('status', 'stuck')
                ->whereNotNull('current_lesson')
                ->groupBy(fn ($e) => $e->current_lesson->id ?? 0)
                ->map(function ($entries) {
                    $lesson = $entries->first()->current_lesson;
                    return (object) [
                        'lesson' => $lesson,
                        'course' => $entries->first()->course,
                        'stuck_count' => $entries->count(),
                        'students' => $entries->pluck('student.name')->take(5)->toArray(),
                    ];
                })
                ->sortByDesc('stuck_count')
                ->take(10);

            // Summary stats
            $totalActive = $enriched->count();
            $totalStuck = $enriched->where('status', 'stuck')->count();
            $totalSlowing = $enriched->where('status', 'slowing')->count();
            $totalOnTrack = $enriched->where('status', 'active')->count();
            $stuckRate = $totalActive > 0 ? round(($totalStuck / $totalActive) * 100) : 0;

            // Sort: stuck first, then slowing, then by days since activity
            $sorted = $enriched->sortByDesc('days_since_activity');

            return view('admin.progress-overview', compact(
                'sorted',
                'courseBreakdown',
                'stuckLessons',
                'totalActive',
                'totalStuck',
                'totalSlowing',
                'totalOnTrack',
                'stuckRate',
                'stuckThresholdDays',
            ));
        } catch (\Exception $e) {
            logger()->error('Failed to load progress overview', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Return empty state so the page still renders
            return view('admin.progress-overview', [
                'sorted' => collect(),
                'courseBreakdown' => collect(),
                'stuckLessons' => collect(),
                'totalActive' => 0,
                'totalStuck' => 0,
                'totalSlowing' => 0,
                'totalOnTrack' => 0,
                'stuckRate' => 0,
                'stuckThresholdDays' => 7,
            ]);
        }
    }

    /**
     * List all students.
     */
    public function students(): View
    {
        try {
            $students = User::where('role', 'student')
                ->withCount('enrollments')
                ->latest()
                ->paginate(15);

            return view('admin.students.index', compact('students'));
        } catch (\Exception $e) {
            logger()->error('Failed to load students list', [
                'error' => $e->getMessage(),
            ]);

            // Return empty paginator so the view's ->links() and ->total() calls work
            $students = User::whereRaw('1 = 0')->paginate(15);
            return view('admin.students.index', compact('students'));
        }
    }

    /**
     * Show a specific student's details.
     */
    public function studentShow(User $user): View
    {
        try {
            if ($user->role !== 'student') {
                abort(404);
            }

            $user->load('enrollments.course');

            return view('admin.students.show', compact('user'));
        } catch (ModelNotFoundException $e) {
            abort(404);
        } catch (\Exception $e) {
            logger()->error('Failed to load student details', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('admin.students')
                ->with('error', 'Failed to load student details. Please try again.');
        }
    }
}
