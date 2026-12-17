<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'View Users',
                'slug' => 'view-users',
                'description' => 'View user records.',
            ],
            [
                'name' => 'Create Users',
                'slug' => 'create-users',
                'description' => 'Create new users.',
            ],
            [
                'name' => 'Edit Users',
                'slug' => 'edit-users',
                'description' => 'Edit existing users.',
            ],
            [
                'name' => 'Delete Users',
                'slug' => 'delete-users',
                'description' => 'Delete users.',
            ],
            [
                'name' => 'View Roles',
                'slug' => 'view-roles',
                'description' => 'View roles.',
            ],
            [
                'name' => 'Create Roles',
                'slug' => 'create-roles',
                'description' => 'Create roles.',
            ],
            [
                'name' => 'Edit Roles',
                'slug' => 'edit-roles',
                'description' => 'Edit roles.',
            ],
            [
                'name' => 'Delete Roles',
                'slug' => 'delete-roles',
                'description' => 'Delete roles.',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
