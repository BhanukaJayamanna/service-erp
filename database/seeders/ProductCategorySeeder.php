<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use App\Models\Product;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define categories with their properties
        $categories = [
            [
                'name' => 'Fuel',
                'code' => 'FUEL001',
                'description' => 'All types of automotive fuels including petrol, diesel and premium variants',
                'color' => '#DC2626', // Red
                'icon' => 'fas fa-gas-pump',
                'default_markup_percentage' => 4.00,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Engine Oil',
                'code' => 'OIL001',
                'description' => 'Motor oils, synthetic oils and engine lubricants for all vehicle types',
                'color' => '#059669', // Green
                'icon' => 'fas fa-oil-can',
                'default_markup_percentage' => 20.00,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Transmission Oil',
                'code' => 'TRANS001',
                'description' => 'Automatic and manual transmission fluids',
                'color' => '#7C3AED', // Purple
                'icon' => 'fas fa-cog',
                'default_markup_percentage' => 26.67,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Gear Oil',
                'code' => 'GEAR001',
                'description' => 'Differential and heavy duty gear oils',
                'color' => '#0891B2', // Cyan
                'icon' => 'fas fa-tools',
                'default_markup_percentage' => 26.92,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Filter',
                'code' => 'FILT001',
                'description' => 'Oil filters, air filters, fuel filters for various vehicle models',
                'color' => '#EA580C', // Orange
                'icon' => 'fas fa-filter',
                'default_markup_percentage' => 44.44,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Brake Fluid',
                'code' => 'BRAKE001',
                'description' => 'DOT brake fluids and hydraulic brake system components',
                'color' => '#BE123C', // Rose
                'icon' => 'fas fa-hand-paper',
                'default_markup_percentage' => 41.18,
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Power Steering Fluid',
                'code' => 'PWR001',
                'description' => 'Hydraulic power steering fluids and components',
                'color' => '#7C2D12', // Brown
                'icon' => 'fas fa-steering-wheel',
                'default_markup_percentage' => 46.67,
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Coolant',
                'code' => 'COOL001',
                'description' => 'Engine coolants, antifreeze and radiator fluids',
                'color' => '#0284C7', // Blue
                'icon' => 'fas fa-thermometer-half',
                'default_markup_percentage' => 46.15,
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Tire',
                'code' => 'TIRE001',
                'description' => 'Car, SUV and motorcycle tires in various sizes',
                'color' => '#374151', // Gray
                'icon' => 'fas fa-circle',
                'default_markup_percentage' => 41.18,
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'Battery',
                'code' => 'BAT001',
                'description' => 'Car and motorcycle batteries in various capacities',
                'color' => '#FCD34D', // Yellow
                'icon' => 'fas fa-battery-full',
                'default_markup_percentage' => 41.18,
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Spark Plug',
                'code' => 'SPARK001',
                'description' => 'Standard and iridium spark plugs for cars and motorcycles',
                'color' => '#EC4899', // Pink
                'icon' => 'fas fa-bolt',
                'default_markup_percentage' => 44.44,
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'Brake Parts',
                'code' => 'BRKPART001',
                'description' => 'Brake pads, brake discs and brake system components',
                'color' => '#BE185D', // Pink 600
                'icon' => 'fas fa-compact-disc',
                'default_markup_percentage' => 42.86,
                'sort_order' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Additive',
                'code' => 'ADD001',
                'description' => 'Engine additives, fuel cleaners and performance enhancers',
                'color' => '#16A34A', // Green 600
                'icon' => 'fas fa-flask',
                'default_markup_percentage' => 47.06,
                'sort_order' => 13,
                'is_active' => true,
            ],
            [
                'name' => 'Lubricant',
                'code' => 'LUB001',
                'description' => 'Multi-purpose lubricants and specialty greases',
                'color' => '#CA8A04', // Yellow 600
                'icon' => 'fas fa-tint',
                'default_markup_percentage' => 46.15,
                'sort_order' => 14,
                'is_active' => true,
            ],
            [
                'name' => 'Accessory',
                'code' => 'ACC001',
                'description' => 'Car accessories, air fresheners and comfort items',
                'color' => '#9333EA', // Violet
                'icon' => 'fas fa-star',
                'default_markup_percentage' => 66.67,
                'sort_order' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Car Care',
                'code' => 'CARE001',
                'description' => 'Car wash products, wax, polishes and cleaning supplies',
                'color' => '#0D9488', // Teal
                'icon' => 'fas fa-car',
                'default_markup_percentage' => 50.00,
                'sort_order' => 16,
                'is_active' => true,
            ],
            [
                'name' => 'Tool',
                'code' => 'TOOL001',
                'description' => 'Automotive tools, gauges and maintenance equipment',
                'color' => '#4338CA', // Indigo
                'icon' => 'fas fa-wrench',
                'default_markup_percentage' => 40.00,
                'sort_order' => 17,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = ProductCategory::firstOrCreate(
                ['name' => $categoryData['name']],
                $categoryData
            );

            // Update products with this category
            Product::where('category', $categoryData['name'])
                   ->whereNull('category_id')
                   ->update(['category_id' => $category->id]);

            $this->command->info("Created/Updated category: {$category->name}");
        }

        // Count migrated products
        $migratedProducts = Product::whereNotNull('category_id')->count();
        $this->command->info("Successfully migrated {$migratedProducts} products to categories!");
    }
}