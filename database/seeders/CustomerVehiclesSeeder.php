<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Vehicle;

class CustomerVehiclesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all customers
        $customers = Customer::all();

        $vehicles = [
            [
                'customer_name' => 'Mr. Saman Perera',
                'vehicle_data' => [
                    'make' => 'Toyota',
                    'model' => 'Prius',
                    'year' => '2018',
                    'license_plate' => 'CAB-1234',
                    'color' => 'Silver',
                    'fuel_type' => 'Hybrid',
                    'status' => 'active',
                ]
            ],
            [
                'customer_name' => 'Mrs. Kumari Silva',
                'vehicle_data' => [
                    'make' => 'Honda',
                    'model' => 'Vezel',
                    'year' => '2020',
                    'license_plate' => 'WP-KAD-5678',
                    'color' => 'White',
                    'fuel_type' => 'Petrol',
                    'status' => 'active',
                ]
            ],
            [
                'customer_name' => 'ABC Transport (Pvt) Ltd',
                'vehicle_data' => [
                    [
                        'make' => 'Tata',
                        'model' => 'LPT 1518',
                        'year' => '2019',
                        'license_plate' => 'WP-CAE-1001',
                        'color' => 'Blue',
                        'fuel_type' => 'Diesel',
                        'status' => 'active',
                    ],
                    [
                        'make' => 'Ashok Leyland',
                        'model' => 'Dost Plus',
                        'year' => '2021',
                        'license_plate' => 'WP-CAE-1002',
                        'color' => 'White',
                        'fuel_type' => 'Diesel',
                        'status' => 'active',
                    ],
                    [
                        'make' => 'Mitsubishi',
                        'model' => 'Fuso Canter',
                        'year' => '2020',
                        'license_plate' => 'WP-CAE-1003',
                        'color' => 'Red',
                        'fuel_type' => 'Diesel',
                        'status' => 'active',
                    ],
                ]
            ],
            [
                'customer_name' => 'Dr. Nimal Fernando',
                'vehicle_data' => [
                    'make' => 'BMW',
                    'model' => '320i',
                    'year' => '2021',
                    'license_plate' => 'WP-CAA-3456',
                    'color' => 'Black',
                    'fuel_type' => 'Petrol',
                    'status' => 'active',
                ]
            ],
            [
                'customer_name' => 'Miss Chathurika Jayasinghe',
                'vehicle_data' => [
                    'make' => 'Suzuki',
                    'model' => 'Swift',
                    'year' => '2019',
                    'license_plate' => 'WP-CAB-7890',
                    'color' => 'Red',
                    'fuel_type' => 'Petrol',
                    'status' => 'active',
                ]
            ],
            [
                'customer_name' => 'Lanka Logistics Solutions',
                'vehicle_data' => [
                    [
                        'make' => 'Isuzu',
                        'model' => 'NPR',
                        'year' => '2020',
                        'license_plate' => 'WP-CAF-2001',
                        'color' => 'Yellow',
                        'fuel_type' => 'Diesel',
                        'status' => 'active',
                    ],
                    [
                        'make' => 'Tata',
                        'model' => 'Ultra',
                        'year' => '2021',
                        'license_plate' => 'WP-CAF-2002',
                        'color' => 'Blue',
                        'fuel_type' => 'Diesel',
                        'status' => 'active',
                    ],
                ]
            ],
            [
                'customer_name' => 'Mr. Rohan Wickramasinghe',
                'vehicle_data' => [
                    [
                        'make' => 'Suzuki',
                        'model' => 'Swift',
                        'year' => '2018',
                        'license_plate' => 'WP-CAC-4567',
                        'color' => 'Blue',
                        'fuel_type' => 'Petrol',
                        'status' => 'active',
                    ],
                    [
                        'make' => 'Toyota',
                        'model' => 'Hilux',
                        'year' => '2020',
                        'license_plate' => 'WP-CAC-4568',
                        'color' => 'White',
                        'fuel_type' => 'Diesel',
                        'status' => 'active',
                    ],
                ]
            ],
            [
                'customer_name' => 'Mrs. Sandamali Rajapaksa',
                'vehicle_data' => [
                    'make' => 'Mercedes-Benz',
                    'model' => 'C-Class',
                    'year' => '2022',
                    'license_plate' => 'WP-CAA-9876',
                    'color' => 'Silver',
                    'fuel_type' => 'Petrol',
                    'status' => 'active',
                ]
            ],
            [
                'customer_name' => 'Green Taxi Service',
                'vehicle_data' => [
                    [
                        'make' => 'Toyota',
                        'model' => 'Corolla',
                        'year' => '2019',
                        'license_plate' => 'WP-CAD-5001',
                        'color' => 'Yellow',
                        'fuel_type' => 'Petrol',
                        'status' => 'active',
                    ],
                    [
                        'make' => 'Toyota',
                        'model' => 'Corolla',
                        'year' => '2020',
                        'license_plate' => 'WP-CAD-5002',
                        'color' => 'Yellow',
                        'fuel_type' => 'Petrol',
                        'status' => 'active',
                    ],
                    [
                        'make' => 'Toyota',
                        'model' => 'Axio',
                        'year' => '2021',
                        'license_plate' => 'WP-CAD-5003',
                        'color' => 'Yellow',
                        'fuel_type' => 'Hybrid',
                        'status' => 'active',
                    ],
                ]
            ],
            [
                'customer_name' => 'Mr. Asanka Bandara',
                'vehicle_data' => [
                    'make' => 'Nissan',
                    'model' => 'Leaf',
                    'year' => '2020',
                    'license_plate' => 'WP-CAB-6789',
                    'color' => 'White',
                    'fuel_type' => 'Electric',
                    'status' => 'active',
                ]
            ],
        ];

        foreach ($vehicles as $vehicleEntry) {
            $customer = Customer::where('name', $vehicleEntry['customer_name'])->first();
            
            if ($customer) {
                $vehicleData = $vehicleEntry['vehicle_data'];
                
                // Handle multiple vehicles for corporate customers
                if (isset($vehicleData[0]) && is_array($vehicleData[0])) {
                    foreach ($vehicleData as $singleVehicleData) {
                        $vehicle = Vehicle::create($singleVehicleData);
                        // Attach vehicle to customer with additional info
                        $customer->vehicles()->attach($vehicle->id, [
                            'purchase_date' => now()->subMonths(rand(6, 24)),
                            'notes' => 'Fleet vehicle - regular maintenance schedule',
                        ]);
                    }
                } else {
                    // Single vehicle
                    $vehicle = Vehicle::create($vehicleData);
                    // Attach vehicle to customer with additional info
                    $customer->vehicles()->attach($vehicle->id, [
                        'purchase_date' => now()->subMonths(rand(6, 36)),
                        'notes' => 'Regular customer vehicle',
                    ]);
                }
            }
        }

        $this->command->info('✅ Successfully created vehicles for all customers');
    }
}