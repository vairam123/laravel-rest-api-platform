<?php
namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_successfully(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'newuser@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201);

        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user',
                'token',
                'token_type',
            ],
        ]);

        $response->assertJsonPath('success', true)
            ->assertJsonPath('message', 'User registered successfully.')
            ->assertJsonPath('data.token_type', 'Bearer');

        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
        ]);
    }


    public function test_user_cannot_register_with_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $response = $this->postJson('/api/register', [
            'name' => 'Another User',
            'email' => 'existing@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'email',
        ]);
    }


    public function test_registration_requires_mandatory_fields(): void
    {
        $response = $this->postJson('/api/register', []);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'name',
            'email',
            'password',
        ]);
    }


    public function test_user_can_login_successfully(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user',
                'token',
                'token_type',
            ],
        ]);
    }


    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401);

        $response->assertJson([
            'message' => 'Invalid email or password.',
        ]);
    }


    public function test_authenticated_user_can_access_protected_route(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader(
            'Authorization',
            'Bearer ' . $token
        )->getJson('/api/user');

        $response->assertStatus(200);

        $response->assertJson([
            'id' => $user->id,
            'email' => $user->email,
        ]);
    }


    public function test_unauthenticated_user_cannot_access_protected_route(): void
    {
        $response = $this->getJson('/api/user');

        $response->assertStatus(401);

        $response->assertJson([
            'message' => 'Unauthenticated.',
        ]);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        // Logout using the generated token.
        $logoutResponse = $this->withHeader(
            'Authorization',
            'Bearer ' . $token
        )->postJson('/api/logout');

        $logoutResponse->assertStatus(200);

        $logoutResponse->assertJson([
            'success' => true,
            'message' => 'Logged out successfully.',
            'data' => null,
        ]);

        // Verify that the token has been deleted.
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'test-token',
        ]);

        // Clear any previously authenticated user.
        auth()->forgetGuards();

        // Verify that the revoked token cannot access protected routes.
        $this->withHeader(
            'Authorization',
            'Bearer ' . $token
        )->getJson('/api/user')->assertStatus(401);
    }


    public function test_logout_all_revokes_all_user_tokens(): void
    {
        $user = User::factory()->create();

        // Create multiple API tokens for the same user.
        $user->createToken('token-one');
        $user->createToken('token-two');
        $user->createToken('token-three');

        // Create a token belonging to another user.
        $anotherUser = User::factory()->create();
        $anotherUser->createToken('another-user-token');

        // Authenticate and request logout from all sessions.
        $token = $user->createToken('current-token')->plainTextToken;

        $response = $this->withHeader(
            'Authorization',
            'Bearer ' . $token
        )->postJson('/api/logout-all');

        $response->assertStatus(200);

        $response->assertJson([
            'success' => true,
            'message' => 'All sessions have been logged out.',
            'data' => null,
        ]);

        // Verify that all tokens belonging to this user are deleted.
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);

        // Verify that another user's token remains untouched.
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $anotherUser->id,
            'name' => 'another-user-token',
        ]);
    }

}
