<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

class PasswordTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Authenticated user can change their password.
     */
    public function test_user_can_change_password_successfully(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('OldPassword123'),
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/change-password', [
            'current_password' => 'OldPassword123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Password changed successfully. Please log in again.',
                'data' => null,
        ]);

        $this->assertTrue(
            Hash::check('NewPassword123', $user->fresh()->password)
        );
    }

    /**
     * Incorrect current password is rejected.
     */
    public function test_incorrect_current_password_is_rejected(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('OldPassword123'),
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/change-password', [
            'current_password' => 'WrongPassword123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['current_password']);
    }

    /**
     * Password confirmation mismatch is rejected.
     */
    public function test_password_confirmation_mismatch_is_rejected(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/change-password', [
            'current_password' => 'password',
            'password' => 'NewPassword123',
            'password_confirmation' => 'DifferentPassword123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /**
     * Weak passwords are rejected.
     */
    public function test_weak_password_is_rejected(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/change-password', [
            'current_password' => 'password',
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /**
     * Required fields are validated.
     */
    public function test_missing_required_fields_are_rejected(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/change-password', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'current_password',
                'password',
            ]);
    }

    /**
     * Unauthenticated users cannot change passwords.
     */
    public function test_unauthenticated_user_cannot_change_password(): void
    {
        $this->postJson('/api/change-password', [
            'current_password' => 'OldPassword123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertStatus(401);
    }

    /**
     * All existing API tokens are revoked after password change.
     */
    public function test_password_change_revokes_all_existing_tokens(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('OldPassword123'),
        ]);

        $user->createToken('token-one');
        $user->createToken('token-two');

        Sanctum::actingAs($user);

        $this->postJson('/api/change-password', [
            'current_password' => 'OldPassword123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertStatus(200);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }

    
    /**
     * Registered user receives a password reset notification.
     */
    public function test_registered_user_receives_password_reset_notification(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->postJson('/api/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Password reset link sent successfully.',
            ]);

        Notification::assertSentTo(
            $user,
            ResetPassword::class
        );
    }

    /**
     * Unknown email cannot request a password reset.
     */
    public function test_unknown_email_cannot_request_password_reset(): void
    {
        Notification::fake();

        $response = $this->postJson('/api/forgot-password', [
            'email' => 'unknown@example.com',
        ]);

        $response->assertStatus(422);

        Notification::assertNothingSent();
    }

    /**
     * Email is required for password reset.
     */
    public function test_email_is_required_for_password_reset(): void
    {
        $response = $this->postJson('/api/forgot-password', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Invalid email format is rejected.
     */
    public function test_invalid_email_format_is_rejected(): void
    {
        $response = $this->postJson('/api/forgot-password', [
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

}
