<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    /** @test */
    public function registration_page_loads(): void
    {
        $this->get(route('register'))
            ->assertStatus(200)
            ->assertSee('Create Account')
            ->assertSee('Full Name')
            ->assertSee('Email');
    }

    /** @test */
    public function guest_can_register_successfully_and_is_redirected_to_dashboard(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test Student',
            'email' => 'teststudent@example.com',
            'phone' => '+250 788 123 456',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('student.dashboard'));

        // Assert user was created in database
        $this->assertDatabaseHas('users', [
            'name' => 'Test Student',
            'email' => 'teststudent@example.com',
            'phone' => '+250 788 123 456',
            'role' => 'student',
        ]);

        // Assert user is authenticated
        $this->assertAuthenticated();

        // Assert password is properly hashed
        $user = User::where('email', 'teststudent@example.com')->first();
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    /** @test */
    public function user_is_logged_in_after_registration(): void
    {
        $this->post(route('register'), [
            'name' => 'Logged In User',
            'email' => 'loggedin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Should be authenticated and able to access dashboard
        $this->assertAuthenticated();
        $this->get(route('student.dashboard'))
            ->assertStatus(200)
            ->assertSee('Logged In User');
    }

    /** @test */
    public function role_is_set_to_student_by_default(): void
    {
        $this->post(route('register'), [
            'name' => 'Default Role',
            'email' => 'defaultrole@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'defaultrole@example.com',
            'role' => 'student',
        ]);
    }

    /** @test */
    public function phone_number_is_optional(): void
    {
        $this->post(route('register'), [
            'name' => 'No Phone',
            'email' => 'nophone@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'nophone@example.com',
            'phone' => null,
        ]);
    }

    /** @test */
    public function registration_validates_required_fields(): void
    {
        $this->post(route('register'), [
            'name' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    /** @test */
    public function registration_validates_email_format(): void
    {
        $this->post(route('register'), [
            'name' => 'Bad Email',
            'email' => 'not-an-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function registration_requires_password_confirmation(): void
    {
        $this->post(route('register'), [
            'name' => 'No Confirm',
            'email' => 'noconfirm@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different-password',
        ])
        ->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function registration_validates_unique_email(): void
    {
        // Create an existing user
        User::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $this->post(route('register'), [
            'name' => 'Duplicate Email',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function registration_validates_name_max_length(): void
    {
        $this->post(route('register'), [
            'name' => str_repeat('a', 256), // Exceeds max:255
            'email' => 'longname@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors(['name']);
    }

    /** @test */
    public function registration_validates_email_max_length(): void
    {
        $this->post(route('register'), [
            'name' => 'Long Email',
            'email' => str_repeat('a', 250) . '@example.com', // Exceeds max:255
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function registration_validates_phone_max_length(): void
    {
        $this->post(route('register'), [
            'name' => 'Long Phone',
            'email' => 'longphone@example.com',
            'phone' => str_repeat('1', 21), // Exceeds max:20
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors(['phone']);
    }

    /** @test */
    public function registration_rejects_uppercase_email(): void
    {
        $this->post(route('register'), [
            'name' => 'Uppercase Email Test',
            'email' => 'UPPERCASE@Example.COM',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function authenticated_user_is_redirected_away_from_register(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(); // Redirected by guest middleware
    }

    /** @test */
    public function registered_user_can_access_dashboard_immediately(): void
    {
        $this->post(route('register'), [
            'name' => 'Dashboard Access',
            'email' => 'dashboardaccess@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Should be able to access student dashboard directly
        $this->get(route('student.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Access');
    }

    /** @test */
    public function user_cannot_register_twice_with_same_email(): void
    {
        // First registration
        $this->post(route('register'), [
            'name' => 'First User',
            'email' => 'duplicate@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('student.dashboard'));

        // Logout
        $this->post(route('logout'));

        // Second registration with same email should fail
        $this->post(route('register'), [
            'name' => 'Second User',
            'email' => 'duplicate@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['email']);

        // Only one user with this email should exist
        $this->assertEquals(1, User::where('email', 'duplicate@example.com')->count());
    }

    /** @test */
    public function registration_fires_registered_event(): void
    {
        Event::fake();

        $this->post(route('register'), [
            'name' => 'Event Test',
            'email' => 'eventtest@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'eventtest@example.com')->first();

        Event::assertDispatched(Registered::class, function (Registered $event) use ($user) {
            return $event->user->id === $user->id;
        });
    }

    /** @test */
    public function registration_succeeds_even_if_registered_event_listener_fails(): void
    {
        // Simulate the scenario where the Registered event listener fails
        // (e.g., mail not configured causing SendEmailVerificationNotification to throw)
        // but the registration should still succeed because we login before firing the event

        Event::listen(Registered::class, function () {
            throw new \Exception('Simulated event listener failure');
        });

        $this->post(route('register'), [
            'name' => 'Event Failure User',
            'email' => 'eventfailure@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('student.dashboard'));

        // User should still be created
        $this->assertDatabaseHas('users', [
            'email' => 'eventfailure@example.com',
        ]);

        // User should still be authenticated
        $this->assertAuthenticated();
    }

    /** @test */
    public function registration_form_preserves_input_on_validation_failure(): void
    {
        $this->post(route('register'), [
            'name' => '',  // Empty - triggers validation error
            'email' => 'valid@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors(['name'])
        ->assertSessionHasInput('email', 'valid@example.com');
    }

    /** @test */
    public function guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $this->get(route('student.dashboard'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function new_user_has_zero_enrollments(): void
    {
        $this->post(route('register'), [
            'name' => 'Fresh Student',
            'email' => 'fresh@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'fresh@example.com')->first();

        $this->assertEquals(0, $user->enrollments()->count());
        $this->assertEquals(0, $user->activeEnrollmentsCount());
        $this->assertEquals(0, $user->completedCoursesCount());
    }
}
