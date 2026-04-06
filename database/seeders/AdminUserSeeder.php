<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Creating admin users...');

        // Create or update admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@focuskenya.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@focuskenya.com',
                'phone_number' => '0700000000',
                'password' => Hash::make('password123'),
                'user_type' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assign admin role
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole && !$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
            $this->command->info('Admin user created/updated with admin role');
        } else {
            $this->command->info('Admin user already exists with admin role');
        }

        // Create or update super admin user
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@focuskenya.com'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'email' => 'superadmin@focuskenya.com',
                'phone_number' => '0712345678',
                'password' => Hash::make('password123'),
                'user_type' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assign super admin role
        $superAdminRole = Role::where('name', 'super_admin')->first();
        if ($superAdminRole && !$superAdmin->hasRole('super_admin')) {
            $superAdmin->assignRole($superAdminRole);
            $this->command->info('Super admin user created/updated with super_admin role');
        } else {
            $this->command->info('Super admin user already exists with super_admin role');
        }

        // Create or update STEM user
        $stem = User::updateOrCreate(
            ['email' => 'stem@focuskenya.com'],
            [
                'first_name' => 'STEM',
                'last_name' => 'Leader',
                'email' => 'stem@focuskenya.com',
                'phone_number' => '0723456789',
                'password' => Hash::make('password123'),
                'user_type' => 'stem',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $stemRole = Role::where('name', 'stem')->first();
        if ($stemRole && !$stem->hasRole('stem')) {
            $stem->assignRole($stemRole);
            $this->command->info('STEM user created/updated');
        }

        // Create or update CMF user
        $cmf = User::updateOrCreate(
            ['email' => 'cmf@focuskenya.com'],
            [
                'first_name' => 'CMF',
                'last_name' => 'Leader',
                'email' => 'cmf@focuskenya.com',
                'phone_number' => '0734567890',
                'password' => Hash::make('password123'),
                'user_type' => 'cmf',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $cmfRole = Role::where('name', 'cmf')->first();
        if ($cmfRole && !$cmf->hasRole('cmf')) {
            $cmf->assignRole($cmfRole);
            $this->command->info('CMF user created/updated');
        }

        // Create or update TATUA Staff user
        $tatuaStaff = User::updateOrCreate(
            ['email' => 'tatua@focuskenya.com'],
            [
                'first_name' => 'TATUA',
                'last_name' => 'Staff',
                'email' => 'tatua@focuskenya.com',
                'phone_number' => '0745678901',
                'password' => Hash::make('password123'),
                'user_type' => 'tatua_staff',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $tatuaStaffRole = Role::where('name', 'tatua_staff')->first();
        if ($tatuaStaffRole && !$tatuaStaff->hasRole('tatua_staff')) {
            $tatuaStaff->assignRole($tatuaStaffRole);
            $this->command->info('TATUA Staff user created/updated');
        }

        // Create or update Bookstalls Staff user
        $bookstallsStaff = User::updateOrCreate(
            ['email' => 'bookstalls@focuskenya.com'],
            [
                'first_name' => 'Bookstalls',
                'last_name' => 'Staff',
                'email' => 'bookstalls@focuskenya.com',
                'phone_number' => '0756789012',
                'password' => Hash::make('password123'),
                'user_type' => 'bookstalls_staff',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $bookstallsStaffRole = Role::where('name', 'bookstalls_staff')->first();
        if ($bookstallsStaffRole && !$bookstallsStaff->hasRole('bookstalls_staff')) {
            $bookstallsStaff->assignRole($bookstallsStaffRole);
            $this->command->info('Bookstalls Staff user created/updated');
        }

        // Create or update Student user (for testing)
        $student = User::updateOrCreate(
            ['email' => 'student@focuskenya.com'],
            [
                'first_name' => 'Test',
                'last_name' => 'Student',
                'email' => 'student@focuskenya.com',
                'phone_number' => '0767890123',
                'password' => Hash::make('password123'),
                'user_type' => 'student',
                'campus_id' => 1, // Assuming campus ID 1 exists
                'registration_number' => 'FOCUS/2024/0001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole && !$student->hasRole('student')) {
            $student->assignRole($studentRole);
            $this->command->info('Test Student user created/updated');
        }

        // Create or update Associate user (for testing)
        $associate = User::updateOrCreate(
            ['email' => 'associate@focuskenya.com'],
            [
                'first_name' => 'Test',
                'last_name' => 'Associate',
                'email' => 'associate@focuskenya.com',
                'phone_number' => '0778901234',
                'password' => Hash::make('password123'),
                'user_type' => 'associate',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $associateRole = Role::where('name', 'associate')->first();
        if ($associateRole && !$associate->hasRole('associate')) {
            $associate->assignRole($associateRole);
            $this->command->info('Test Associate user created/updated');
        }

        $this->command->info('✓ AdminUserSeeder completed successfully!');

        // Display summary
        $this->command->newLine();
        $this->command->table(
            ['Email', 'Role', 'Status'],
            [
                ['admin@focuskenya.com', 'Admin', $admin->hasRole('admin') ? 'Active' : 'Inactive'],
                ['superadmin@focuskenya.com', 'Super Admin', $superAdmin->hasRole('super_admin') ? 'Active' : 'Inactive'],
                ['stem@focuskenya.com', 'STEM', $stem->hasRole('stem') ? 'Active' : 'Inactive'],
                ['cmf@focuskenya.com', 'CMF', $cmf->hasRole('cmf') ? 'Active' : 'Inactive'],
                ['tatua@focuskenya.com', 'TATUA Staff', $tatuaStaff->hasRole('tatua_staff') ? 'Active' : 'Inactive'],
                ['bookstalls@focuskenya.com', 'Bookstalls Staff', $bookstallsStaff->hasRole('bookstalls_staff') ? 'Active' : 'Inactive'],
                ['student@focuskenya.com', 'Student', $student->hasRole('student') ? 'Active' : 'Inactive'],
                ['associate@focuskenya.com', 'Associate', $associate->hasRole('associate') ? 'Active' : 'Inactive'],
            ]
        );
    }
}
