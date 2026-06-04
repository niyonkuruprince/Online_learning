<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private User $admin;
    private string $studentPassword = 'password123';
    private string $adminPassword = 'admin123';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->student = User::factory()->create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => Hash::make($this->studentPassword),
            'role' => 'student',
            'phone' => '+250788123456',
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make($this->adminPassword),
            'role' => 'admin',
        ]);
    }

    /** @test */
    public function login_page_loads(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Welcome Back')
            ->assertSee('Sign In')
            ->assertSee('Email')
            ->assertSee('Password');
    }

    /** @test */
    public function student_can_login_and_is_redirected_to_student_dashboard(): void
    {
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword,
        ])
        ->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($this->student);
    }

    /** @test */
    public function admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $this->post(route('login'), [
            'email' => 'admin@example.com',
            'password' => $this->adminPassword,
        ])
        ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);
    }

    /** @test */
    public function authenticated_user_is_redirected_away_from_login(): void
    {
        $this->actingAs($this->student)
            ->get(route('login'))
            ->assertRedirect(); // Guest middleware redirects to dashboard
    }

    /** @test */
    public function login_validates_required_fields(): void
    {
        $this->post(route('login'), [
            'email' => '',
            'password' => '',
        ])
        ->assertSessionHasErrors(['email', 'password']);
    }

    /** @test */
    public function login_validates_email_format(): void
    {
        $this->post(route('login'), [
            'email' => 'not-an-email',
            'password' => $this->studentPassword,
        ])
        ->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function login_fails_with_incorrect_password(): void
    {
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => 'wrong-password',
        ])
        ->assertSessionHasErrors(['email'])
        ->assertSessionMissing('success');

        $this->assertGuest();
    }

    /** @test */
    public function login_fails_with_non_existent_email(): void
    {
        $this->post(route('login'), [
            'email' => 'nonexistent@example.com',
            'password' => $this->studentPassword,
        ])
        ->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    /** @test */
    public function login_fails_when_credentials_do_not_match(): void
    {
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => 'completely-wrong',
        ])
        ->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    /** @test */
    public function login_error_message_is_displayed_on_failure(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email']);

        // The error message should mention credentials don't match
        $errors = session('errors');
        $this->assertTrue($errors->has('email'));
        $this->assertStringContainsString(
            'credentials do not match',
            $errors->first('email')
        );
    }

    /** @test */
    public function login_preserves_email_input_on_failure(): void
    {
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => 'wrong-password',
        ])
        ->assertSessionHasErrors(['email'])
        ->assertSessionHasInput('email', 'student@example.com');
    }

    /** @test */
    public function login_does_not_preserve_password_on_failure(): void
    {
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => 'wrong-password',
        ]);

        // Password should not be flashed to session
        $this->assertFalse(session()->hasOldInput('password'));
    }

    /** @test */
    public function remember_me_functionality_works(): void
    {
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword,
            'remember' => '1',
        ])
        ->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($this->student);

        // Check that a remember token was set
        $user = $this->student->fresh();
        $this->assertNotNull($user->getRememberToken());
    }

    /** @test */
    public function session_is_regenerated_after_login(): void
    {
        // Get initial session
        $this->get(route('login'));
        $oldSessionId = session()->getId();

        // Login
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword,
        ]);

        // Session ID should have changed
        $this->assertNotEquals($oldSessionId, session()->getId());
    }

    /** @test */
    public function authenticated_student_can_access_student_dashboard(): void
    {
        $this->actingAs($this->student)
            ->get(route('student.dashboard'))
            ->assertStatus(200)
            ->assertSee('Test Student');
    }

    /** @test */
    public function authenticated_admin_can_access_admin_dashboard(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Test Admin');
    }

    /** @test */
    public function guest_is_redirected_to_login_when_accessing_student_dashboard(): void
    {
        $this->get(route('student.dashboard'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function guest_is_redirected_to_login_when_accessing_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->student)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    /** @test */
    public function admin_can_access_student_dashboard(): void
    {
        // Admin can access student dashboard (no restriction in routes)
        $this->actingAs($this->admin)
            ->get(route('student.dashboard'))
            ->assertStatus(200);
    }

    /** @test */
    public function user_can_logout(): void
    {
        $this->actingAs($this->student);

        $this->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();
    }

    /** @test */
    public function session_is_invalidated_after_logout(): void
    {
        $this->actingAs($this->student);

        $this->post(route('logout'));

        // Should not be able to access protected routes
        $this->get(route('student.dashboard'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function csrf_token_is_regenerated_after_logout(): void
    {
        $this->actingAs($this->student);

        $oldToken = csrf_token();

        $this->post(route('logout'));

        $this->assertNotEquals($oldToken, csrf_token());
    }

    /** @test */
    public function login_fails_with_empty_password(): void
    {
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => '',
        ])
        ->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function login_fails_with_empty_email(): void
    {
        $this->post(route('login'), [
            'email' => '',
            'password' => $this->studentPassword,
        ])
        ->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function already_logged_in_user_stays_authenticated(): void
    {
        $this->actingAs($this->student);

        // Access login page - should redirect but not log out
        $this->get(route('login'))->assertRedirect();

        // Should still be authenticated
        $this->assertAuthenticatedAs($this->student);
    }

    /** @test */
    public function user_can_login_after_logout(): void
    {
        // Login
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword,
        ]);
        $this->assertAuthenticatedAs($this->student);

        // Logout
        $this->post(route('logout'));
        $this->assertGuest();

        // Login again
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword,
        ])
        ->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($this->student);
    }

    /** @test */
    public function login_matches_email_as_stored_in_database(): void
    {
        // The email match depends on the database collation:
        // - MySQL with default collation: case-insensitive, so STUDENT@Example.COM would match
        // - SQLite (used in tests): case-sensitive, so exact case is required
        //
        // This test uses the exact case to ensure login works in all environments
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword,
        ])
        ->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($this->student);
    }

    /** @test */
    public function logout_redirects_to_homepage(): void
    {
        $this->actingAs($this->student);

        $this->post(route('logout'))
            ->assertRedirect('/');
    }

    /** @test */
    public function login_with_non_existent_email_fails_gracefully(): void
    {
        $this->post(route('login'), [
            'email' => 'noone@example.com',
            'password' => 'any-password',
        ])
        ->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    /** @test */
    public function multiple_failed_logins_triggers_rate_limiting(): void
    {
        // Attempt login 5 times with wrong password
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), [
                'email' => 'student@example.com',
                'password' => 'wrong-password',
            ]);
        }

        // 6th attempt should trigger rate limiting
        $response = $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword, // Now using correct password
        ]);

        // Should get rate limit error as a flash message, not a success redirect
        $response->assertSessionHas('error');

        // The error should contain "Too many login attempts" or similar
        $errorMessage = session('error');
        $this->assertStringContainsString('Too many', $errorMessage);
    }

    /** @test */
    public function rate_limit_is_cleared_after_successful_login(): void
    {
        // Make 4 failed attempts
        for ($i = 0; $i < 4; $i++) {
            $this->post(route('login'), [
                'email' => 'student@example.com',
                'password' => 'wrong-password',
            ]);
        }

        // 5th attempt with correct password should succeed and clear rate limiter
        $this->post(route('login'), [
            'email' => 'student@example.com',
            'password' => $this->studentPassword,
        ])
        ->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($this->student);

        // Rate limiter should be cleared for the email|ip combination
        $throttleKey = Str::lower('student@example.com') . '|127.0.0.1';
        $this->assertEquals(0, RateLimiter::attempts($throttleKey));
    }

    /** @test */
    public function rate_limit_is_per_email_and_ip_combination(): void
    {
        // Login with student email and wrong password 5 times
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), [
                'email' => 'student@example.com',
                'password' => 'wrong-password',
            ]);
        }

        // A different email should still be able to attempt login
        $this->post(route('login'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])
        ->assertSessionHasErrors(['email']);

        // Should get "credentials don't match" rather than rate limit message
        $errors = session('errors');
        $this->assertStringContainsString(
            'credentials do not match',
            $errors->first('email')
        );
    }
}
