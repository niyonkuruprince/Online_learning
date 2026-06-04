<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CertificateController extends Controller
{
    /**
     * Display the certificate for a completed course.
     */
    public function show(Course $course): View|RedirectResponse
    {
        try {
            $user = auth()->user();

            $enrollment = $user->enrollments()
                ->where('course_id', $course->id)
                ->where('status', 'completed')
                ->firstOrFail();

            // Generate a unique certificate ID using the completion date or updated date
            $completedAt = $enrollment->completed_at ?? $enrollment->updated_at;
            $certificateId = strtoupper(substr(md5($user->id . $course->id . $completedAt), 0, 12));

            // Generate verification hash
            $verificationHash = hash('sha256', $user->id . $course->id . $enrollment->id . 'KICUKIRO_LMS_SECRET');

            return view('student.certificate', compact(
                'course',
                'user',
                'enrollment',
                'certificateId',
                'verificationHash'
            ));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('student.dashboard')
                ->with('error', 'You have not completed this course yet. Complete all lessons to receive your certificate.');
        } catch (\Exception $e) {
            logger()->error('Failed to load certificate', [
                'user_id' => auth()->id(),
                'course_id' => $course->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('student.dashboard')
                ->with('error', 'An error occurred while loading your certificate. Please try again.');
        }
    }

    /**
     * Verify a certificate by hash.
     */
    public function verify(string $hash): View
    {
        try {
            return view('certificate.verify', compact('hash'));
        } catch (\Exception $e) {
            logger()->error('Failed to load certificate verification page', [
                'hash' => $hash,
                'error' => $e->getMessage(),
            ]);

            return view('certificate.verify', ['hash' => $hash]);
        }
    }
}
