<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\User;
use App\Models\EmployeeCategory;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TechniciansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or get technician category
        $technicianCategory = EmployeeCategory::firstOrCreate([
            'name' => 'Technician'
        ], [
            'description' => 'Service technicians and mechanics',
            'color' => '#3B82F6',
            'is_active' => true
        ]);

        $technicians = [
            [
                'first_name' => 'Pradeep',
                'last_name' => 'Silva',
                'phone' => '+94771234567',
                'email' => 'pradeep.silva@servicestation.com',
                'employee_id' => 'TECH001',
                'position' => 'Senior Technician',
                'skills' => 'Engine repair, transmission service, brake systems',
                'basic_salary' => 65000,
                'hourly_rate' => 30.00
            ],
            [
                'first_name' => 'Kasun',
                'last_name' => 'Perera',
                'phone' => '+94771234568',
                'email' => 'kasun.perera@servicestation.com',
                'employee_id' => 'TECH002',
                'position' => 'Mechanical Technician',
                'skills' => 'Electrical systems, air conditioning, diagnostic testing',
                'basic_salary' => 55000,
                'hourly_rate' => 25.00
            ],
            [
                'first_name' => 'Nuwan',
                'last_name' => 'Fernando',
                'phone' => '+94771234569',
                'email' => 'nuwan.fernando@servicestation.com',
                'employee_id' => 'TECH003',
                'position' => 'Technician',
                'skills' => 'Oil changes, tire service, basic maintenance',
                'basic_salary' => 45000,
                'hourly_rate' => 22.00
            ],
            [
                'first_name' => 'Chaminda',
                'last_name' => 'Jayasinghe',
                'phone' => '+94771234570',
                'email' => 'chaminda.jayasinghe@servicestation.com',
                'employee_id' => 'TECH004',
                'position' => 'Automotive Technician',
                'skills' => 'Body work, painting, dent repair',
                'basic_salary' => 50000,
                'hourly_rate' => 24.00
            ],
            [
                'first_name' => 'Tharaka',
                'last_name' => 'Wijesinghe',
                'phone' => '+94771234571',
                'email' => 'tharaka.wijesinghe@servicestation.com',
                'employee_id' => 'TECH005',
                'position' => 'Junior Technician',
                'skills' => 'Basic repairs, washing, customer assistance',
                'basic_salary' => 38000,
                'hourly_rate' => 20.00
            ]
        ];

        foreach ($technicians as $techData) {
            // Check if user already exists
            if (User::where('email', $techData['email'])->exists()) {
                $this->command->info("Skipping {$techData['first_name']} {$techData['last_name']} - email already exists");
                continue;
            }

            // Check if employee ID already exists
            if (Employee::where('employee_id', $techData['employee_id'])->exists()) {
                $this->command->info("Skipping {$techData['first_name']} {$techData['last_name']} - employee ID already exists");
                continue;
            }

            // Create user account for the technician
            $user = User::create([
                'name' => $techData['first_name'] . ' ' . $techData['last_name'],
                'email' => $techData['email'],
                'password' => Hash::make('password123'),
                'user_type' => 'cashier'  // Using cashier as technicians need system access
            ]);

            // Create employee record
            $employee = Employee::create([
                'user_id' => $user->id,
                'category_id' => $technicianCategory->id,
                'employee_id' => $techData['employee_id'],
                'first_name' => $techData['first_name'],
                'last_name' => $techData['last_name'],
                'phone' => $techData['phone'],
                'email' => $techData['email'],
                'position' => $techData['position'],
                'department' => 'Service',
                'hire_date' => Carbon::now()->subMonths(rand(3, 24))->format('Y-m-d'),
                'basic_salary' => $techData['basic_salary'],
                'hourly_rate' => $techData['hourly_rate'],
                'status' => 'active',
                'normal_start_time' => '08:00:00',
                'normal_end_time' => '17:00:00',
                'date_of_birth' => Carbon::now()->subYears(rand(25, 40))->format('Y-m-d'),
                'address' => 'Colombo, Sri Lanka'
            ]);

            $this->command->info("Created technician: {$employee->first_name} {$employee->last_name} ({$employee->employee_id})");
        }

        $this->command->info("Successfully created 5 technicians!");
    }
}
