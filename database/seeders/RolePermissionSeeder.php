<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define roles
        $roles = [
            'student' => 'Student - Can purchase with student prices and partial payments',
            'associate' => 'Associate - Can purchase with associate prices, full payment required',
            'stem' => 'STEM - Can approve student orders and manage pickups',
            'cmf' => 'CMF - Can approve student orders and manage pickups',
            'tatua_staff' => 'TATUA Staff - Manages TATUA merchandise stock and pickups',
            'bookstalls_staff' => 'Bookstalls Staff - Manages Bookstalls stock and pickups',
            'admin' => 'Administrator - Full system access',
            'super_admin' => 'Super Administrator - Complete system control',
        ];

        // Create roles if they don't exist
        foreach ($roles as $roleName => $roleDescription) {
            if (!Role::where('name', $roleName)->exists()) {
                $role = Role::create(['name' => $roleName]);
                $this->command->info("Created role: {$roleName}");
            } else {
                $this->command->info("Role {$roleName} already exists, skipping...");
            }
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
            'edit orders',
            'delete orders',
            'approve orders',
            'process orders',
            'deliver orders',

            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage roles',

            // Campus permissions
            'view campuses',
            'create campuses',
            'edit campuses',
            'delete campuses',

            // Report permissions
            'view reports',
            'export reports',

            // Payment permissions
            'process payments',
            'view payments',

            // System permissions
            'manage settings',
            'view audit logs',
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permissionName) {
            if (!Permission::where('name', $permissionName)->exists()) {
                Permission::create(['name' => $permissionName]);
                $this->command->info("Created permission: {$permissionName}");
            }
        }

        // Assign permissions to roles
        // Admin gets all permissions
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
            $this->command->info('Assigned all permissions to admin role');
        }

        // Super Admin gets all permissions
        $superAdminRole = Role::where('name', 'super_admin')->first();
        if ($superAdminRole) {
            $superAdminRole->syncPermissions(Permission::all());
            $this->command->info('Assigned all permissions to super_admin role');
        }

        // TATUA Staff permissions
        $tatuaStaffRole = Role::where('name', 'tatua_staff')->first();
        if ($tatuaStaffRole) {
            $tatuaStaffRole->syncPermissions([
                'view products',
                'manage stock',
                'view orders',
                'process orders',
            ]);
            $this->command->info('Assigned permissions to tatua_staff role');
        }

        // Bookstalls Staff permissions
        $bookstallsStaffRole = Role::where('name', 'bookstalls_staff')->first();
        if ($bookstallsStaffRole) {
            $bookstallsStaffRole->syncPermissions([
                'view products',
                'manage stock',
                'view orders',
                'process orders',
            ]);
            $this->command->info('Assigned permissions to bookstalls_staff role');
        }

        // STEM permissions
        $stemRole = Role::where('name', 'stem')->first();
        if ($stemRole) {
            $stemRole->syncPermissions([
                'view orders',
                'approve orders',
                'process orders',
                'deliver orders',
            ]);
            $this->command->info('Assigned permissions to stem role');
        }

        // CMF permissions
        $cmfRole = Role::where('name', 'cmf')->first();
        if ($cmfRole) {
            $cmfRole->syncPermissions([
                'view orders',
                'approve orders',
                'process orders',
                'deliver orders',
            ]);
            $this->command->info('Assigned permissions to cmf role');
        }

        // Student permissions
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole) {
            $studentRole->syncPermissions([
                'view products',
                'create orders',
                'view orders',
                'process payments',
            ]);
            $this->command->info('Assigned permissions to student role');
        }

        // Associate permissions
        $associateRole = Role::where('name', 'associate')->first();
        if ($associateRole) {
            $associateRole->syncPermissions([
                'view products',
                'create orders',
                'view orders',
                'process payments',
            ]);
            $this->command->info('Assigned permissions to associate role');
        }

        $this->command->info('✓ Role and permission seeding completed!');
    }
}
