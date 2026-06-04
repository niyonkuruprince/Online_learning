<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Checks if the authenticated user has admin-level access using the Gate system.
     * Provides specific, helpful error messages for different denial scenarios.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Not authenticated
        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Please sign in to access this page.');
        }

        // Check via Gate for admin access
        if (Gate::denies('access-admin')) {
            logger()->warning('Unauthorized admin access attempt', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role,
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
            ]);

            // Redirect non-admin users back to their dashboard with a clear message
            return redirect()->route('student.dashboard')
                ->with('error', 'You do not have administrator access. If you need admin privileges, please contact your system administrator.');
        }

        return $next($request);
    }
}
