<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            // Rate limiting: 5 login attempts per minute
            $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                $seconds = RateLimiter::availableIn($throttleKey);

                return back()->with('error', trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]))->onlyInput('email');
            }

            if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
                RateLimiter::hit($throttleKey);

                return back()->withErrors([
                    'email' => 'The provided credentials do not match our records.',
                ])->onlyInput('email');
            }

            RateLimiter::clear($throttleKey);

            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('student.dashboard'));
        } catch (\Exception $e) {
            logger()->error('Login error', [
                'email' => $request->input('email'),
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while signing in. Please try again.')
                ->onlyInput('email');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        try {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('success', 'You have been signed out successfully.');
        } catch (\Exception $e) {
            logger()->error('Logout error', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect('/')->with('error', 'An error occurred while signing out. Please try again.');
        }
    }
}
