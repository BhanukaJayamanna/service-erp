<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Full-time',
                'description' => 'Full-time permanent employees working regular hours',
                'color' => '#10B981',
                'is_active' => true,
            ],
            [
                'name' => 'Part-time',
                'description' => 'Part-time employees working flexible schedules',
                'color' => '#F59E0B',
                'is_active' => true,
            ],
            [
                'name' => 'Contract',
                'description' => 'Contract-based employees for specific projects',
                'color' => '#3B82F6',
                'is_active' => true,
            ],
            [
                'name' => 'Temporary',
                'description' => 'Temporary employees for short-term assignments',
                'color' => '#8B5CF6',
                'is_active' => true,
            ],
            [
                'name' => 'Management',
                'description' => 'Management and supervisory positions',
                'color' => '#DC2626',
                'is_active' => true,
            ],
            [
                'name' => 'Trainee',
                'description' => 'Trainee employees in learning programs',
                'color' => '#059669',
                'is_active' => true,
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\EmployeeCategory::create($category);
        }
    }
}
