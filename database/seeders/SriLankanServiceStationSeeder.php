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
use App\Models\EmployeeCategory;
use App\Models\ServiceType;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SriLankanServiceStationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear all existing data
        $this->clearAllData();

        // Create realistic Sri Lankan service station data
        $this->createSuppliers();
        $this->createProducts();
        $this->createCustomers();
        $this->createVehicles();
        $this->createEmployees();
        $this->createServiceTypes();
        $this->createJobCards();
        $this->createPurchaseOrders();

        $this->command->info('Sri Lankan Service Station data seeded successfully!');
    }

    private function clearAllData()
    {
        // Clear data in reverse order of dependencies
        DB::table('pos_sale_items')->delete();
        DB::table('pos_sales')->delete();
        DB::table('pos_shifts')->delete();
        DB::table('pos_cash_drawers')->delete();
        DB::table('pos_discounts')->delete();

        DB::table('sms_logs')->delete();
        DB::table('attendance_logs')->delete();
        DB::table('attendances')->delete();
        DB::table('payrolls')->delete();

        DB::table('job_card_materials')->delete();
        DB::table('job_card_items')->delete();
        DB::table('invoices')->delete();
        DB::table('job_cards')->delete();

        DB::table('purchase_order_items')->delete();
        DB::table('purchase_orders')->delete();

        DB::table('stock_movements')->delete();
        DB::table('barcode_scans')->delete();

        DB::table('customer_vehicles')->delete();
        DB::table('vehicle_material_compatibility')->delete();

        DB::table('approval_steps')->delete();
        DB::table('approval_workflows')->delete();

        // Clear main tables
        Customer::query()->delete();
        Vehicle::query()->delete();
        Product::query()->delete();
        Supplier::query()->delete();
        Employee::query()->delete();
        EmployeeCategory::query()->delete();
        ServiceType::query()->delete();

        $this->command->info('All existing data cleared!');
    }

    private function createSuppliers()
    {
        $suppliers = [
            [
                'name' => 'Lanka Auto Parts (Pvt) Ltd',
                'contact_person' => 'Rohan Fernando',
                'email' => 'rohan@lankaautoparts.lk',
                'phone' => '+94 11 234 5678',
                'address' => 'No. 123, Galle Road, Colombo 03, Sri Lanka',
                'tax_number' => 'VAT123456789SL',
                'credit_limit' => 2500000.00,
                'payment_terms' => 30,
                'status' => 'active'
            ],
            [
                'name' => 'Ceylon Lubricants Corporation',
                'contact_person' => 'Priya Gunawardena',
                'email' => 'priya@ceylonlubricants.lk',
                'phone' => '+94 11 345 6789',
                'address' => 'No. 456, Negombo Road, Wattala, Sri Lanka',
                'tax_number' => 'VAT987654321SL',
                'credit_limit' => 5000000.00,
                'payment_terms' => 45,
                'status' => 'active'
            ],
            [
                'name' => 'Sri Lanka Tyres & Accessories',
                'contact_person' => 'Nimal Perera',
                'email' => 'nimal@srilankatyres.lk',
                'phone' => '+94 11 456 7890',
                'address' => 'No. 789, Kandy Road, Kadawatha, Sri Lanka',
                'tax_number' => 'VAT456789123SL',
                'credit_limit' => 1500000.00,
                'payment_terms' => 21,
                'status' => 'active'
            ],
            [
                'name' => 'AutoCare Sri Lanka',
                'contact_person' => 'Kamal Silva',
                'email' => 'kamal@autocare.lk',
                'phone' => '+94 11 567 8901',
                'address' => 'No. 321, Colombo - Kandy Road, Kiribathgoda, Sri Lanka',
                'tax_number' => 'VAT789123456SL',
                'credit_limit' => 3000000.00,
                'payment_terms' => 30,
                'status' => 'active'
            ],
            [
                'name' => 'Island Batteries Ltd',
                'contact_person' => 'Saman Jayawardena',
                'email' => 'saman@islandbatteries.lk',
                'phone' => '+94 11 678 9012',
                'address' => 'No. 654, Export Processing Zone, Biyagama, Sri Lanka',
                'tax_number' => 'VAT321654987SL',
                'credit_limit' => 2000000.00,
                'payment_terms' => 28,
                'status' => 'active'
            ]
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        $this->command->info('Created ' . count($suppliers) . ' suppliers');
    }

    private function createProducts()
    {
        // Get the actual supplier IDs
        $suppliers = Supplier::all()->pluck('id', 'name');

        $products = [
            // Engine Oils & Lubricants
            [
                'name' => 'Castrol GTX 10W-30 Mineral Oil',
                'code' => 'OIL-CASTROL-10W30',
                'barcode' => '643202100001',
                'supplier_id' => $suppliers['Ceylon Lubricants Corporation'] ?? 1,
                'category' => 'Engine Oil',
                'description' => 'Castrol GTX 10W-30 Mineral Engine Oil - 4L',
                'unit' => 'Litre',
                'cost_price' => 2850.00,
                'selling_price' => 4200.00,
                'current_stock' => 45,
                'minimum_stock' => 10,
                'maximum_stock' => 100,
                'location' => 'A1-01',
                'status' => 'active'
            ],
            [
                'name' => 'Shell Helix Ultra 5W-30 Synthetic',
                'code' => 'OIL-SHELL-5W30',
                'barcode' => '643202100002',
                'supplier_id' => $suppliers['Ceylon Lubricants Corporation'] ?? 1,
                'category' => 'Engine Oil',
                'description' => 'Shell Helix Ultra 5W-30 Fully Synthetic Engine Oil - 4L',
                'unit' => 'Litre',
                'cost_price' => 4850.00,
                'selling_price' => 7200.00,
                'current_stock' => 32,
                'minimum_stock' => 8,
                'maximum_stock' => 80,
                'location' => 'A1-02',
                'status' => 'active'
            ],
            [
                'name' => 'Petronas Syntium 5000 5W-40',
                'code' => 'OIL-PETRONAS-5W40',
                'barcode' => '643202100003',
                'supplier_id' => $suppliers['Ceylon Lubricants Corporation'] ?? 1,
                'category' => 'Engine Oil',
                'description' => 'Petronas Syntium 5000 5W-40 Synthetic Engine Oil - 4L',
                'unit' => 'Litre',
                'cost_price' => 3950.00,
                'selling_price' => 5800.00,
                'current_stock' => 28,
                'minimum_stock' => 6,
                'maximum_stock' => 60,
                'location' => 'A1-03',
                'status' => 'active'
            ],

            // Filters
            [
                'name' => 'Mann Oil Filter - Toyota',
                'code' => 'FILTER-OIL-MANN-TOY',
                'barcode' => '643202200001',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Filters',
                'description' => 'Mann Oil Filter suitable for Toyota vehicles',
                'unit' => 'Piece',
                'cost_price' => 850.00,
                'selling_price' => 1250.00,
                'current_stock' => 75,
                'minimum_stock' => 20,
                'maximum_stock' => 150,
                'location' => 'B1-01',
                'status' => 'active'
            ],
            [
                'name' => 'Bosch Air Filter - Universal',
                'code' => 'FILTER-AIR-BOSCH-UNI',
                'barcode' => '643202200002',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Filters',
                'description' => 'Bosch Air Filter - Universal fit',
                'unit' => 'Piece',
                'cost_price' => 650.00,
                'selling_price' => 950.00,
                'current_stock' => 60,
                'minimum_stock' => 15,
                'maximum_stock' => 120,
                'location' => 'B1-02',
                'status' => 'active'
            ],
            [
                'name' => 'Mahle Fuel Filter - Diesel',
                'code' => 'FILTER-FUEL-MAHLE-DIESEL',
                'barcode' => '643202200003',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Filters',
                'description' => 'Mahle Fuel Filter for Diesel engines',
                'unit' => 'Piece',
                'cost_price' => 1200.00,
                'selling_price' => 1800.00,
                'current_stock' => 40,
                'minimum_stock' => 10,
                'maximum_stock' => 80,
                'location' => 'B1-03',
                'status' => 'active'
            ],

            // Brake System
            [
                'name' => 'Brembo Brake Pads - Toyota Corolla',
                'code' => 'BRAKE-PAD-BREMBO-TOY',
                'barcode' => '643202300001',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Brake Parts',
                'description' => 'Brembo Brake Pads for Toyota Corolla Front',
                'unit' => 'Set',
                'cost_price' => 4500.00,
                'selling_price' => 6800.00,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'maximum_stock' => 50,
                'location' => 'C1-01',
                'status' => 'active'
            ],
            [
                'name' => 'ATE Brake Fluid DOT 4',
                'code' => 'BRAKE-FLUID-ATE-DOT4',
                'barcode' => '643202300002',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Brake Fluid',
                'description' => 'ATE Brake Fluid DOT 4 - 1L',
                'unit' => 'Litre',
                'cost_price' => 850.00,
                'selling_price' => 1250.00,
                'current_stock' => 35,
                'minimum_stock' => 8,
                'maximum_stock' => 70,
                'location' => 'C1-02',
                'status' => 'active'
            ],

            // Tyres
            [
                'name' => 'Michelin Pilot Sport 205/55R16',
                'code' => 'TYRE-MICHELIN-20555R16',
                'barcode' => '643202400001',
                'supplier_id' => $suppliers['Sri Lanka Tyres & Accessories'] ?? 1,
                'category' => 'Tyres',
                'description' => 'Michelin Pilot Sport 205/55R16 91V',
                'unit' => 'Piece',
                'cost_price' => 18500.00,
                'selling_price' => 27500.00,
                'current_stock' => 20,
                'minimum_stock' => 4,
                'maximum_stock' => 40,
                'location' => 'D1-01',
                'status' => 'active'
            ],
            [
                'name' => 'Bridgestone Turanza 195/65R15',
                'code' => 'TYRE-BRIDGE-19565R15',
                'barcode' => '643202400002',
                'supplier_id' => $suppliers['Sri Lanka Tyres & Accessories'] ?? 1,
                'category' => 'Tyres',
                'description' => 'Bridgestone Turanza T005 195/65R15 91H',
                'unit' => 'Piece',
                'cost_price' => 15200.00,
                'selling_price' => 22800.00,
                'current_stock' => 18,
                'minimum_stock' => 4,
                'maximum_stock' => 36,
                'location' => 'D1-02',
                'status' => 'active'
            ],
            [
                'name' => 'Continental ContiPremium 185/70R14',
                'code' => 'TYRE-CONTI-18570R14',
                'barcode' => '643202400003',
                'supplier_id' => $suppliers['Sri Lanka Tyres & Accessories'] ?? 1,
                'category' => 'Tyres',
                'description' => 'Continental ContiPremiumContact 2 185/70R14 88H',
                'unit' => 'Piece',
                'cost_price' => 12800.00,
                'selling_price' => 19200.00,
                'current_stock' => 22,
                'minimum_stock' => 4,
                'maximum_stock' => 44,
                'location' => 'D1-03',
                'status' => 'active'
            ],

            // Batteries
            [
                'name' => 'Exide Matrix 60Ah MF Battery',
                'code' => 'BAT-EXIDE-60AH-MF',
                'barcode' => '643202500001',
                'supplier_id' => $suppliers['Island Batteries Ltd'] ?? 1,
                'category' => 'Batteries',
                'description' => 'Exide Matrix 60Ah Maintenance Free Battery',
                'unit' => 'Piece',
                'cost_price' => 18500.00,
                'selling_price' => 27500.00,
                'current_stock' => 15,
                'minimum_stock' => 3,
                'maximum_stock' => 30,
                'location' => 'E1-01',
                'status' => 'active'
            ],
            [
                'name' => 'Lucas 45Ah Heavy Duty Battery',
                'code' => 'BAT-LUCAS-45AH-HD',
                'barcode' => '643202500002',
                'supplier_id' => $suppliers['Island Batteries Ltd'] ?? 1,
                'category' => 'Batteries',
                'description' => 'Lucas 45Ah Heavy Duty Battery for Commercial Vehicles',
                'unit' => 'Piece',
                'cost_price' => 15200.00,
                'selling_price' => 22800.00,
                'current_stock' => 12,
                'minimum_stock' => 3,
                'maximum_stock' => 24,
                'location' => 'E1-02',
                'status' => 'active'
            ],

            // Transmission & Gear Oil
            [
                'name' => 'Castrol Transmax Manual EP 80W-90',
                'code' => 'GEAR-CASTROL-MANUAL-80W90',
                'barcode' => '643202600001',
                'supplier_id' => $suppliers['Ceylon Lubricants Corporation'] ?? 1,
                'category' => 'Gear Oil',
                'description' => 'Castrol Transmax Manual EP 80W-90 Gear Oil - 1L',
                'unit' => 'Litre',
                'cost_price' => 650.00,
                'selling_price' => 950.00,
                'current_stock' => 30,
                'minimum_stock' => 8,
                'maximum_stock' => 60,
                'location' => 'F1-01',
                'status' => 'active'
            ],
            [
                'name' => 'Shell Spirax S4 ATF',
                'code' => 'ATF-SHELL-SPIRAX-S4',
                'barcode' => '643202600002',
                'supplier_id' => $suppliers['Ceylon Lubricants Corporation'] ?? 1,
                'category' => 'ATF',
                'description' => 'Shell Spirax S4 ATF - 1L',
                'unit' => 'Litre',
                'cost_price' => 850.00,
                'selling_price' => 1250.00,
                'current_stock' => 25,
                'minimum_stock' => 6,
                'maximum_stock' => 50,
                'location' => 'F1-02',
                'status' => 'active'
            ],

            // Cooling System
            [
                'name' => 'Prestone Coolant Concentrate',
                'code' => 'COOLANT-PRESTONE-CONC',
                'barcode' => '643202700001',
                'supplier_id' => $suppliers['AutoCare Sri Lanka'] ?? 1,
                'category' => 'Coolant',
                'description' => 'Prestone Coolant Concentrate - 1L',
                'unit' => 'Litre',
                'cost_price' => 450.00,
                'selling_price' => 650.00,
                'current_stock' => 40,
                'minimum_stock' => 10,
                'maximum_stock' => 80,
                'location' => 'G1-01',
                'status' => 'active'
            ],

            // A/C System
            [
                'name' => 'R134a Refrigerant Gas',
                'code' => 'AC-R134A-GAS',
                'barcode' => '643202800001',
                'supplier_id' => $suppliers['AutoCare Sri Lanka'] ?? 1,
                'category' => 'A/C Parts',
                'description' => 'R134a Refrigerant Gas - 340g Can',
                'unit' => 'Can',
                'cost_price' => 1200.00,
                'selling_price' => 1800.00,
                'current_stock' => 50,
                'minimum_stock' => 12,
                'maximum_stock' => 100,
                'location' => 'H1-01',
                'status' => 'active'
            ],

            // Spark Plugs & Ignition
            [
                'name' => 'NGK Spark Plugs BKR6E',
                'code' => 'SPARK-NGK-BKR6E',
                'barcode' => '643202900001',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Spark Plugs',
                'description' => 'NGK Spark Plugs BKR6E - Set of 4',
                'unit' => 'Set',
                'cost_price' => 850.00,
                'selling_price' => 1250.00,
                'current_stock' => 35,
                'minimum_stock' => 8,
                'maximum_stock' => 70,
                'location' => 'I1-01',
                'status' => 'active'
            ],

            // Belts & Hoses
            [
                'name' => 'Gates Timing Belt Kit - Toyota',
                'code' => 'BELT-GATES-TOYOTA',
                'barcode' => '643203000001',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Belts',
                'description' => 'Gates Timing Belt Kit for Toyota Corolla 1.6L',
                'unit' => 'Kit',
                'cost_price' => 4500.00,
                'selling_price' => 6800.00,
                'current_stock' => 8,
                'minimum_stock' => 2,
                'maximum_stock' => 16,
                'location' => 'J1-01',
                'status' => 'active'
            ],

            // Suspension & Steering
            [
                'name' => 'KYB Shock Absorber - Front',
                'code' => 'SHOCK-KYB-FRONT',
                'barcode' => '643203100001',
                'supplier_id' => $suppliers['Lanka Auto Parts (Pvt) Ltd'] ?? 1,
                'category' => 'Suspension',
                'description' => 'KYB Excel-G Shock Absorber Front - Toyota',
                'unit' => 'Piece',
                'cost_price' => 3200.00,
                'selling_price' => 4800.00,
                'current_stock' => 16,
                'minimum_stock' => 4,
                'maximum_stock' => 32,
                'location' => 'K1-01',
                'status' => 'active'
            ],

            // Tools & Equipment
            [
                'name' => 'KTC Oil Filter Wrench Set',
                'code' => 'TOOL-KTC-OIL-FILTER',
                'barcode' => '643203200001',
                'supplier_id' => $suppliers['AutoCare Sri Lanka'] ?? 1,
                'category' => 'Tools',
                'description' => 'KTC Oil Filter Wrench Set - 14pcs',
                'unit' => 'Set',
                'cost_price' => 2500.00,
                'selling_price' => 3800.00,
                'current_stock' => 5,
                'minimum_stock' => 1,
                'maximum_stock' => 10,
                'location' => 'L1-01',
                'status' => 'active'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Created ' . count($products) . ' products');
    }

    private function createCustomers()
    {
        $customers = [
            [
                'name' => 'Amal Perera',
                'email' => 'amal.perera@gmail.com',
                'phone' => '+94 77 123 4567',
                'address' => 'No. 45, Temple Road, Colombo 06, Sri Lanka',
                'date_of_birth' => '1985-03-15',
                'gender' => 'male',
                'id_number' => '851234567V',
                'status' => 'active'
            ],
            [
                'name' => 'Nimali Fernando',
                'email' => 'nimali.fernando@yahoo.com',
                'phone' => '+94 71 234 5678',
                'address' => 'No. 78, Lake Drive, Kandy, Sri Lanka',
                'date_of_birth' => '1990-07-22',
                'gender' => 'female',
                'id_number' => '901234568V',
                'status' => 'active'
            ],
            [
                'name' => 'Rohan Transport Services',
                'email' => 'info@rohantransport.lk',
                'phone' => '+94 11 345 6789',
                'address' => 'No. 123, Industrial Estate, Biyagama, Sri Lanka',
                'date_of_birth' => null,
                'gender' => 'male',
                'id_number' => '123456789V',
                'status' => 'active'
            ],
            [
                'name' => 'Kumari Wickramasinghe',
                'email' => 'kumari.w@gmail.com',
                'phone' => '+94 76 456 7890',
                'address' => 'No. 234, Beach Road, Galle, Sri Lanka',
                'date_of_birth' => '1988-11-30',
                'gender' => 'female',
                'id_number' => '881234569V',
                'status' => 'active'
            ],
            [
                'name' => 'Saman Tours & Travels',
                'email' => 'bookings@samantravels.lk',
                'phone' => '+94 81 567 8901',
                'address' => 'No. 567, Peradeniya Road, Kandy, Sri Lanka',
                'date_of_birth' => null,
                'gender' => 'male',
                'id_number' => '751234560V',
                'status' => 'active'
            ],
            [
                'name' => 'Dilini Jayawardena',
                'email' => 'dilini.jayawardena@hotmail.com',
                'phone' => '+94 70 678 9012',
                'address' => 'No. 89, Station Road, Anuradhapura, Sri Lanka',
                'date_of_birth' => '1992-05-18',
                'gender' => 'female',
                'id_number' => '921234561V',
                'status' => 'active'
            ],
            [
                'name' => 'Chaminda Auto Works',
                'email' => 'chaminda@autoworks.lk',
                'phone' => '+94 33 789 0123',
                'address' => 'No. 345, Main Street, Kurunegala, Sri Lanka',
                'date_of_birth' => null,
                'gender' => 'male',
                'id_number' => '801234562V',
                'status' => 'active'
            ],
            [
                'name' => 'Priyanthi Gunasekara',
                'email' => 'priyanthi.g@gmail.com',
                'phone' => '+94 75 890 1234',
                'address' => 'No. 456, Hill Street, Nuwara Eliya, Sri Lanka',
                'date_of_birth' => '1987-09-12',
                'gender' => 'female',
                'id_number' => '871234563V',
                'status' => 'active'
            ],
            [
                'name' => 'Lanka Cargo Ltd',
                'email' => 'operations@lankacargo.lk',
                'phone' => '+94 11 901 2345',
                'address' => 'No. 678, Port Road, Colombo 14, Sri Lanka',
                'date_of_birth' => null,
                'gender' => 'male',
                'id_number' => '651234564V',
                'status' => 'active'
            ],
            [
                'name' => 'Malini Ratnayake',
                'email' => 'malini.ratnayake@outlook.com',
                'phone' => '+94 72 012 3456',
                'address' => 'No. 789, Temple Road, Matale, Sri Lanka',
                'date_of_birth' => '1995-01-08',
                'gender' => 'female',
                'id_number' => '951234565V',
                'status' => 'active'
            ]
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        $this->command->info('Created ' . count($customers) . ' customers');
    }

    private function createVehicles()
    {
        $vehicles = [
            [
                'make' => 'Toyota',
                'model' => 'Corolla',
                'year' => 2018,
                'license_plate' => 'WP CA-1234',
                'vin' => 'JTNKU3JE0J6001234',
                'color' => 'White',
                'fuel_type' => 'Petrol',
                'vehicle_type' => 'sedan',
                'status' => 'active'
            ],
            [
                'make' => 'Honda',
                'model' => 'Civic',
                'year' => 2019,
                'license_plate' => 'WP CB-5678',
                'vin' => '2HGFC2F59JH567890',
                'color' => 'Black',
                'fuel_type' => 'Petrol',
                'vehicle_type' => 'sedan',
                'status' => 'active'
            ],
            [
                'make' => 'Mitsubishi',
                'model' => 'L200',
                'year' => 2017,
                'license_plate' => 'WP GA-9012',
                'vin' => 'JMBSNKL7AHJ901234',
                'color' => 'Blue',
                'fuel_type' => 'Diesel',
                'vehicle_type' => 'pickup',
                'status' => 'active'
            ],
            [
                'make' => 'Nissan',
                'model' => 'Sunny',
                'year' => 2016,
                'license_plate' => 'SP CC-3456',
                'vin' => 'JN1BFAN15HU345678',
                'color' => 'Silver',
                'fuel_type' => 'Petrol',
                'vehicle_type' => 'sedan',
                'status' => 'active'
            ],
            [
                'make' => 'Toyota',
                'model' => 'Hiace',
                'year' => 2015,
                'license_plate' => 'WP HA-7890',
                'vin' => 'JTFSX22P8F0789012',
                'color' => 'White',
                'fuel_type' => 'Diesel',
                'vehicle_type' => 'van',
                'status' => 'active'
            ],
            [
                'make' => 'Suzuki',
                'model' => 'Alto',
                'year' => 2020,
                'license_plate' => 'CP CD-1234',
                'vin' => 'MA3FKEB1S00123456',
                'color' => 'Red',
                'fuel_type' => 'Petrol',
                'vehicle_type' => 'hatchback',
                'status' => 'active'
            ],
            [
                'make' => 'Isuzu',
                'model' => 'NKR',
                'year' => 2014,
                'license_plate' => 'WP NA-5678',
                'vin' => 'JALE5W162E4567890',
                'color' => 'Green',
                'fuel_type' => 'Diesel',
                'vehicle_type' => 'truck',
                'status' => 'active'
            ],
            [
                'make' => 'Hyundai',
                'model' => 'i10',
                'year' => 2019,
                'license_plate' => 'NP CE-9012',
                'vin' => 'MALAA51BL9M345678',
                'color' => 'Blue',
                'fuel_type' => 'Petrol',
                'vehicle_type' => 'hatchback',
                'status' => 'active'
            ],
            [
                'make' => 'Tata',
                'model' => 'Ace',
                'year' => 2018,
                'license_plate' => 'EP CF-3456',
                'vin' => 'MAT406001GJT56789',
                'color' => 'Yellow',
                'fuel_type' => 'Diesel',
                'vehicle_type' => 'truck',
                'status' => 'active'
            ],
            [
                'make' => 'Toyota',
                'model' => 'Prius',
                'year' => 2021,
                'license_plate' => 'WP CG-7890',
                'vin' => 'JTDKARFU601234567',
                'color' => 'Grey',
                'fuel_type' => 'Hybrid',
                'vehicle_type' => 'sedan',
                'status' => 'active'
            ]
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }

        // Attach vehicles to customers
        $customers = Customer::all()->pluck('id', 'name');
        $vehicles = Vehicle::all()->pluck('id')->toArray();

        $customerVehicles = [
            [$customers['Amal Perera'] ?? 1, $vehicles[0] ?? 1, '2020-01-15', 45000, '2023-01-10', '2024-01-10', 'Regular maintenance customer'],
            [$customers['Nimali Fernando'] ?? 2, $vehicles[1] ?? 2, '2019-06-20', 38000, '2023-06-15', '2024-06-15', 'Good customer'],
            [$customers['Rohan Transport Services'] ?? 3, $vehicles[2] ?? 3, '2017-03-10', 85000, '2023-03-05', '2024-03-05', 'Commercial vehicle'],
            [$customers['Kumari Wickramasinghe'] ?? 4, $vehicles[3] ?? 4, '2016-09-25', 62000, '2023-09-20', '2024-09-20', 'Family car'],
            [$customers['Saman Tours & Travels'] ?? 5, $vehicles[4] ?? 5, '2015-11-30', 120000, '2023-11-25', '2024-11-25', 'Tour van'],
            [$customers['Dilini Jayawardena'] ?? 6, $vehicles[5] ?? 6, '2020-04-12', 25000, '2023-04-08', '2024-04-08', 'New vehicle'],
            [$customers['Chaminda Auto Works'] ?? 7, $vehicles[6] ?? 7, '2014-07-18', 150000, '2023-07-12', '2024-07-12', 'Heavy duty truck'],
            [$customers['Priyanthi Gunasekara'] ?? 8, $vehicles[7] ?? 8, '2019-12-05', 32000, '2023-12-01', '2024-12-01', 'Personal vehicle'],
            [$customers['Lanka Cargo Ltd'] ?? 9, $vehicles[8] ?? 9, '2018-08-22', 78000, '2023-08-18', '2024-08-18', 'Cargo truck'],
            [$customers['Malini Ratnayake'] ?? 10, $vehicles[9] ?? 10, '2021-02-28', 18000, '2023-02-24', '2024-02-24', 'Eco-friendly vehicle']
        ];

        foreach ($customerVehicles as $cv) {
            DB::table('customer_vehicles')->insert([
                'customer_id' => $cv[0],
                'vehicle_id' => $cv[1],
                'purchase_date' => $cv[2],
                'mileage' => $cv[3],
                'last_service_date' => $cv[4],
                'next_service_date' => $cv[5],
                'notes' => $cv[6],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $this->command->info('Created ' . count($vehicles) . ' vehicles and attached to customers');
    }

    private function createEmployees()
    {
        // Create employee categories first
        $categories = [
            ['name' => 'Mechanic', 'description' => 'Automotive repair technicians'],
            ['name' => 'Service Advisor', 'description' => 'Customer service and job coordination'],
            ['name' => 'Parts Specialist', 'description' => 'Parts inventory and sales'],
            ['name' => 'Cashier', 'description' => 'POS and payment handling'],
            ['name' => 'Manager', 'description' => 'Service station management']
        ];

        foreach ($categories as $category) {
            EmployeeCategory::create($category);
        }

        $employees = [
            [
                'employee_id' => 'EMP001',
                'first_name' => 'Ruwan',
                'last_name' => 'Silva',
                'email' => 'ruwan@servicestation.lk',
                'phone' => '+94 77 111 2222',
                'address' => 'No. 12, Station Road, Colombo 05',
                'date_of_birth' => '1985-05-15',
                'hire_date' => '2020-01-15',
                'position' => 'Senior Mechanic',
                'department' => 'Service',
                'basic_salary' => 45000.00,
                'status' => 'active'
            ],
            [
                'employee_id' => 'EMP002',
                'first_name' => 'Kamal',
                'last_name' => 'Perera',
                'email' => 'kamal@servicestation.lk',
                'phone' => '+94 71 222 3333',
                'address' => 'No. 34, Temple Road, Colombo 06',
                'date_of_birth' => '1988-08-20',
                'hire_date' => '2020-03-01',
                'position' => 'Mechanic',
                'department' => 'Service',
                'basic_salary' => 42000.00,
                'status' => 'active'
            ],
            [
                'employee_id' => 'EMP003',
                'first_name' => 'Nisha',
                'last_name' => 'Fernando',
                'email' => 'nisha@servicestation.lk',
                'phone' => '+94 76 333 4444',
                'address' => 'No. 56, Lake Drive, Colombo 07',
                'date_of_birth' => '1992-12-10',
                'hire_date' => '2021-01-10',
                'position' => 'Service Advisor',
                'department' => 'Service',
                'basic_salary' => 38000.00,
                'status' => 'active'
            ],
            [
                'employee_id' => 'EMP004',
                'first_name' => 'Saman',
                'last_name' => 'Jayawardena',
                'email' => 'saman@servicestation.lk',
                'phone' => '+94 70 444 5555',
                'address' => 'No. 78, Beach Road, Colombo 08',
                'date_of_birth' => '1983-03-25',
                'hire_date' => '2019-11-15',
                'position' => 'Parts Specialist',
                'department' => 'Parts',
                'basic_salary' => 35000.00,
                'status' => 'active'
            ],
            [
                'employee_id' => 'EMP005',
                'first_name' => 'Priya',
                'last_name' => 'Gunasekara',
                'email' => 'priya@servicestation.lk',
                'phone' => '+94 75 555 6666',
                'address' => 'No. 90, Hill Street, Colombo 09',
                'date_of_birth' => '1990-07-18',
                'hire_date' => '2022-02-20',
                'position' => 'Cashier',
                'department' => 'Administration',
                'basic_salary' => 32000.00,
                'status' => 'active'
            ],
            [
                'employee_id' => 'EMP006',
                'first_name' => 'Dinesh',
                'last_name' => 'Ratnayake',
                'email' => 'dinesh@servicestation.lk',
                'phone' => '+94 72 666 7777',
                'address' => 'No. 123, Main Road, Colombo 10',
                'date_of_birth' => '1978-11-30',
                'hire_date' => '2018-06-01',
                'position' => 'Service Manager',
                'department' => 'Management',
                'basic_salary' => 65000.00,
                'status' => 'active'
            ]
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }

        $this->command->info('Created ' . count($categories) . ' employee categories and ' . count($employees) . ' employees');
    }

    private function createServiceTypes()
    {
        $serviceTypes = [
            [
                'name' => 'Full Service',
                'description' => 'Complete vehicle service including oil change, filters, and inspection',
                'price' => 15000.00,
                'estimated_time' => 180,
                'category' => 'Maintenance',
                'vehicle_type' => 'all',
                'status' => 'active'
            ],
            [
                'name' => 'Oil Change',
                'description' => 'Engine oil and oil filter replacement',
                'price' => 3500.00,
                'estimated_time' => 45,
                'category' => 'Maintenance',
                'vehicle_type' => 'all',
                'status' => 'active'
            ],
            [
                'name' => 'Brake Service',
                'description' => 'Brake pad replacement and brake system inspection',
                'price' => 12000.00,
                'estimated_time' => 120,
                'category' => 'Repair',
                'vehicle_type' => 'all',
                'status' => 'active'
            ],
            [
                'name' => 'Tire Replacement',
                'description' => 'Tire replacement and balancing',
                'price' => 8000.00,
                'estimated_time' => 60,
                'category' => 'Maintenance',
                'vehicle_type' => 'all',
                'status' => 'active'
            ],
            [
                'name' => 'Battery Replacement',
                'description' => 'Car battery testing and replacement',
                'price' => 25000.00,
                'estimated_time' => 30,
                'category' => 'Repair',
                'vehicle_type' => 'all',
                'status' => 'active'
            ],
            [
                'name' => 'Transmission Service',
                'description' => 'Transmission fluid change and inspection',
                'price' => 18000.00,
                'estimated_time' => 90,
                'category' => 'Maintenance',
                'vehicle_type' => 'all',
                'status' => 'active'
            ],
            [
                'name' => 'Commercial Vehicle Service',
                'description' => 'Complete service for vans, trucks, and commercial vehicles',
                'price' => 25000.00,
                'estimated_time' => 240,
                'category' => 'Maintenance',
                'vehicle_type' => 'truck',
                'status' => 'active'
            ],
            [
                'name' => 'Pickup Truck Service',
                'description' => 'Service for pickup trucks and SUVs',
                'price' => 20000.00,
                'estimated_time' => 150,
                'category' => 'Maintenance',
                'vehicle_type' => 'pickup',
                'status' => 'active'
            ]
        ];

        foreach ($serviceTypes as $serviceType) {
            ServiceType::create($serviceType);
        }

        $this->command->info('Created ' . count($serviceTypes) . ' service types');
    }

    private function createJobCards()
    {
        // Create a dummy user for job cards if no users exist
        if (User::count() == 0) {
            User::create([
                'name' => 'System Admin',
                'email' => 'admin@servicestation.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        // Get actual IDs from created records
        $customerIds = Customer::pluck('id')->toArray();
        $vehicleIds = Vehicle::pluck('id')->toArray();
        $userIds = User::pluck('id')->toArray();

        $jobCards = [
            [
                'job_number' => 'JC2025001',
                'customer_id' => $customerIds[0] ?? 1,
                'vehicle_id' => $vehicleIds[0] ?? 1,
                'current_mileage' => 45000,
                'customer_complaints' => 'Oil change and general service',
                'inspection_notes' => 'Vehicle in good condition',
                'subtotal' => 15000.00,
                'tax_amount' => 2250.00,
                'discount_amount' => 0.00,
                'total_amount' => 17250.00,
                'status' => 'completed',
                'started_at' => '2025-01-15 09:00:00',
                'completed_at' => '2025-01-15 11:30:00',
                'cashier_id' => $userIds[0] ?? 1,
                'supervisor_id' => $userIds[0] ?? 1
            ],
            [
                'job_number' => 'JC2025002',
                'customer_id' => $customerIds[1] ?? 2,
                'vehicle_id' => $vehicleIds[1] ?? 2,
                'current_mileage' => 32000,
                'customer_complaints' => 'Brake noise when stopping',
                'inspection_notes' => 'Front brake pads worn, need replacement',
                'subtotal' => 10000.00,
                'tax_amount' => 1500.00,
                'discount_amount' => 0.00,
                'total_amount' => 11500.00,
                'status' => 'in_progress',
                'started_at' => '2025-01-16 10:00:00',
                'cashier_id' => $userIds[0] ?? 1,
                'supervisor_id' => $userIds[0] ?? 1
            ],
            [
                'job_number' => 'JC2025003',
                'customer_id' => $customerIds[2] ?? 3,
                'vehicle_id' => $vehicleIds[2] ?? 3,
                'current_mileage' => 85000,
                'customer_complaints' => 'Commercial vehicle maintenance',
                'inspection_notes' => 'Heavy duty service required',
                'subtotal' => 20000.00,
                'tax_amount' => 3000.00,
                'discount_amount' => 0.00,
                'total_amount' => 23000.00,
                'status' => 'created',
                'cashier_id' => $userIds[0] ?? 1,
                'supervisor_id' => $userIds[0] ?? 1
            ]
        ];

        foreach ($jobCards as $jobCard) {
            JobCard::create($jobCard);
        }

        $this->command->info('Created ' . count($jobCards) . ' job cards');
    }

    private function createPurchaseOrders()
    {
        // Get actual supplier IDs
        $supplierIds = Supplier::pluck('id')->toArray();
        $userIds = User::pluck('id')->toArray();

        $purchaseOrders = [
            [
                'po_number' => 'PO2025001',
                'supplier_id' => $supplierIds[0] ?? 1,
                'order_date' => '2025-01-10',
                'expected_date' => '2025-01-15',
                'received_date' => '2025-01-14',
                'subtotal' => 135000.00,
                'tax_amount' => 13500.00,
                'discount_amount' => 0.00,
                'total_amount' => 148500.00,
                'status' => 'received',
                'notes' => 'Urgent parts order',
                'created_by' => $userIds[0] ?? 1
            ],
            [
                'po_number' => 'PO2025002',
                'supplier_id' => $supplierIds[1] ?? 2,
                'order_date' => '2025-01-15',
                'expected_date' => '2025-01-20',
                'subtotal' => 180000.00,
                'tax_amount' => 18000.00,
                'discount_amount' => 0.00,
                'total_amount' => 198000.00,
                'status' => 'pending',
                'notes' => 'Monthly oil supply',
                'created_by' => $userIds[0] ?? 1
            ]
        ];

        foreach ($purchaseOrders as $po) {
            PurchaseOrder::create($po);
        }

        $this->command->info('Created ' . count($purchaseOrders) . ' purchase orders');
    }
}
