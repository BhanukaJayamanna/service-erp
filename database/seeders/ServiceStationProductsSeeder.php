<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Supplier;

class ServiceStationProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create suppliers first
        $suppliers = [
            [
                'name' => 'Ceylon Petroleum Corporation (CPC)',
                'contact_person' => 'Sales Manager',
                'email' => 'sales@ceypetco.gov.lk',
                'phone' => '011-2345678',
                'address' => 'No. 609, Dr. Danister De Silva Mawatha, Colombo 09',
                'status' => 'active'
            ],
            [
                'name' => 'Lanka IOC PLC',
                'contact_person' => 'Supply Manager',
                'email' => 'supply@lankaioc.com',
                'phone' => '011-7654321',
                'address' => 'No. 50-52, Havelock Road, Colombo 05',
                'status' => 'active'
            ],
            [
                'name' => 'Mobil Lanka',
                'contact_person' => 'Distribution Manager',
                'email' => 'distribution@mobil.lk',
                'phone' => '011-9876543',
                'address' => 'No. 186, Vauxhall Street, Colombo 02',
                'status' => 'active'
            ],
            [
                'name' => 'Auto Parts Lanka',
                'contact_person' => 'Procurement Head',
                'email' => 'procurement@autoparts.lk',
                'phone' => '011-1357924',
                'address' => 'No. 123, Galle Road, Dehiwala',
                'status' => 'active'
            ],
            [
                'name' => 'Singer Auto Parts',
                'contact_person' => 'Sales Executive',
                'email' => 'auto@singer.lk',
                'phone' => '011-2468135',
                'address' => 'No. 786, Colombo Road, Kandy',
                'status' => 'active'
            ]
        ];

        foreach ($suppliers as $supplierData) {
            Supplier::firstOrCreate(['name' => $supplierData['name']], $supplierData);
        }

        $cpcSupplier = Supplier::where('name', 'Ceylon Petroleum Corporation (CPC)')->first();
        $iocSupplier = Supplier::where('name', 'Lanka IOC PLC')->first();
        $mobilSupplier = Supplier::where('name', 'Mobil Lanka')->first();
        $autoPartsSupplier = Supplier::where('name', 'Auto Parts Lanka')->first();
        $singerSupplier = Supplier::where('name', 'Singer Auto Parts')->first();

        // Comprehensive product list for service station
        $products = [
            // FUELS & LUBRICANTS
            [
                'name' => 'Petrol 92 Octane',
                'code' => 'FUEL001',
                'description' => 'Regular unleaded petrol 92 octane',
                'category' => 'Fuel',
                'unit' => 'Liters',
                'cost_price' => 365.00,
                'selling_price' => 380.00,
                'current_stock' => 5000,
                'minimum_stock' => 1000,
                'maximum_stock' => 10000,
                'supplier_id' => $cpcSupplier->id,
                'location' => 'Fuel Tank 1'
            ],
            [
                'name' => 'Petrol 95 Octane',
                'code' => 'FUEL002',
                'description' => 'Premium unleaded petrol 95 octane',
                'category' => 'Fuel',
                'unit' => 'Liters',
                'cost_price' => 385.00,
                'selling_price' => 400.00,
                'current_stock' => 3000,
                'minimum_stock' => 500,
                'maximum_stock' => 8000,
                'supplier_id' => $iocSupplier->id,
                'location' => 'Fuel Tank 2'
            ],
            [
                'name' => 'Auto Diesel',
                'code' => 'FUEL003',
                'description' => 'Automotive diesel fuel',
                'category' => 'Fuel',
                'unit' => 'Liters',
                'cost_price' => 350.00,
                'selling_price' => 365.00,
                'current_stock' => 8000,
                'minimum_stock' => 1500,
                'maximum_stock' => 15000,
                'supplier_id' => $cpcSupplier->id,
                'location' => 'Fuel Tank 3'
            ],
            [
                'name' => 'Super Diesel',
                'code' => 'FUEL004',
                'description' => 'Premium diesel with additives',
                'category' => 'Fuel',
                'unit' => 'Liters',
                'cost_price' => 370.00,
                'selling_price' => 385.00,
                'current_stock' => 2000,
                'minimum_stock' => 300,
                'maximum_stock' => 5000,
                'supplier_id' => $mobilSupplier->id,
                'location' => 'Fuel Tank 4'
            ],

            // ENGINE OILS
            [
                'name' => 'Mobil 1 5W-30 Full Synthetic',
                'code' => 'OIL001',
                'description' => 'Premium full synthetic motor oil',
                'category' => 'Engine Oil',
                'unit' => 'Liters',
                'cost_price' => 3500.00,
                'selling_price' => 4200.00,
                'current_stock' => 50,
                'minimum_stock' => 10,
                'maximum_stock' => 100,
                'supplier_id' => $mobilSupplier->id,
                'location' => 'Shelf A1'
            ],
            [
                'name' => 'Castrol GTX 20W-50',
                'code' => 'OIL002',
                'description' => 'Conventional motor oil for older engines',
                'category' => 'Engine Oil',
                'unit' => 'Liters',
                'cost_price' => 1800.00,
                'selling_price' => 2200.00,
                'current_stock' => 75,
                'minimum_stock' => 15,
                'maximum_stock' => 150,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf A2'
            ],
            [
                'name' => 'Shell Helix Ultra 5W-40',
                'code' => 'OIL003',
                'description' => 'Synthetic motor oil for performance engines',
                'category' => 'Engine Oil',
                'unit' => 'Liters',
                'cost_price' => 3200.00,
                'selling_price' => 3800.00,
                'current_stock' => 40,
                'minimum_stock' => 8,
                'maximum_stock' => 80,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf A3'
            ],
            [
                'name' => 'Valvoline MaxLife 10W-40',
                'code' => 'OIL004',
                'description' => 'High mileage motor oil',
                'category' => 'Engine Oil',
                'unit' => 'Liters',
                'cost_price' => 2500.00,
                'selling_price' => 3000.00,
                'current_stock' => 60,
                'minimum_stock' => 12,
                'maximum_stock' => 120,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf A4'
            ],
            [
                'name' => 'Diesel Engine Oil 15W-40',
                'code' => 'OIL005',
                'description' => 'Heavy duty diesel engine oil',
                'category' => 'Engine Oil',
                'unit' => 'Liters',
                'cost_price' => 2200.00,
                'selling_price' => 2700.00,
                'current_stock' => 45,
                'minimum_stock' => 10,
                'maximum_stock' => 90,
                'supplier_id' => $cpcSupplier->id,
                'location' => 'Shelf A5'
            ],

            // TRANSMISSION & GEAR OILS
            [
                'name' => 'ATF Dexron VI',
                'code' => 'TRANS001',
                'description' => 'Automatic transmission fluid',
                'category' => 'Transmission Oil',
                'unit' => 'Liters',
                'cost_price' => 1500.00,
                'selling_price' => 1900.00,
                'current_stock' => 30,
                'minimum_stock' => 6,
                'maximum_stock' => 60,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf B1'
            ],
            [
                'name' => 'Manual Transmission Oil 75W-90',
                'code' => 'TRANS002',
                'description' => 'Gear oil for manual transmissions',
                'category' => 'Transmission Oil',
                'unit' => 'Liters',
                'cost_price' => 1200.00,
                'selling_price' => 1550.00,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'supplier_id' => $mobilSupplier->id,
                'location' => 'Shelf B2'
            ],
            [
                'name' => 'Differential Oil 80W-90',
                'code' => 'GEAR001',
                'description' => 'Heavy duty gear oil for differentials',
                'category' => 'Gear Oil',
                'unit' => 'Liters',
                'cost_price' => 1300.00,
                'selling_price' => 1650.00,
                'current_stock' => 20,
                'minimum_stock' => 4,
                'maximum_stock' => 40,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf B3'
            ],

            // FILTERS
            [
                'name' => 'Engine Oil Filter - Toyota',
                'code' => 'FILTER001',
                'description' => 'Oil filter for Toyota vehicles',
                'category' => 'Filter',
                'unit' => 'Pieces',
                'cost_price' => 450.00,
                'selling_price' => 650.00,
                'current_stock' => 100,
                'minimum_stock' => 20,
                'maximum_stock' => 200,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf C1'
            ],
            [
                'name' => 'Engine Oil Filter - Honda',
                'code' => 'FILTER002',
                'description' => 'Oil filter for Honda vehicles',
                'category' => 'Filter',
                'unit' => 'Pieces',
                'cost_price' => 420.00,
                'selling_price' => 600.00,
                'current_stock' => 80,
                'minimum_stock' => 15,
                'maximum_stock' => 160,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf C1'
            ],
            [
                'name' => 'Engine Oil Filter - Nissan',
                'code' => 'FILTER003',
                'description' => 'Oil filter for Nissan vehicles',
                'category' => 'Filter',
                'unit' => 'Pieces',
                'cost_price' => 480.00,
                'selling_price' => 680.00,
                'current_stock' => 90,
                'minimum_stock' => 18,
                'maximum_stock' => 180,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf C2'
            ],
            [
                'name' => 'Air Filter - Universal',
                'code' => 'FILTER004',
                'description' => 'Universal air filter for cars',
                'category' => 'Filter',
                'unit' => 'Pieces',
                'cost_price' => 800.00,
                'selling_price' => 1200.00,
                'current_stock' => 60,
                'minimum_stock' => 12,
                'maximum_stock' => 120,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf C3'
            ],
            [
                'name' => 'Fuel Filter - Diesel',
                'code' => 'FILTER005',
                'description' => 'Fuel filter for diesel engines',
                'category' => 'Filter',
                'unit' => 'Pieces',
                'cost_price' => 650.00,
                'selling_price' => 950.00,
                'current_stock' => 50,
                'minimum_stock' => 10,
                'maximum_stock' => 100,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf C4'
            ],

            // BRAKE FLUIDS & COOLANTS
            [
                'name' => 'Brake Fluid DOT 4',
                'code' => 'BRAKE001',
                'description' => 'DOT 4 brake fluid',
                'category' => 'Brake Fluid',
                'unit' => 'Liters',
                'cost_price' => 850.00,
                'selling_price' => 1200.00,
                'current_stock' => 35,
                'minimum_stock' => 7,
                'maximum_stock' => 70,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf D1'
            ],
            [
                'name' => 'Power Steering Fluid',
                'code' => 'POWER001',
                'description' => 'Hydraulic power steering fluid',
                'category' => 'Power Steering Fluid',
                'unit' => 'Liters',
                'cost_price' => 750.00,
                'selling_price' => 1100.00,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'supplier_id' => $mobilSupplier->id,
                'location' => 'Shelf D2'
            ],
            [
                'name' => 'Engine Coolant - Green',
                'code' => 'COOL001',
                'description' => 'Green ethylene glycol coolant',
                'category' => 'Coolant',
                'unit' => 'Liters',
                'cost_price' => 650.00,
                'selling_price' => 950.00,
                'current_stock' => 40,
                'minimum_stock' => 8,
                'maximum_stock' => 80,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf D3'
            ],
            [
                'name' => 'Engine Coolant - Red',
                'code' => 'COOL002',
                'description' => 'Red OAT coolant for modern engines',
                'category' => 'Coolant',
                'unit' => 'Liters',
                'cost_price' => 750.00,
                'selling_price' => 1100.00,
                'current_stock' => 30,
                'minimum_stock' => 6,
                'maximum_stock' => 60,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf D4'
            ],

            // TIRES
            [
                'name' => 'Car Tire 185/65R15',
                'code' => 'TIRE001',
                'description' => 'Passenger car tire 185/65R15',
                'category' => 'Tire',
                'unit' => 'Pieces',
                'cost_price' => 8500.00,
                'selling_price' => 12000.00,
                'current_stock' => 30,
                'minimum_stock' => 5,
                'maximum_stock' => 60,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Tire Storage 1'
            ],
            [
                'name' => 'Car Tire 195/65R15',
                'code' => 'TIRE002',
                'description' => 'Passenger car tire 195/65R15',
                'category' => 'Tire',
                'unit' => 'Pieces',
                'cost_price' => 9200.00,
                'selling_price' => 13000.00,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Tire Storage 1'
            ],
            [
                'name' => 'SUV Tire 225/65R17',
                'code' => 'TIRE003',
                'description' => 'SUV tire 225/65R17',
                'category' => 'Tire',
                'unit' => 'Pieces',
                'cost_price' => 15000.00,
                'selling_price' => 20000.00,
                'current_stock' => 20,
                'minimum_stock' => 3,
                'maximum_stock' => 40,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Tire Storage 2'
            ],
            [
                'name' => 'Motorcycle Tire 100/90-17',
                'code' => 'TIRE004',
                'description' => 'Motorcycle rear tire 100/90-17',
                'category' => 'Tire',
                'unit' => 'Pieces',
                'cost_price' => 3500.00,
                'selling_price' => 5000.00,
                'current_stock' => 15,
                'minimum_stock' => 3,
                'maximum_stock' => 30,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Tire Storage 3'
            ],
            [
                'name' => 'Motorcycle Tire 90/90-17',
                'code' => 'TIRE005',
                'description' => 'Motorcycle front tire 90/90-17',
                'category' => 'Tire',
                'unit' => 'Pieces',
                'cost_price' => 3200.00,
                'selling_price' => 4500.00,
                'current_stock' => 18,
                'minimum_stock' => 3,
                'maximum_stock' => 35,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Tire Storage 3'
            ],

            // BATTERIES
            [
                'name' => 'Car Battery 12V 60Ah',
                'code' => 'BAT001',
                'description' => '12V 60Ah car battery',
                'category' => 'Battery',
                'unit' => 'Pieces',
                'cost_price' => 8500.00,
                'selling_price' => 12000.00,
                'current_stock' => 15,
                'minimum_stock' => 3,
                'maximum_stock' => 30,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Battery Section'
            ],
            [
                'name' => 'Car Battery 12V 75Ah',
                'code' => 'BAT002',
                'description' => '12V 75Ah car battery',
                'category' => 'Battery',
                'unit' => 'Pieces',
                'cost_price' => 11000.00,
                'selling_price' => 15000.00,
                'current_stock' => 12,
                'minimum_stock' => 2,
                'maximum_stock' => 24,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Battery Section'
            ],
            [
                'name' => 'Motorcycle Battery 12V 9Ah',
                'code' => 'BAT003',
                'description' => '12V 9Ah motorcycle battery',
                'category' => 'Battery',
                'unit' => 'Pieces',
                'cost_price' => 2800.00,
                'selling_price' => 4000.00,
                'current_stock' => 20,
                'minimum_stock' => 4,
                'maximum_stock' => 40,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Battery Section'
            ],

            // SPARK PLUGS
            [
                'name' => 'Spark Plug - NGK Standard',
                'code' => 'SPARK001',
                'description' => 'NGK standard spark plug',
                'category' => 'Spark Plug',
                'unit' => 'Pieces',
                'cost_price' => 450.00,
                'selling_price' => 650.00,
                'current_stock' => 80,
                'minimum_stock' => 15,
                'maximum_stock' => 160,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf E1'
            ],
            [
                'name' => 'Spark Plug - NGK Iridium',
                'code' => 'SPARK002',
                'description' => 'NGK iridium spark plug',
                'category' => 'Spark Plug',
                'unit' => 'Pieces',
                'cost_price' => 1200.00,
                'selling_price' => 1800.00,
                'current_stock' => 40,
                'minimum_stock' => 8,
                'maximum_stock' => 80,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf E1'
            ],
            [
                'name' => 'Spark Plug - Motorcycle',
                'code' => 'SPARK003',
                'description' => 'Motorcycle spark plug',
                'category' => 'Spark Plug',
                'unit' => 'Pieces',
                'cost_price' => 350.00,
                'selling_price' => 500.00,
                'current_stock' => 60,
                'minimum_stock' => 12,
                'maximum_stock' => 120,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf E2'
            ],

            // BRAKE PADS
            [
                'name' => 'Brake Pads - Toyota Corolla',
                'code' => 'BRAKE002',
                'description' => 'Front brake pads for Toyota Corolla',
                'category' => 'Brake Parts',
                'unit' => 'Set',
                'cost_price' => 3500.00,
                'selling_price' => 5000.00,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf F1'
            ],
            [
                'name' => 'Brake Pads - Honda Civic',
                'code' => 'BRAKE003',
                'description' => 'Front brake pads for Honda Civic',
                'category' => 'Brake Parts',
                'unit' => 'Set',
                'cost_price' => 3200.00,
                'selling_price' => 4500.00,
                'current_stock' => 20,
                'minimum_stock' => 4,
                'maximum_stock' => 40,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf F1'
            ],
            [
                'name' => 'Brake Pads - Universal',
                'code' => 'BRAKE004',
                'description' => 'Universal brake pads',
                'category' => 'Brake Parts',
                'unit' => 'Set',
                'cost_price' => 2800.00,
                'selling_price' => 4000.00,
                'current_stock' => 30,
                'minimum_stock' => 6,
                'maximum_stock' => 60,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf F2'
            ],

            // ADDITIVES & CHEMICALS
            [
                'name' => 'Engine Flush',
                'code' => 'ADD001',
                'description' => 'Engine flush additive',
                'category' => 'Additive',
                'unit' => 'Bottles',
                'cost_price' => 850.00,
                'selling_price' => 1200.00,
                'current_stock' => 50,
                'minimum_stock' => 10,
                'maximum_stock' => 100,
                'supplier_id' => $mobilSupplier->id,
                'location' => 'Shelf G1'
            ],
            [
                'name' => 'Fuel Injector Cleaner',
                'code' => 'ADD002',
                'description' => 'Fuel system cleaner',
                'category' => 'Additive',
                'unit' => 'Bottles',
                'cost_price' => 950.00,
                'selling_price' => 1400.00,
                'current_stock' => 35,
                'minimum_stock' => 7,
                'maximum_stock' => 70,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf G1'
            ],
            [
                'name' => 'Radiator Coolant Flush',
                'code' => 'ADD003',
                'description' => 'Radiator cleaning flush',
                'category' => 'Additive',
                'unit' => 'Bottles',
                'cost_price' => 750.00,
                'selling_price' => 1100.00,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf G2'
            ],
            [
                'name' => 'WD-40 Lubricant',
                'code' => 'LUB001',
                'description' => 'Multi-purpose lubricant spray',
                'category' => 'Lubricant',
                'unit' => 'Cans',
                'cost_price' => 650.00,
                'selling_price' => 950.00,
                'current_stock' => 40,
                'minimum_stock' => 8,
                'maximum_stock' => 80,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf G3'
            ],

            // ACCESSORIES & TOOLS
            [
                'name' => 'Car Air Freshener',
                'code' => 'ACC001',
                'description' => 'Hanging car air freshener',
                'category' => 'Accessory',
                'unit' => 'Pieces',
                'cost_price' => 150.00,
                'selling_price' => 250.00,
                'current_stock' => 100,
                'minimum_stock' => 20,
                'maximum_stock' => 200,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Counter Display'
            ],
            [
                'name' => 'Windshield Washer Fluid',
                'code' => 'WASH001',
                'description' => 'Windshield washer fluid',
                'category' => 'Car Care',
                'unit' => 'Liters',
                'cost_price' => 350.00,
                'selling_price' => 500.00,
                'current_stock' => 45,
                'minimum_stock' => 10,
                'maximum_stock' => 90,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Shelf H1'
            ],
            [
                'name' => 'Car Wax',
                'code' => 'WAX001',
                'description' => 'Premium car wax',
                'category' => 'Car Care',
                'unit' => 'Bottles',
                'cost_price' => 1200.00,
                'selling_price' => 1800.00,
                'current_stock' => 20,
                'minimum_stock' => 4,
                'maximum_stock' => 40,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Shelf H2'
            ],
            [
                'name' => 'Tire Pressure Gauge',
                'code' => 'TOOL001',
                'description' => 'Digital tire pressure gauge',
                'category' => 'Tool',
                'unit' => 'Pieces',
                'cost_price' => 850.00,
                'selling_price' => 1200.00,
                'current_stock' => 15,
                'minimum_stock' => 3,
                'maximum_stock' => 30,
                'supplier_id' => $autoPartsSupplier->id,
                'location' => 'Tool Cabinet'
            ],
            [
                'name' => 'Jumper Cables',
                'code' => 'TOOL002',
                'description' => 'Heavy duty jumper cables',
                'category' => 'Tool',
                'unit' => 'Pieces',
                'cost_price' => 2500.00,
                'selling_price' => 3500.00,
                'current_stock' => 12,
                'minimum_stock' => 2,
                'maximum_stock' => 24,
                'supplier_id' => $singerSupplier->id,
                'location' => 'Tool Cabinet'
            ]
        ];

        foreach ($products as $index => $productData) {
            if (!Product::where('code', $productData['code'])->exists()) {
                $product = Product::create($productData);
                $this->command->info("Created product: {$product->name} ({$product->code}) - Stock: {$product->current_stock}");
            } else {
                $this->command->info("Skipping {$productData['name']} - already exists");
            }
        }

        $this->command->info("Successfully seeded service station products!");
        $this->command->info("Total categories: " . Product::distinct('category')->count('category'));
        $this->command->info("Total products: " . Product::count());
        $this->command->info("Total stock value: Rs. " . number_format(Product::sum(\DB::raw('current_stock * cost_price')), 2));
    }
}