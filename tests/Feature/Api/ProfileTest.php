<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Authenticated user can view their profile.
     */
    public function test_authenticated_user_can_view_profile(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/profile');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Profile retrieved successfully.')
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.name', $user->name)
            ->assertJsonPath('data.email', $user->email);
    }

    /**
     * Authenticated user can update their profile.
     */
    public function test_authenticated_user_can_update_profile(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/profile', [
            'name' => 'Updated User',
            'email' => 'updated@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Updated User')
            ->assertJsonPath('data.email', 'updated@example.com');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated User',
            'email' => 'updated@example.com',
        ]);
    }

    /**
     * User cannot update another user's profile.
     */
    public function test_user_cannot_update_another_users_profile(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        Sanctum::actingAs($user);

        $this->putJson('/api/profile', [
            'name' => 'Changed Name',
            'email' => $anotherUser->email,
        ])->assertStatus(422);

        $this->assertDatabaseHas('users', [
            'id' => $anotherUser->id,
            'name' => $anotherUser->name,
            'email' => $anotherUser->email,
        ]);
    }

    /**
     * Duplicate email addresses are rejected.
     */
    public function test_duplicate_email_is_rejected(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/profile', [
            'name' => 'Updated User',
            'email' => $anotherUser->email,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Invalid profile data is rejected.
     */
    public function test_invalid_profile_data_is_rejected(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/profile', [
            'name' => '',
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email']);
    }

    /**
     * Unauthenticated users cannot access profile endpoints.
     */
    public function test_unauthenticated_user_cannot_access_profile_endpoints(): void
    {
        $this->getJson('/api/profile')
            ->assertStatus(401);

        $this->putJson('/api/profile', [
            'name' => 'Updated User',
            'email' => 'updated@example.com',
        ])->assertStatus(401);
    }
}
