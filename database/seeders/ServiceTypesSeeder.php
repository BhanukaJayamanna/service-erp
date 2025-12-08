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
            // General Services (All vehicle types)
            [
                'name' => 'Oil Change',
                'description' => 'Engine oil and filter replacement',
                'price' => 45.00,
                'estimated_time' => 30,
                'category' => 'Engine',
                'vehicle_type' => 'all',
                'is_default' => true,
                'sort_order' => 1,
                'requires_materials' => true,
                'status' => 'active'
            ],
            [
                'name' => 'Brake Inspection',
                'description' => 'Complete brake system inspection',
                'price' => 35.00,
                'estimated_time' => 30,
                'category' => 'Brakes',
                'vehicle_type' => 'all',
                'is_default' => true,
                'sort_order' => 2,
                'requires_materials' => false,
                'status' => 'active'
            ],
            [
                'name' => 'Multi-Point Inspection',
                'description' => 'Complete vehicle inspection',
                'price' => 55.00,
                'estimated_time' => 45,
                'category' => 'Inspection',
                'vehicle_type' => 'all',
                'is_default' => true,
                'sort_order' => 3,
                'requires_materials' => false,
                'status' => 'active'
            ],
            [
                'name' => 'Battery Test',
                'description' => 'Battery and charging system test',
                'price' => 25.00,
                'estimated_time' => 15,
                'category' => 'Electrical',
                'vehicle_type' => 'all',
                'is_default' => false,
                'sort_order' => 4,
                'requires_materials' => false,
                'status' => 'active'
            ],

            // Sedan specific services
            [
                'name' => 'Sedan Engine Tune-Up',
                'description' => 'Complete engine tune-up for sedan vehicles',
                'price' => 150.00,
                'estimated_time' => 120,
                'category' => 'Engine',
                'vehicle_type' => 'sedan',
                'is_default' => true,
                'sort_order' => 1,
                'requires_materials' => true,
                'status' => 'active'
            ],
            [
                'name' => 'Sedan Brake Service',
                'description' => 'Brake pad replacement for sedan',
                'price' => 95.00,
                'estimated_time' => 90,
                'category' => 'Brakes',
                'vehicle_type' => 'sedan',
                'is_default' => false,
                'sort_order' => 2,
                'requires_materials' => true,
                'status' => 'active'
            ],

            // SUV specific services
            [
                'name' => 'SUV Oil Change',
                'description' => 'Heavy-duty oil change for SUV',
                'price' => 55.00,
                'estimated_time' => 35,
                'category' => 'Engine',
                'vehicle_type' => 'suv',
                'is_default' => true,
                'sort_order' => 1,
                'requires_materials' => true,
                'status' => 'active'
            ],
            [
                'name' => 'SUV Transmission Service',
                'description' => 'Transmission service for SUV',
                'price' => 145.00,
                'estimated_time' => 85,
                'category' => 'Transmission',
                'vehicle_type' => 'suv',
                'is_default' => true,
                'sort_order' => 2,
                'requires_materials' => true,
                'status' => 'active'
            ],

            // Hatchback specific services
            [
                'name' => 'Hatchback Engine Service',
                'description' => 'Engine service optimized for hatchback',
                'price' => 125.00,
                'estimated_time' => 100,
                'category' => 'Engine',
                'vehicle_type' => 'hatchback',
                'is_default' => true,
                'sort_order' => 1,
                'requires_materials' => true,
                'status' => 'active'
            ],

            // Motorcycle specific services
            [
                'name' => 'Motorcycle Oil Change',
                'description' => 'Oil change for motorcycle',
                'price' => 35.00,
                'estimated_time' => 25,
                'category' => 'Engine',
                'vehicle_type' => 'motorcycle',
                'is_default' => true,
                'sort_order' => 1,
                'requires_materials' => true,
                'status' => 'active'
            ],
            [
                'name' => 'Chain Maintenance',
                'description' => 'Motorcycle chain cleaning and lubrication',
                'price' => 45.00,
                'estimated_time' => 30,
                'category' => 'Maintenance',
                'vehicle_type' => 'motorcycle',
                'is_default' => true,
                'sort_order' => 2,
                'requires_materials' => true,
                'status' => 'active'
            ],

            // Truck/Pickup specific services
            [
                'name' => 'Heavy Duty Oil Change',
                'description' => 'Heavy-duty oil change for trucks',
                'price' => 65.00,
                'estimated_time' => 40,
                'category' => 'Engine',
                'vehicle_type' => 'truck',
                'is_default' => true,
                'sort_order' => 1,
                'requires_materials' => true,
                'status' => 'active'
            ],
            [
                'name' => 'Heavy Duty Oil Change',
                'description' => 'Heavy-duty oil change for pickup trucks',
                'price' => 65.00,
                'estimated_time' => 40,
                'category' => 'Engine',
                'vehicle_type' => 'pickup',
                'is_default' => true,
                'sort_order' => 1,
                'requires_materials' => true,
                'status' => 'active'
            ],

            // Additional general services
            [
                'name' => 'Engine Diagnostics',
                'description' => 'Computer engine diagnostic scan',
                'price' => 85.00,
                'estimated_time' => 60,
                'category' => 'Engine',
                'vehicle_type' => 'all',
                'is_default' => false,
                'sort_order' => 5,
                'requires_materials' => false,
                'status' => 'active'
            ],
            [
                'name' => 'Tire Rotation',
                'description' => 'Rotate all four tires',
                'price' => 25.00,
                'estimated_time' => 20,
                'category' => 'Tires',
                'vehicle_type' => 'all',
                'is_default' => false,
                'sort_order' => 6,
                'requires_materials' => false,
                'status' => 'active'
            ],
            [
                'name' => 'A/C Service',
                'description' => 'A/C system inspection and service',
                'price' => 75.00,
                'estimated_time' => 60,
                'category' => 'A/C',
                'vehicle_type' => 'all',
                'is_default' => false,
                'sort_order' => 7,
                'requires_materials' => true,
                'status' => 'active'
            ],
            [
                'name' => 'Car Wash',
                'description' => 'Exterior and interior car wash',
                'price' => 15.00,
                'estimated_time' => 20,
                'category' => 'Cleaning',
                'vehicle_type' => 'all',
                'is_default' => false,
                'sort_order' => 8,
                'requires_materials' => false,
                'status' => 'active'
            ],
        ];

        foreach ($serviceTypes as $serviceType) {
            ServiceType::create($serviceType);
        }
    }
}
