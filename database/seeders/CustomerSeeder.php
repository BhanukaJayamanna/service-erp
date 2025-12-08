<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\JobCard;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample customers
        $customers = [
            [
                'name' => 'Nimal Perera',
                'phone' => '070-123-4567',
                'email' => 'nimal@example.com',
                'address' => 'No. 123, Galle Road, Colombo 03',
                'id_number' => '197812345678V',
                'date_of_birth' => '1978-05-15',
                'gender' => 'male',
                'status' => 'active'
            ],
            [
                'name' => 'Kamala Silva',
                'phone' => '071-234-5678',
                'email' => 'kamala@example.com',
                'address' => 'No. 456, Kandy Road, Maharagama',
                'id_number' => '198512345678V',
                'date_of_birth' => '1985-03-20',
                'gender' => 'female',
                'status' => 'active'
            ],
            [
                'name' => 'Sunil Fernando',
                'phone' => '077-345-6789',
                'email' => 'sunil@example.com',
                'address' => 'No. 789, High Level Road, Nugegoda',
                'id_number' => '197112345678V',
                'date_of_birth' => '1971-08-10',
                'gender' => 'male',
                'status' => 'active'
            ],
            [
                'name' => 'Priyanka Jayawardena',
                'phone' => '076-456-7890',
                'email' => 'priyanka@example.com',
                'address' => 'No. 321, Baseline Road, Colombo 09',
                'id_number' => '199212345678V',
                'date_of_birth' => '1992-12-25',
                'gender' => 'female',
                'status' => 'active'
            ],
            [
                'name' => 'Rohan Wickramasinghe',
                'phone' => '075-567-8901',
                'email' => 'rohan@example.com',
                'address' => 'No. 654, Peradeniya Road, Kandy',
                'id_number' => '198712345678V',
                'date_of_birth' => '1987-07-18',
                'gender' => 'male',
                'status' => 'active'
            ]
        ];

        foreach ($customers as $customerData) {
            Customer::create($customerData);
        }

        // Create sample vehicles for the customers
        $vehicles = [
            [
                'license_plate' => 'CAB-1234',
                'make' => 'Toyota',
                'model' => 'Corolla',
                'year' => 2015,
                'color' => 'White',
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'engine_capacity' => '1500cc',
                'customer_id' => 1,
            ],
            [
                'license_plate' => 'CAR-5678',
                'make' => 'Honda',
                'model' => 'Civic',
                'year' => 2018,
                'color' => 'Silver',
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'engine_capacity' => '1800cc',
                'customer_id' => 1,
            ],
            [
                'license_plate' => 'WP-ABC-123',
                'make' => 'Nissan',
                'model' => 'Sunny',
                'year' => 2016,
                'color' => 'Blue',
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'engine_capacity' => '1300cc',
                'customer_id' => 2,
            ],
        ];

        foreach ($vehicles as $vehicleData) {
            Vehicle::create($vehicleData);
        }

        // Create sample job cards
        $jobCards = [
            [
                'job_number' => 'JOB-001',
                'customer_id' => 1,
                'vehicle_id' => 1,
                'description' => 'Regular service and oil change',
                'status' => 'completed',
                'labor_cost' => 2500.00,
                'material_cost' => 3500.00,
                'total_amount' => 6000.00,
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'job_number' => 'JOB-002',
                'customer_id' => 1,
                'vehicle_id' => 2,
                'description' => 'Brake pad replacement',
                'status' => 'in_progress',
                'labor_cost' => 1500.00,
                'material_cost' => 4500.00,
                'total_amount' => 6000.00,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'job_number' => 'JOB-003',
                'customer_id' => 2,
                'vehicle_id' => 3,
                'description' => 'Engine tune-up',
                'status' => 'completed',
                'labor_cost' => 3000.00,
                'material_cost' => 5000.00,
                'total_amount' => 8000.00,
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(10),
            ],
        ];

        foreach ($jobCards as $jobCardData) {
            JobCard::create($jobCardData);
        }
    }
}