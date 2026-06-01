<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class CertificateController extends Controller
{
    /**
     * Display the certificate for a completed course.
     */
    public function show(Course $course): View
    {
        $user = auth()->user();

        $enrollment = $user->enrollments()
            ->where('course_id', $course->id)
            ->where('status', 'completed')
            ->firstOrFail();

        // Generate a unique certificate ID
        $certificateId = strtoupper(substr(md5($user->id . $course->id . $enrollment->completed_at ?? $enrollment->updated_at), 0, 12));

        // Generate verification hash
        $verificationHash = hash('sha256', $user->id . $course->id . $enrollment->id . 'KICUKIRO_LMS_SECRET');

        return view('student.certificate', compact(
            'course',
            'user',
            'enrollment',
            'certificateId',
            'verificationHash'
        ));
    }

    /**
     * Verify a certificate by hash.
     */
    public function verify(string $hash): View
    {
        // This is a simple verification - in production, store certificates in DB
        return view('certificate.verify', compact('hash'));
    }
}
