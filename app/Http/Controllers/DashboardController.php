<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the student dashboard with comprehensive stats, activity, and progress.
     */
    public function index(): View
    {
        try {
            $user = auth()->user();

            // ── Enrollments & Course Data ──
            $enrollments = $user->enrollments()
                ->with('course')
                ->latest()
                ->get();

            $activeCourses = $enrollments->where('status', 'active');
            $completedCourses = $enrollments->where('status', 'completed');

            $availableCourses = Course::whereNotIn('id', $enrollments->pluck('course_id'))
                ->latest()
                ->take(3)
                ->get();

            // ── Overall Stats ──
            $totalLessonsCompleted = $enrollments->sum('lessons_completed');
            $totalLessonsAvailable = $enrollments->sum(fn ($e) => $e->course?->total_lessons ?? 0);
            $overallProgress = $totalLessonsAvailable > 0
                ? round(($totalLessonsCompleted / $totalLessonsAvailable) * 100, 1)
                : 0;

            // ── Recent Activity (last 10 completed lessons) ──
            $recentActivity = DB::table('lesson_user')
                ->join('lessons', 'lesson_user.lesson_id', '=', 'lessons.id')
                ->join('courses', 'lessons.course_id', '=', 'courses.id')
                ->where('lesson_user.user_id', $user->id)
                ->select(
                    'lessons.title as lesson_title',
                    'lessons.course_id',
                    'courses.title as course_title',
                    'lesson_user.completed_at',
                    'lesson_user.created_at'
                )
                ->orderBy('lesson_user.completed_at', 'desc')
                ->take(10)
                ->get();

            // ── Learning Streak (consecutive days with activity) ──
            $activityDates = DB::table('lesson_user')
                ->where('user_id', $user->id)
                ->whereNotNull('completed_at')
                ->select(DB::raw('DATE(completed_at) as date'))
                ->distinct()
                ->orderBy('date', 'desc')
                ->pluck('date');

            $streak = 0;
            $expectedDate = now()->format('Y-m-d');
            foreach ($activityDates as $date) {
                if ($date === $expectedDate) {
                    $streak++;
                    $expectedDate = now()->subDays($streak)->format('Y-m-d');
                } else {
                    break;
                }
            }

            // ── Materials Available Count ──
            $materialsCount = Material::active()->count();

            // ── Recent Learning Materials ──
            $recentMaterials = Material::with('course')
                ->active()
                ->latest()
                ->take(6)
                ->get();

            // ── Certificates Earned ──
            $certificatesCount = $completedCourses->count();

            // ── Next Lesson for Each Active Course ──
            $nextLessons = [];
            if ($activeCourses->isNotEmpty()) {
                // Preload all lessons for active courses to avoid N+1 queries
                $activeCourseIds = $activeCourses->pluck('course_id');
                $lessonsByCourse = Course::with(['lessons' => fn ($q) => $q->orderBy('order')])
                    ->whereIn('id', $activeCourseIds)
                    ->get()
                    ->keyBy('id');

                $completedLessonIdsByCourse = DB::table('lesson_user')
                    ->where('user_id', $user->id)
                    ->whereIn('lesson_id', function ($q) use ($activeCourseIds) {
                        $q->select('id')->from('lessons')->whereIn('course_id', $activeCourseIds);
                    })
                    ->pluck('lesson_id')
                    ->toArray();

                foreach ($activeCourses as $enrollment) {
                    $course = $lessonsByCourse->get($enrollment->course_id);
                    if (!$course || !$course->relationLoaded('lessons')) continue;

                    $firstUncompleted = $course->lessons->first(
                        fn ($lesson) => !in_array($lesson->id, $completedLessonIdsByCourse)
                    );

                    if ($firstUncompleted) {
                        $nextLessons[$course->id] = $firstUncompleted;
                    }
                }
            }

            // ── Total Unique Courses Available ──
            $availableCoursesCount = Course::whereNotIn(
                'id',
                $enrollments->pluck('course_id')
            )->count();

            return view('student.dashboard', compact(
                'enrollments',
                'activeCourses',
                'completedCourses',
                'availableCourses',
                'availableCoursesCount',
                'recentMaterials',
                'totalLessonsCompleted',
                'totalLessonsAvailable',
                'overallProgress',
                'recentActivity',
                'streak',
                'materialsCount',
                'certificatesCount',
                'nextLessons',
            ));
        } catch (\Exception $e) {
            logger()->error('Failed to load student dashboard', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Return view with safe defaults so the page still renders gracefully
            return view('student.dashboard', [
                'enrollments' => collect(),
                'activeCourses' => collect(),
                'completedCourses' => collect(),
                'availableCourses' => collect(),
                'availableCoursesCount' => 0,
                'recentMaterials' => collect(),
                'totalLessonsCompleted' => 0,
                'totalLessonsAvailable' => 0,
                'overallProgress' => 0,
                'recentActivity' => collect(),
                'streak' => 0,
                'materialsCount' => 0,
                'certificatesCount' => 0,
                'nextLessons' => [],
            ]);
        }
    }

    /**
     * Show the student profile page.
     */
    public function profile(): View
    {
        return view('student.profile');
    }

    /**
     * Update the student profile.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password' => ['nullable', 'required_with:current_password', 'confirmed', Password::defaults()],
        ]);

        try {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->phone = array_key_exists('phone', $validated) ? $validated['phone'] : $user->phone;

            // Handle password change
            if (!empty($validated['current_password']) && !empty($validated['new_password'])) {
                if (!Hash::check($validated['current_password'], $user->password)) {
                    return back()->withErrors([
                        'current_password' => 'Your current password is incorrect.',
                    ])->withInput();
                }
                $user->password = Hash::make($validated['new_password']);
            }

            $user->save();

            // Redirect to the correct profile route based on user role
            $route = $user->isAdmin() ? 'admin.profile' : 'student.profile';

            return redirect()->route($route)
                ->with('profile_updated', 'Your profile has been updated successfully.');
        } catch (\Exception $e) {
            logger()->error('Failed to update profile', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while updating your profile. Please try again.');
        }
    }
}
