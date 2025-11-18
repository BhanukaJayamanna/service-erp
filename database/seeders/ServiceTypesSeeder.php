<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ServiceType;

class ServiceTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceTypes = [
            // Engine Services
            [
                'name' => 'Oil Change',
                'description' => 'Engine oil and filter replacement',
                'price' => 45.00,
                'estimated_time' => 30,
                'category' => 'Engine',
                'requires_materials' => true,
            ],
            [
                'name' => 'Engine Tune-Up',
                'description' => 'Complete engine tune-up service',
                'price' => 150.00,
                'estimated_time' => 120,
                'category' => 'Engine',
                'requires_materials' => true,
            ],
            [
                'name' => 'Engine Diagnostics',
                'description' => 'Computer engine diagnostic scan',
                'price' => 85.00,
                'estimated_time' => 60,
                'category' => 'Engine',
                'requires_materials' => false,
            ],

            // Brake Services
            [
                'name' => 'Brake Pad Replacement',
                'description' => 'Replace front or rear brake pads',
                'price' => 95.00,
                'estimated_time' => 90,
                'category' => 'Brakes',
                'requires_materials' => true,
            ],
            [
                'name' => 'Brake Fluid Change',
                'description' => 'Complete brake fluid system flush',
                'price' => 65.00,
                'estimated_time' => 45,
                'category' => 'Brakes',
                'requires_materials' => true,
            ],
            [
                'name' => 'Brake Inspection',
                'description' => 'Complete brake system inspection',
                'price' => 35.00,
                'estimated_time' => 30,
                'category' => 'Brakes',
                'requires_materials' => false,
            ],

            // Tire Services
            [
                'name' => 'Tire Rotation',
                'description' => 'Rotate all four tires',
                'price' => 25.00,
                'estimated_time' => 20,
                'category' => 'Tires',
                'requires_materials' => false,
            ],
            [
                'name' => 'Wheel Balancing',
                'description' => 'Balance all four wheels',
                'price' => 55.00,
                'estimated_time' => 45,
                'category' => 'Tires',
                'requires_materials' => false,
            ],
            [
                'name' => 'Tire Installation',
                'description' => 'Install new tire(s)',
                'price' => 35.00,
                'estimated_time' => 30,
                'category' => 'Tires',
                'requires_materials' => true,
            ],

            // Transmission Services
            [
                'name' => 'Transmission Service',
                'description' => 'Transmission fluid change and filter',
                'price' => 125.00,
                'estimated_time' => 75,
                'category' => 'Transmission',
                'requires_materials' => true,
            ],
            [
                'name' => 'Transmission Flush',
                'description' => 'Complete transmission system flush',
                'price' => 185.00,
                'estimated_time' => 90,
                'category' => 'Transmission',
                'requires_materials' => true,
            ],

            // Air Conditioning
            [
                'name' => 'A/C Service',
                'description' => 'A/C system inspection and service',
                'price' => 75.00,
                'estimated_time' => 60,
                'category' => 'A/C',
                'requires_materials' => true,
            ],
            [
                'name' => 'A/C Recharge',
                'description' => 'Recharge A/C refrigerant',
                'price' => 95.00,
                'estimated_time' => 45,
                'category' => 'A/C',
                'requires_materials' => true,
            ],

            // Battery & Electrical
            [
                'name' => 'Battery Test',
                'description' => 'Battery and charging system test',
                'price' => 25.00,
                'estimated_time' => 15,
                'category' => 'Electrical',
                'requires_materials' => false,
            ],
            [
                'name' => 'Battery Replacement',
                'description' => 'Install new car battery',
                'price' => 45.00,
                'estimated_time' => 30,
                'category' => 'Electrical',
                'requires_materials' => true,
            ],

            // General Services
            [
                'name' => 'Multi-Point Inspection',
                'description' => 'Complete vehicle inspection',
                'price' => 55.00,
                'estimated_time' => 45,
                'category' => 'Inspection',
                'requires_materials' => false,
            ],
            [
                'name' => 'Car Wash',
                'description' => 'Exterior and interior car wash',
                'price' => 15.00,
                'estimated_time' => 20,
                'category' => 'Cleaning',
                'requires_materials' => false,
            ],
        ];

        foreach ($serviceTypes as $serviceType) {
            ServiceType::create($serviceType);
        }
    }
}
