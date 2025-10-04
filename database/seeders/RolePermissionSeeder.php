<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // OLD PERMISSIONS
        Permission::firstOrCreate(['name' => 'create tour package']);
        Permission::firstOrCreate(['name' => 'edit tour package']);
        Permission::firstOrCreate(['name' => 'delete tour package']);
        Permission::firstOrCreate(['name' => 'view tour package']);

        Permission::firstOrCreate(['name' => 'create visa application']);
        Permission::firstOrCreate(['name' => 'edit visa application']);
        Permission::firstOrCreate(['name' => 'delete visa application']);
        Permission::firstOrCreate(['name' => 'view visa application']);

        Permission::firstOrCreate(['name' => 'create blog']);
        Permission::firstOrCreate(['name' => 'edit blog']);
        Permission::firstOrCreate(['name' => 'delete blog']);
        Permission::firstOrCreate(['name' => 'view blog']);

        Permission::firstOrCreate(['name' => 'manage users']);
        Permission::firstOrCreate(['name' => 'manage settings']);
        
        Permission::firstOrCreate(['name' => 'create user']);
        // NEW MODULES
        $newModules = ['banner', 'about', 'user message', 'order', 'general settings'];

        foreach ($newModules as $module) {
            Permission::firstOrCreate(['name' => "create $module"]);
            Permission::firstOrCreate(['name' => "edit $module"]);
            Permission::firstOrCreate(['name' => "delete $module"]);
            Permission::firstOrCreate(['name' => "view $module"]);
        }

        // ROLES
        $admin   = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $editor  = Role::firstOrCreate(['name' => 'editor']);
        $user    = Role::firstOrCreate(['name' => 'user']);

        // PERMISSIONS ASSIGNMENT
        $admin->syncPermissions(Permission::all()); // all permissions

        $manager->syncPermissions([
            'create tour package', 'edit tour package', 'delete tour package', 'view tour package',
            'create visa application', 'edit visa application', 'delete visa application', 'view visa application',
            'create blog', 'edit blog', 'delete blog', 'view blog',
            'edit banner', 'edit about',
            'create user message', 'edit user message', 'delete user message', 'view user message',
            'create order', 'edit order', 'delete order', 'view order', 'create user'
        ]);

        $editor->syncPermissions([
            'create blog', 'edit blog', 'delete blog', 'view blog',
            'edit banner', 'edit about',
        ]);

        $user->syncPermissions([
            'view tour package', 'view visa application', 'view blog', 'view order',
        ]);
    }
}
