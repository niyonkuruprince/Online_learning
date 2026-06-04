<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // ── Permission Gates ────────────────────────────────────────
        // Each gate defines a specific permission within the system.

        // Course Management
        Gate::define('manage-courses', fn (User $user) => $user->isAdmin());
        Gate::define('view-courses', fn (User $user) => true); // Both students and admins

        // Lesson Management
        Gate::define('manage-lessons', fn (User $user) => $user->isAdmin());

        // Enrollment Management
        Gate::define('manage-enrollments', fn (User $user) => $user->isAdmin());
        Gate::define('enroll-courses', fn (User $user) => true); // Students can enroll

        // Student Management
        Gate::define('manage-students', fn (User $user) => $user->isAdmin());

        // Materials Management
        Gate::define('manage-materials', fn (User $user) => $user->isAdmin());
        Gate::define('view-materials', fn (User $user) => true); // Both roles can view

        // Analytics & Reports
        Gate::define('view-analytics', fn (User $user) => $user->isAdmin());
        Gate::define('view-progress-overview', fn (User $user) => $user->isAdmin());

        // Profile (self-service)
        Gate::define('update-profile', fn (User $user) => true); // Any authenticated user

        // Certificates
        Gate::define('view-certificates', fn (User $user) => true); // Any authenticated user

        // Admin Dashboard Access
        Gate::define('access-admin', fn (User $user) => $user->isAdmin());

        // ── Before hook: admins can do everything ───────────────────
        Gate::before(function (User $user) {
            if ($user->isAdmin()) {
                return true;
            }
        });
    }
}
