<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::create([
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'superadmin@focuskenya.com',
            'phone_number' => '0712345678',
            'password' => Hash::make('password123'),
            'user_type' => 'super_admin',
            'registration_number' => null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super_admin');

        // Create Admin
        $admin = User::create([
            'first_name' => 'System',
            'last_name' => 'Admin',
            'email' => 'admin@focuskenya.com',
            'phone_number' => '0712345679',
            'password' => Hash::make('password123'),
            'user_type' => 'admin',
            'registration_number' => null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create TATUA Staff
        $tatuaStaff = User::create([
            'first_name' => 'TATUA',
            'last_name' => 'Manager',
            'email' => 'tatua@focuskenya.com',
            'phone_number' => '0712345680',
            'password' => Hash::make('password123'),
            'user_type' => 'tatua_staff',
            'registration_number' => null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $tatuaStaff->assignRole('tatua_staff');

        // Create Bookstalls Staff
        $bookstallsStaff = User::create([
            'first_name' => 'Bookstalls',
            'last_name' => 'Manager',
            'email' => 'bookstalls@focuskenya.com',
            'phone_number' => '0712345681',
            'password' => Hash::make('password123'),
            'user_type' => 'bookstalls_staff',
            'registration_number' => null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $bookstallsStaff->assignRole('bookstalls_staff');

        // Create sample student (without campus assignment - they will select during registration)
        $student = User::create([
            'first_name' => 'John',
            'last_name' => 'Student',
            'email' => 'student@focuskenya.com',
            'phone_number' => '0712345682',
            'password' => Hash::make('password123'),
            'user_type' => 'student',
            'registration_number' => 'STU2024001',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $student->assignRole('student');

        // Create sample associate
        $associate = User::create([
            'first_name' => 'Jane',
            'last_name' => 'Associate',
            'email' => 'associate@focuskenya.com',
            'phone_number' => '0712345683',
            'password' => Hash::make('password123'),
            'user_type' => 'associate',
            'registration_number' => null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $associate->assignRole('associate');

        // Get first campus for STEM/CMF assignment
        $firstCampus = \App\Models\Campus::first();

        // Create STEM user
        $stem = User::create([
            'first_name' => 'Sarah',
            'last_name' => 'STEM',
            'email' => 'stem@focuskenya.com',
            'phone_number' => '0712345684',
            'password' => Hash::make('password123'),
            'user_type' => 'stem',
            'campus_id' => $firstCampus ? $firstCampus->id : null,
            'registration_number' => null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $stem->assignRole('stem');

        // Create CMF user
        $cmf = User::create([
            'first_name' => 'Peter',
            'last_name' => 'CMF',
            'email' => 'cmf@focuskenya.com',
            'phone_number' => '0712345685',
            'password' => Hash::make('password123'),
            'user_type' => 'cmf',
            'campus_id' => $firstCampus ? $firstCampus->id : null,
            'registration_number' => null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $cmf->assignRole('cmf');

        // Create campus assignments for STEM and CMF if campus exists
        if ($firstCampus) {
            \App\Models\CampusAssignment::create([
                'user_id' => $stem->id,
                'campus_id' => $firstCampus->id,
                'role' => 'stem',
                'assigned_by' => $admin->id,
                'assigned_date' => now(),
                'is_active' => true
            ]);

            \App\Models\CampusAssignment::create([
                'user_id' => $cmf->id,
                'campus_id' => $firstCampus->id,
                'role' => 'cmf',
                'assigned_by' => $admin->id,
                'assigned_date' => now(),
                'is_active' => true
            ]);
        }
    }
}
