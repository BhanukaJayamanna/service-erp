<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Supplier;

class SampleProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample suppliers first
        $suppliers = [
            [
                'name' => 'AutoParts Express',
                'contact_person' => 'John Smith',
                'email' => 'sales@autoparts.com',
                'phone' => '555-0101',
                'address' => '123 Industrial Ave, City',
                'credit_limit' => 50000.00,
                'payment_terms' => 30,
            ],
            [
                'name' => 'Oil & Lubricants Co.',
                'contact_person' => 'Jane Doe',
                'email' => 'orders@oillube.com',
                'phone' => '555-0102',
                'address' => '456 Commerce St, City',
                'credit_limit' => 25000.00,
                'payment_terms' => 15,
            ],
            [
                'name' => 'Tire World Wholesale',
                'contact_person' => 'Mike Johnson',
                'email' => 'wholesale@tireworld.com',
                'phone' => '555-0103',
                'address' => '789 Highway Blvd, City',
                'credit_limit' => 75000.00,
                'payment_terms' => 45,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create sample products
        $products = [
            // Engine Oil & Lubricants
            [
                'name' => '10W-30 Motor Oil',
                'code' => 'OIL-10W30-5Q',
                'barcode' => '1234567890123',
                'description' => '5 Quart 10W-30 Conventional Motor Oil',
                'category' => 'Engine Oil',
                'unit' => 'quart',
                'cost_price' => 18.50,
                'selling_price' => 24.99,
                'current_stock' => 45,
                'minimum_stock' => 10,
                'maximum_stock' => 100,
                'location' => 'A1-01',
            ],
            [
                'name' => '5W-20 Synthetic Oil',
                'code' => 'OIL-5W20-5Q-SYN',
                'barcode' => '1234567890124',
                'description' => '5 Quart 5W-20 Full Synthetic Motor Oil',
                'category' => 'Engine Oil',
                'unit' => 'quart',
                'cost_price' => 28.75,
                'selling_price' => 39.99,
                'current_stock' => 32,
                'minimum_stock' => 8,
                'maximum_stock' => 80,
                'location' => 'A1-02',
            ],
            [
                'name' => 'Oil Filter - Standard',
                'code' => 'FILT-OIL-STD',
                'barcode' => '1234567890125',
                'description' => 'Standard Oil Filter for Most Vehicles',
                'category' => 'Filters',
                'unit' => 'piece',
                'cost_price' => 4.25,
                'selling_price' => 8.99,
                'current_stock' => 85,
                'minimum_stock' => 25,
                'maximum_stock' => 200,
                'location' => 'B2-01',
            ],

            // Brake Parts & Fluids
            [
                'name' => 'Brake Pads - Front',
                'code' => 'BRAKE-PAD-FRONT',
                'barcode' => '1234567890126',
                'description' => 'Front Brake Pads - Premium Quality',
                'category' => 'Brake Parts',
                'unit' => 'set',
                'cost_price' => 32.50,
                'selling_price' => 54.99,
                'current_stock' => 24,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'location' => 'C1-01',
            ],
            [
                'name' => 'DOT 3 Brake Fluid',
                'code' => 'BRAKE-FLUID-DOT3',
                'barcode' => '1234567890127',
                'description' => 'DOT 3 Brake Fluid - 32oz Bottle',
                'category' => 'Brake Fluid',
                'unit' => 'bottle',
                'cost_price' => 3.75,
                'selling_price' => 7.49,
                'current_stock' => 56,
                'minimum_stock' => 15,
                'maximum_stock' => 120,
                'location' => 'A2-03',
            ],

            // Transmission Fluids
            [
                'name' => 'ATF Dexron VI',
                'code' => 'TRANS-ATF-D6',
                'barcode' => '1234567890128',
                'description' => 'Automatic Transmission Fluid Dexron VI',
                'category' => 'Transmission Fluid',
                'unit' => 'quart',
                'cost_price' => 6.50,
                'selling_price' => 11.99,
                'current_stock' => 38,
                'minimum_stock' => 12,
                'maximum_stock' => 80,
                'location' => 'A2-01',
            ],

            // Air Conditioning
            [
                'name' => 'R134a Refrigerant',
                'code' => 'AC-R134A-12OZ',
                'barcode' => '1234567890129',
                'description' => 'R134a A/C Refrigerant - 12oz Can',
                'category' => 'A/C Parts',
                'unit' => 'can',
                'cost_price' => 12.25,
                'selling_price' => 19.99,
                'current_stock' => 28,
                'minimum_stock' => 8,
                'maximum_stock' => 60,
                'location' => 'D1-01',
            ],
            [
                'name' => 'Cabin Air Filter',
                'code' => 'FILT-CABIN-STD',
                'barcode' => '1234567890130',
                'description' => 'Standard Cabin Air Filter',
                'category' => 'Filters',
                'unit' => 'piece',
                'cost_price' => 8.75,
                'selling_price' => 16.99,
                'current_stock' => 42,
                'minimum_stock' => 10,
                'maximum_stock' => 100,
                'location' => 'B2-02',
            ],

            // Batteries
            [
                'name' => 'Car Battery 12V 650CCA',
                'code' => 'BATT-12V-650',
                'barcode' => '1234567890131',
                'description' => '12V Car Battery 650 Cold Cranking Amps',
                'category' => 'Battery',
                'unit' => 'piece',
                'cost_price' => 85.00,
                'selling_price' => 129.99,
                'current_stock' => 15,
                'minimum_stock' => 3,
                'maximum_stock' => 30,
                'location' => 'E1-01',
            ],

            // Low Stock Items (for testing alerts)
            [
                'name' => 'Windshield Wiper Blades',
                'code' => 'WIPER-BLADE-24',
                'barcode' => '1234567890132',
                'description' => '24 inch Windshield Wiper Blade',
                'category' => 'Accessories',
                'unit' => 'piece',
                'cost_price' => 12.50,
                'selling_price' => 22.99,
                'current_stock' => 2, // Below minimum
                'minimum_stock' => 5,
                'maximum_stock' => 40,
                'location' => 'F1-01',
            ],
            [
                'name' => 'Spark Plugs - Platinum',
                'code' => 'SPARK-PLAT-4PK',
                'barcode' => '1234567890133',
                'description' => 'Platinum Spark Plugs - 4 Pack',
                'category' => 'Engine Parts',
                'unit' => 'pack',
                'cost_price' => 16.75,
                'selling_price' => 28.99,
                'current_stock' => 1, // Low stock
                'minimum_stock' => 8,
                'maximum_stock' => 50,
                'location' => 'B1-01',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
