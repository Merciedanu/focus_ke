<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define roles
        $roles = [
            'student',
            'associate',
            'stem',
            'cmf',
            'tatua_staff',
            'bookstalls_staff',
            'admin',
            'super_admin'
        ];

        // Create roles
        foreach ($roles as $roleName) {
            Role::create(['name' => $roleName]);
        }

        // Define permissions
        $permissions = [
            // Product permissions
            'view products',
            'create products',
            'edit products',
            'delete products',
            'manage stock',

            // Order permissions
            'view orders',
            'create orders',
            'approve orders',
            'cancel orders',
            'process payments',

            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            'assign roles',

            // Report permissions
            'view reports',
            'export reports',

            // Campus permissions
            'manage campuses',

            // Settings permissions
            'manage settings',
        ];

        // Create permissions
        foreach ($permissions as $permissionName) {
            Permission::create(['name' => $permissionName]);
        }

        // Assign permissions to roles

        // Student permissions
        $student = Role::findByName('student');
        $student->givePermissionTo([
            'view products',
            'create orders',
            'view orders',
            'process payments'
        ]);

        // Associate permissions
        $associate = Role::findByName('associate');
        $associate->givePermissionTo([
            'view products',
            'create orders',
            'view orders',
            'process payments'
        ]);

        // STEM permissions
        $stem = Role::findByName('stem');
        $stem->givePermissionTo([
            'view products',
            'view orders',
            'approve orders'
        ]);

        // CMF permissions
        $cmf = Role::findByName('cmf');
        $cmf->givePermissionTo([
            'view products',
            'view orders',
            'approve orders'
        ]);

        // TATUA Staff permissions
        $tatuaStaff = Role::findByName('tatua_staff');
        $tatuaStaff->givePermissionTo([
            'view products',
            'manage stock',
            'view orders'
        ]);

        // Bookstalls Staff permissions
        $bookstallsStaff = Role::findByName('bookstalls_staff');
        $bookstallsStaff->givePermissionTo([
            'view products',
            'manage stock',
            'view orders'
        ]);

        // Admin permissions (all except super_admin specific)
        $admin = Role::findByName('admin');
        $admin->givePermissionTo(Permission::all());

        // Super Admin permissions (everything)
        $superAdmin = Role::findByName('super_admin');
        $superAdmin->givePermissionTo(Permission::all());
    }
}
