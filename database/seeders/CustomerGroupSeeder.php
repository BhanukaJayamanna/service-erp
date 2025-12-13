<?php

namespace Database\Seeders;

use App\Models\CustomerGroup;
use Illuminate\Database\Seeder;

class CustomerGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            [
                'name' => 'Lorry Owners',
                'description' => 'Customers who own commercial lorries and heavy vehicles',
                'color' => '#DC2626',
                'is_active' => true,
            ],
            [
                'name' => 'Car Owners',
                'description' => 'Customers who own passenger cars and sedans',
                'color' => '#3B82F6',
                'is_active' => true,
            ],
            [
                'name' => 'SUV Owners',
                'description' => 'Customers who own SUVs and off-road vehicles',
                'color' => '#059669',
                'is_active' => true,
            ],
            [
                'name' => 'Motorcycle Owners',
                'description' => 'Customers who own motorcycles and scooters',
                'color' => '#7C3AED',
                'is_active' => true,
            ],
            [
                'name' => 'Fleet Customers',
                'description' => 'Corporate customers with multiple vehicles',
                'color' => '#EA580C',
                'is_active' => true,
            ],
            [
                'name' => 'VIP Customers',
                'description' => 'Premium customers with special service requirements',
                'color' => '#DC2626',
                'is_active' => true,
            ]
        ];

        foreach ($groups as $group) {
            CustomerGroup::create($group);
        }
    }
}