<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@servicestation.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin123'),
                'phone' => '123-456-7890',
                'user_type' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Create Manager User
        $manager = User::updateOrCreate(
            ['email' => 'manager@servicestation.com'],
            [
                'name' => 'Station Manager',
                'password' => Hash::make('manager123'),
                'phone' => '123-456-7891',
                'user_type' => 'manager', 
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $manager->assignRole('manager');

        // Create Supervisor User
        $supervisor = User::updateOrCreate(
            ['email' => 'supervisor@servicestation.com'],
            [
                'name' => 'John Supervisor',
                'password' => Hash::make('supervisor123'),
                'phone' => '123-456-7892',
                'user_type' => 'supervisor',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $supervisor->assignRole('supervisor');

        // Create Cashier User
        $cashier = User::updateOrCreate(
            ['email' => 'cashier@servicestation.com'],
            [
                'name' => 'Jane Cashier',
                'password' => Hash::make('cashier123'),
                'phone' => '123-456-7893',
                'user_type' => 'cashier',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $cashier->assignRole('cashier');

        // Create Employee records for users
        Employee::create([
            'employee_id' => Employee::generateEmployeeId(),
            'user_id' => $admin->id,
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'email' => 'admin@servicestation.com',
            'phone' => '123-456-7890',
            'hire_date' => now()->subYear(),
            'position' => 'System Administrator',
            'department' => 'IT',
            'basic_salary' => 50000,
            'hourly_rate' => 25.00,
            'status' => 'active',
        ]);

        Employee::create([
            'employee_id' => Employee::generateEmployeeId(),
            'user_id' => $manager->id,
            'first_name' => 'Station',
            'last_name' => 'Manager',
            'email' => 'manager@servicestation.com',
            'phone' => '123-456-7891',
            'hire_date' => now()->subMonths(6),
            'position' => 'Station Manager',
            'department' => 'Management',
            'basic_salary' => 45000,
            'hourly_rate' => 22.50,
            'status' => 'active',
        ]);

        Employee::create([
            'employee_id' => Employee::generateEmployeeId(),
            'user_id' => $supervisor->id,
            'first_name' => 'John',
            'last_name' => 'Supervisor',
            'email' => 'supervisor@servicestation.com',
            'phone' => '123-456-7892',
            'hire_date' => now()->subMonths(3),
            'position' => 'Supervisor',
            'department' => 'Operations',
            'basic_salary' => 35000,
            'hourly_rate' => 17.50,
            'status' => 'active',
        ]);

        Employee::create([
            'employee_id' => Employee::generateEmployeeId(),
            'user_id' => $cashier->id,
            'first_name' => 'Jane',
            'last_name' => 'Cashier',
            'email' => 'cashier@servicestation.com',
            'phone' => '123-456-7893',
            'hire_date' => now()->subMonth(),
            'position' => 'Cashier',
            'department' => 'Operations',
            'basic_salary' => 25000,
            'hourly_rate' => 12.50,
            'status' => 'active',
        ]);
    }
}
