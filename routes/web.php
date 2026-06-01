<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ProgressController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Certificate Verification (Public)
Route::get('/certificate/verify/{hash}', [CertificateController::class, 'verify'])
    ->name('certificate.verify');

// Authentication Routes (Laravel Breeze)
require __DIR__ . '/auth.php';

// Student Routes (Authenticated)
Route::middleware(['auth'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [CourseController::class, 'available'])->name('courses');
    Route::get('/history', [EnrollmentController::class, 'history'])->name('history');

    // Learning Room - with optional specific lesson
    Route::get('/learning-room/{course}/{lesson?}', [EnrollmentController::class, 'learningRoom'])
        ->name('learning-room-with-lesson');
    Route::get('/learning-room/{course}', [EnrollmentController::class, 'learningRoom'])
        ->name('learning-room');

    // Certificate
    Route::get('/certificate/{course}', [CertificateController::class, 'show'])->name('certificate');

    // Enrollment
    Route::post('/enroll/{course}', [EnrollmentController::class, 'store'])->name('enroll');

    // Progress - Complete a specific lesson
    Route::post('/lessons/{course}/{lesson}/complete', [ProgressController::class, 'complete'])
        ->name('lesson.complete');
});

// Admin Routes (Authenticated + Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Courses CRUD
    Route::resource('courses', CourseController::class)->except(['show']);
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

    // Lessons nested under courses
    Route::resource('courses.lessons', LessonController::class)
        ->shallow()
        ->except(['show']);
    Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])
        ->name('courses.lessons.show');

    // Student Progress Overview
    Route::get('/progress-overview', [AdminController::class, 'progressOverview'])->name('progress.overview');

    // Students
    Route::get('/students', [AdminController::class, 'students'])->name('students');
    Route::get('/students/{user}', [AdminController::class, 'studentShow'])->name('students.show');

    // Enrollments
    Route::get('/enrollments', [EnrollmentController::class, 'adminIndex'])->name('enrollments');
    Route::get('/enrollments/create', [EnrollmentController::class, 'adminCreate'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollmentController::class, 'adminStore'])->name('enrollments.store');
    Route::post('/enrollments/{enrollment}/complete', [EnrollmentController::class, 'adminForceComplete'])
        ->name('enrollments.force-complete');
});

// Fallback: Redirect students to their dashboard
Route::middleware(['auth'])->get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('student.dashboard');
})->name('dashboard');
