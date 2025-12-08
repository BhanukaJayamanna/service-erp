<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\JobCard;
use App\Models\Employee;
use App\Models\Attendance;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Test Customers
        $customers = [
            [
                'name' => 'Kasun Perera',
                'email' => 'kasun@gmail.com',
                'phone' => '0712345678',
                'address' => '123 Main Street, Colombo 07',
                'date_of_birth' => '1985-05-15',
                'gender' => 'male',
                'id_number' => '851234567V',
                'status' => 'active'
            ],
            [
                'name' => 'Sunil Fernando - ABC Transport',
                'email' => 'sunil@abctransport.lk',
                'phone' => '0771234567',
                'address' => '456 Business Ave, Kandy',
                'date_of_birth' => '1980-03-20',
                'gender' => 'male',
                'id_number' => '801234568V',
                'status' => 'active'
            ],
            [
                'name' => 'Priya Wickramasinghe',
                'email' => 'priya@example.com',
                'phone' => '0759876543',
                'address' => '789 Lake Road, Galle',
                'date_of_birth' => '1990-12-10',
                'gender' => 'female',
                'id_number' => '901234569V',
                'status' => 'active'
            ]
        ];

        foreach ($customers as $customerData) {
            Customer::create($customerData);
        }

        // Create Test Products
        $products = [
            [
                'name' => 'Engine Oil 5W-30',
                'code' => 'EO-5W30-001',
                'barcode' => '1234567890123',
                'category' => 'Lubricants',
                'description' => 'High quality synthetic engine oil',
                'unit' => 'Litre',
                'cost_price' => 1200.00,
                'selling_price' => 1800.00,
                'current_stock' => 50,
                'minimum_stock' => 10,
                'maximum_stock' => 100,
                'location' => 'A1-B2',
                'status' => 'active'
            ],
            [
                'name' => 'Brake Pads - Toyota',
                'code' => 'BP-TOY-001',
                'barcode' => '1234567890124',
                'category' => 'Brake System',
                'description' => 'High performance brake pads for Toyota vehicles',
                'unit' => 'Set',
                'cost_price' => 3500.00,
                'selling_price' => 5000.00,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'location' => 'B3-C1',
                'status' => 'active'
            ],
            [
                'name' => 'Car Battery 60Ah',
                'code' => 'BAT-60AH-001',
                'barcode' => '1234567890125',
                'category' => 'Electrical',
                'description' => 'Maintenance free car battery',
                'unit' => 'Unit',
                'cost_price' => 8000.00,
                'selling_price' => 12000.00,
                'current_stock' => 15,
                'minimum_stock' => 3,
                'maximum_stock' => 30,
                'location' => 'D1-A2',
                'status' => 'active'
            ]
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // Create Test Suppliers
        $suppliers = [
            [
                'name' => 'Lanka Auto Parts Ltd',
                'contact_person' => 'Nimal Silva',
                'email' => 'nimal@lankauto.lk',
                'phone' => '0112345678',
                'address' => '789 Industrial Road, Colombo 15',
                'tax_number' => 'VAT123456789',
                'credit_limit' => 500000.00,
                'payment_terms' => 30, // days
                'status' => 'active'
            ],
            [
                'name' => 'Ceylon Lubricants Co',
                'contact_person' => 'Ravi Gunasekara',
                'email' => 'ravi@ceylonlub.lk',
                'phone' => '0112987654',
                'address' => '321 Export Processing Zone, Katunayake',
                'tax_number' => 'VAT987654321',
                'credit_limit' => 750000.00,
                'payment_terms' => 45, // days
                'status' => 'active'
            ]
        ];

        foreach ($suppliers as $supplierData) {
            Supplier::create($supplierData);
        }

        // Create Test Vehicles
        $vehicles = [
            [
                'make' => 'Toyota',
                'model' => 'Corolla',
                'year' => 2018,
                'license_plate' => 'ABC-1234',
                'vin' => '1HGCM82633A123456',
                'color' => 'White',
                'fuel_type' => 'Petrol',
                'status' => 'active'
            ],
            [
                'make' => 'Mitsubishi',
                'model' => 'Canter',
                'year' => 2015,
                'license_plate' => 'XYZ-5678',
                'vin' => '2HGCM82633B654321',
                'color' => 'Blue',
                'fuel_type' => 'Diesel',
                'status' => 'active'
            ],
            [
                'make' => 'Honda',
                'model' => 'Civic',
                'year' => 2020,
                'license_plate' => 'DEF-9012',
                'vin' => '3HGCM82633C789456',
                'color' => 'Black',
                'fuel_type' => 'Petrol',
                'status' => 'active'
            ]
        ];

        foreach ($vehicles as $vehicleData) {
            $vehicle = Vehicle::create($vehicleData);
            
            // Attach vehicles to customers
            if ($vehicle->id <= 3) {
                $customerId = ($vehicle->id <= 2) ? $vehicle->id : 3;
                $vehicle->customers()->attach($customerId, [
                    'purchase_date' => now()->subMonths(12),
                    'mileage' => 50000 + ($vehicle->id * 10000),
                    'last_service_date' => now()->subMonths(3),
                    'next_service_date' => now()->addMonths(3),
                    'notes' => 'Regular maintenance customer'
                ]);
            }
        }

        echo "Test data seeded successfully!\n";
        echo "Created: " . count($customers) . " customers, " . count($products) . " products, " . count($suppliers) . " suppliers, " . count($vehicles) . " vehicles\n";
    }
}