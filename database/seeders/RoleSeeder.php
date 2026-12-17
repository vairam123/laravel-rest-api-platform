<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrator with full access.',
            ],
            [
                'name' => 'Editor',
                'slug' => 'editor',
                'description' => 'Can access editor features.',
            ],
            [
                'name' => 'User',
                'slug' => 'user',
                'description' => 'Regular application user.',
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );

            // Assign permissions based on role.
            if ($role->slug === 'admin') {
                $permissions = Permission::all();
            } elseif ($role->slug === 'editor') {
                $permissions = Permission::whereIn('slug', [
                    'view-users',
                    'edit-users',
                    'view-roles',
                ])->get();
            } else {
                $permissions = Permission::whereIn('slug', [
                    'view-users',
                ])->get();
            }

            $role->permissions()->sync($permissions->pluck('id'));
        }
    }
}
