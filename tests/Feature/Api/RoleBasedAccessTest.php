<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use App\Models\Permission;

class RoleBasedAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a user and assign an existing role.
     */
    private function createUserWithRole(string $slug): User
    {
        $user = User::factory()->create();

        $role = Role::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => ucfirst($slug),
                'description' => ucfirst($slug) . ' role',
            ]
        );

        $rolePermissions = [
            'admin' => [
                'view-users',
                'create-users',
                'edit-users',
            ],
            'editor' => [
                'view-users',
                'edit-users',
            ],
            'user' => [
                'view-users',
            ],
        ];

        $permissions = [];

        foreach ($rolePermissions[$slug] ?? [] as $permissionSlug) {
            $permission = Permission::firstOrCreate(
                ['slug' => $permissionSlug],
                [
                    'name' => ucwords(str_replace('-', ' ', $permissionSlug)),
                    'description' => 'Permission to ' . str_replace('-', ' ', $permissionSlug),
                ]
            );

            $permissions[] = $permission->id;
        }

        $role->permissions()->syncWithoutDetaching($permissions);

        $user->roles()->syncWithoutDetaching([$role->id]);

        return $user;
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = $this->createUserWithRole('admin');

        Sanctum::actingAs($admin);

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJson([
                'message' => 'Welcome to Admin Dashboard',
            ]);
    }

    public function test_admin_can_access_editor_dashboard(): void
    {
        $admin = $this->createUserWithRole('admin');

        Sanctum::actingAs($admin);

        $this->getJson('/api/editor/dashboard')
            ->assertOk()
            ->assertJson([
                'message' => 'Welcome to Editor Dashboard',
            ]);
    }

    public function test_editor_cannot_access_admin_dashboard(): void
    {
        $editor = $this->createUserWithRole('editor');

        Sanctum::actingAs($editor);

        $this->getJson('/api/admin/dashboard')
            ->assertForbidden();
    }

    public function test_editor_can_access_editor_dashboard(): void
    {
        $editor = $this->createUserWithRole('editor');

        Sanctum::actingAs($editor);

        $this->getJson('/api/editor/dashboard')
            ->assertOk();
    }

    public function test_normal_user_cannot_access_admin_dashboard(): void
    {
        $user = $this->createUserWithRole('user');

        Sanctum::actingAs($user);

        $this->getJson('/api/admin/dashboard')
            ->assertForbidden();
    }

    public function test_normal_user_cannot_access_editor_dashboard(): void
    {
        $user = $this->createUserWithRole('user');

        Sanctum::actingAs($user);

        $this->getJson('/api/editor/dashboard')
            ->assertForbidden();
    }

    public function test_all_roles_can_access_profile(): void
    {
        foreach (['admin', 'editor', 'user'] as $slug) {
            $user = $this->createUserWithRole($slug);

            Sanctum::actingAs($user);

            $this->getJson('/api/profile')
                ->assertOk();
        }
    }

    public function test_admin_can_access_all_user_permission_endpoints(): void
    {
        $admin = $this->createUserWithRole('admin');

        Sanctum::actingAs($admin);

        $this->getJson('/api/users')->assertOk();

        $this->postJson('/api/users')->assertOk();

        $this->putJson('/api/users/1')->assertOk();
    }

    public function test_editor_can_view_and_edit_users_but_cannot_create_users(): void
    {
        $editor = $this->createUserWithRole('editor');

        Sanctum::actingAs($editor);

        $this->getJson('/api/users')->assertOk();

        $this->postJson('/api/users')->assertForbidden();

        $this->putJson('/api/users/1')->assertOk();
    }

    public function test_normal_user_can_only_view_users(): void
    {
        $user = $this->createUserWithRole('user');

        Sanctum::actingAs($user);

        $this->getJson('/api/users')->assertOk();

        $this->postJson('/api/users')->assertForbidden();

        $this->putJson('/api/users/1')->assertForbidden();
    }
}
