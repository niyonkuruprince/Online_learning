<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->student = User::factory()->create([
            'role' => 'student',
            'phone' => '+250788123456',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);
    }

    /** @test */
    public function student_can_view_profile_page(): void
    {
        $this->actingAs($this->student)
            ->get(route('student.profile'))
            ->assertStatus(200)
            ->assertSee($this->student->name)
            ->assertSee($this->student->email);
    }

    /** @test */
    public function admin_can_view_profile_page(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.profile'))
            ->assertStatus(200)
            ->assertSee($this->admin->name);
    }

    /** @test */
    public function guest_cannot_view_profile_page(): void
    {
        $this->get(route('student.profile'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_can_update_name_and_email(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'phone' => '+250788123456',
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHas('profile_updated');

        $this->assertDatabaseHas('users', [
            'id' => $this->student->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    /** @test */
    public function admin_can_update_name_and_email(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Updated Admin',
                'email' => 'admin-new@example.com',
                'phone' => null,
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHas('profile_updated');

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'name' => 'Updated Admin',
            'email' => 'admin-new@example.com',
        ]);
    }

    /** @test */
    public function student_can_update_password(): void
    {
        $oldPassword = 'password';
        $newPassword = 'NewStr0ng!Pass';

        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => $this->student->name,
                'email' => $this->student->email,
                'phone' => $this->student->phone,
                'current_password' => $oldPassword,
                'new_password' => $newPassword,
                'new_password_confirmation' => $newPassword,
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHas('profile_updated');

        // Verify the password was changed
        $this->assertTrue(Hash::check($newPassword, $this->student->fresh()->password));
    }

    /** @test */
    public function student_cannot_update_with_wrong_current_password(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => $this->student->name,
                'email' => $this->student->email,
                'phone' => $this->student->phone,
                'current_password' => 'wrong-password',
                'new_password' => 'NewStr0ng!Pass',
                'new_password_confirmation' => 'NewStr0ng!Pass',
            ])
            ->assertSessionHasErrors(['current_password']);

        // Password should remain unchanged
        $this->assertTrue(Hash::check('password', $this->student->fresh()->password));
    }

    /** @test */
    public function student_cannot_use_duplicate_email(): void
    {
        // Create another user with a different email
        $otherUser = User::factory()->create([
            'email' => 'other@example.com',
        ]);

        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => $this->student->name,
                'email' => 'other@example.com',
                'phone' => $this->student->phone,
            ])
            ->assertSessionHasErrors(['email']);

        // Student's email should remain unchanged
        $this->assertEquals($this->student->email, $this->student->fresh()->email);
    }

    /** @test */
    public function student_can_keep_same_email(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => 'New Name',
                'email' => $this->student->email, // Same email - should be allowed
                'phone' => $this->student->phone,
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHas('profile_updated');

        $this->assertDatabaseHas('users', [
            'id' => $this->student->id,
            'name' => 'New Name',
        ]);
    }

    /** @test */
    public function profile_update_validates_required_fields(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => str_repeat('a', 21), // Too long
            ])
            ->assertSessionHasErrors(['name', 'email', 'phone']);
    }

    /** @test */
    public function profile_update_requires_password_confirmation(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => $this->student->name,
                'email' => $this->student->email,
                'phone' => $this->student->phone,
                'current_password' => 'password',
                'new_password' => 'NewStr0ng!Pass',
                // missing new_password_confirmation
            ])
            ->assertSessionHasErrors(['new_password']);
    }

    /** @test */
    public function profile_update_requires_current_password_when_setting_new(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => $this->student->name,
                'email' => $this->student->email,
                'phone' => $this->student->phone,
                'new_password' => 'NewStr0ng!Pass',
                'new_password_confirmation' => 'NewStr0ng!Pass',
            ])
            ->assertSessionHasErrors(['current_password']);
    }

    /** @test */
    public function profile_update_handles_exception_gracefully(): void
    {
        // Force a validation error by providing invalid data
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => str_repeat('a', 256), // Exceeds max:255
                'email' => $this->student->email,
            ])
            ->assertSessionHasErrors(['name']);
    }

    /** @test */
    public function profile_updates_phone_number(): void
    {
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => $this->student->name,
                'email' => $this->student->email,
                'phone' => '+250789987654',
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHas('profile_updated');

        $this->assertDatabaseHas('users', [
            'id' => $this->student->id,
            'phone' => '+250789987654',
        ]);
    }

    /** @test */
    public function profile_can_clear_phone_number(): void
    {
        // The ConvertEmptyStringsToNull middleware converts '' to null
        // so we need to pass null explicitly
        $this->actingAs($this->student)
            ->put(route('student.profile.update'), [
                'name' => $this->student->name,
                'email' => $this->student->email,
                'phone' => null,
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHas('profile_updated');

        $this->assertDatabaseHas('users', [
            'id' => $this->student->id,
            'phone' => null,
        ]);
    }
}
