<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure the admin role exists
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Create or update the admin user
        $user = User::updateOrCreate(
            ['email' => 'abdurdiary@gmail.com'],
            [
                'name' => 'Abdur',
                'password' => Hash::make('abdurdiary@gmail.com'),
                'status' => 1,
            ]
        );

        // Sync admin role with all permissions (in case RolePermissionSeeder hasn't run yet)
        $adminRole->syncPermissions(Permission::all());

        // Assign admin role to the user
        $user->assignRole($adminRole);
    }
}
