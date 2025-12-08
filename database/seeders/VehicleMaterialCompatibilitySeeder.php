<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VehicleMaterialCompatibility;
use App\Models\Vehicle;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class VehicleMaterialCompatibilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing products
        $products = Product::all();
        
        if ($products->isEmpty()) {
            $this->command->info('No products found. Please seed products first.');
            return;
        }

        // Sample compatibility rules for different vehicle types
        $compatibilityRules = [
            [
                'vehicle_make' => 'toyota',
                'vehicle_model' => 'camry',
                'vehicle_year_from' => 2015,
                'vehicle_year_to' => 2023,
                'engine_type' => 'petrol',
                'engine_capacity' => '2.5L',
                'transmission' => 'automatic',
                'product_id' => $products->first()->id,
                'compatibility_type' => 'required',
                'quantity_min' => 4.5,
                'quantity_max' => 5.0,
                'specification' => '5W-30',
                'notes' => 'Standard engine oil for Toyota Camry 2.5L engines',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'vehicle_make' => 'toyota',
                'vehicle_model' => 'camry',
                'vehicle_year_from' => 2015,
                'vehicle_year_to' => 2023,
                'engine_type' => 'petrol',
                'transmission' => null,
                'product_id' => $products->count() > 1 ? $products->skip(1)->first()->id : $products->first()->id,
                'compatibility_type' => 'recommended',
                'quantity_min' => 1.0,
                'quantity_max' => 1.5,
                'specification' => 'DOT 4',
                'notes' => 'Brake fluid for Toyota Camry',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'vehicle_make' => 'honda',
                'vehicle_model' => 'civic',
                'vehicle_year_from' => 2016,
                'vehicle_year_to' => 2024,
                'engine_type' => 'petrol',
                'engine_capacity' => '1.6L',
                'transmission' => 'manual',
                'product_id' => $products->first()->id,
                'compatibility_type' => 'required',
                'quantity_min' => 3.5,
                'quantity_max' => 4.0,
                'specification' => '5W-30',
                'notes' => 'Engine oil for Honda Civic 1.6L manual transmission',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'vehicle_make' => 'honda',
                'vehicle_model' => 'civic',
                'vehicle_year_from' => 2016,
                'vehicle_year_to' => 2024,
                'engine_type' => 'petrol',
                'engine_capacity' => '1.6L',
                'transmission' => 'cvt',
                'product_id' => $products->first()->id,
                'compatibility_type' => 'required',
                'quantity_min' => 3.7,
                'quantity_max' => 4.2,
                'specification' => '5W-30',
                'notes' => 'Engine oil for Honda Civic 1.6L CVT transmission',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'vehicle_make' => 'nissan',
                'vehicle_model' => null, // All Nissan models
                'vehicle_year_from' => 2010,
                'vehicle_year_to' => 2025,
                'engine_type' => 'diesel',
                'product_id' => $products->first()->id,
                'compatibility_type' => 'alternative',
                'quantity_min' => 5.0,
                'quantity_max' => 6.0,
                'specification' => '15W-40',
                'notes' => 'Alternative oil for older Nissan diesel engines',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'vehicle_make' => 'bmw',
                'vehicle_model' => null,
                'vehicle_year_from' => 2018,
                'vehicle_year_to' => null,
                'engine_type' => 'petrol',
                'product_id' => $products->first()->id,
                'compatibility_type' => 'incompatible',
                'specification' => '5W-30',
                'notes' => 'This oil grade is not suitable for BMW high-performance engines',
                'is_active' => true,
                'created_by' => 1,
            ],
        ];

        foreach ($compatibilityRules as $rule) {
            VehicleMaterialCompatibility::create($rule);
        }

        $this->command->info('Vehicle-material compatibility rules seeded successfully!');
    }
}
