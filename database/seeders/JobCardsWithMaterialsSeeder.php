<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerVehicle;
use App\Models\JobCard;
use App\Models\JobCardItem;
use App\Models\JobCardMaterial;
use App\Models\Product;
use App\Models\ServiceType;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class JobCardsWithMaterialsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get available users to assign to job cards
        $users = User::all();
        if ($users->isEmpty()) {
            $this->command->error('No users found! Please run User seeder first.');
            return;
        }

        // Get service types
        $serviceTypes = ServiceType::all();
        if ($serviceTypes->isEmpty()) {
            $this->command->info('Creating basic service types...');
            // Create some basic service types if none exist
            $serviceTypes = collect([
                ServiceType::create(['name' => 'Basic Wash', 'price' => 500.00, 'description' => 'Basic exterior wash']),
                ServiceType::create(['name' => 'Premium Wash', 'price' => 800.00, 'description' => 'Exterior wash with wax']),
                ServiceType::create(['name' => 'Full Detail', 'price' => 2000.00, 'description' => 'Complete interior and exterior detailing']),
                ServiceType::create(['name' => 'Truck Wash', 'price' => 1500.00, 'description' => 'Commercial vehicle washing'])
            ]);
        }

        // Get customer vehicles
        $customerVehicles = CustomerVehicle::with(['customer', 'vehicle'])->get();
        if ($customerVehicles->isEmpty()) {
            $this->command->error('No customer vehicles found! Please run CustomerVehiclesSeeder first.');
            return;
        }

        // Get products for materials
        $products = Product::all();
        if ($products->isEmpty()) {
            $this->command->error('No products found! Please run Product seeder first.');
            return;
        }

        $this->command->info('Creating job cards with materials...');

        // Get the last job card number to ensure uniqueness
        $lastJobCard = JobCard::orderBy('id', 'desc')->first();
        $jobCardCount = $lastJobCard ? (int)substr($lastJobCard->job_number, -4) : 0;
        $materialCount = 0;

        // Define material categories for different service types
        $materialsByCategory = [
            'Basic Wash' => ['soap', 'shampoo', 'towels'],
            'Premium Wash' => ['soap', 'shampoo', 'wax', 'microfiber', 'polish'],
            'Full Detail' => ['soap', 'shampoo', 'wax', 'microfiber', 'polish', 'vacuum', 'leather', 'rubber'],
            'Truck Wash' => ['soap', 'degreaser', 'brush', 'pressure']
        ];

        foreach ($customerVehicles as $customerVehicle) {
            // Create 1-2 job cards per vehicle
            $numJobCards = rand(1, 2);
            
            for ($i = 0; $i < $numJobCards; $i++) {
                $serviceType = $serviceTypes->random();
                
                // 70% chance of completed, 20% in_progress, 10% created
                $statusRand = rand(1, 10);
                if ($statusRand <= 7) {
                    $status = 'completed';
                } elseif ($statusRand <= 9) {
                    $status = 'in_progress';
                } else {
                    $status = 'created';
                }

                // Create job card
                $jobCard = JobCard::create([
                    'job_number' => 'JC-' . now()->format('Ymd') . '-' . str_pad($jobCardCount + 1, 4, '0', STR_PAD_LEFT),
                    'customer_id' => $customerVehicle->customer_id,
                    'vehicle_id' => $customerVehicle->vehicle_id,
                    'cashier_id' => $users->random()->id,
                    'status' => $status,
                    'current_mileage' => rand(10000, 200000),
                    'customer_complaints' => "Requested {$serviceType->name} service",
                    'inspection_notes' => "Vehicle condition noted for {$serviceType->name}",
                    'subtotal' => $serviceType->price,
                    'tax_amount' => 0,
                    'discount_amount' => rand(0, 100),
                    'total_amount' => $serviceType->price + rand(0, 500) - rand(0, 100),
                    'created_at' => now()->subDays(rand(0, 30)),
                    'updated_at' => now()->subDays(rand(0, 30)),
                ]);

                $jobCardCount++; // Increment after creating

                // Create job card item for the service
                JobCardItem::create([
                    'job_card_id' => $jobCard->id,
                    'service_type_id' => $serviceType->id,
                    'description' => $serviceType->description,
                    'quantity' => 1,
                    'unit_price' => $serviceType->price,
                    'total_price' => $serviceType->price,
                    'notes' => "Service for {$customerVehicle->vehicle->make} {$customerVehicle->vehicle->model}",
                ]);

                // Determine which materials to use based on service type
                $serviceTypeName = $serviceType->name;
                $requiredMaterials = $materialsByCategory[$serviceTypeName] ?? ['soap', 'shampoo'];

                // Get products that might be used for this service
                $soapProducts = $products->filter(fn($p) => stripos($p->name, 'soap') !== false || stripos($p->name, 'detergent') !== false);
                $waxProducts = $products->filter(fn($p) => stripos($p->name, 'wax') !== false || stripos($p->name, 'polish') !== false);
                $toolProducts = $products->filter(fn($p) => stripos($p->name, 'towel') !== false || stripos($p->name, 'microfiber') !== false || stripos($p->name, 'brush') !== false);
                
                // Add soap/shampoo products
                if (in_array('soap', $requiredMaterials) || in_array('shampoo', $requiredMaterials)) {
                    $soapProduct = $soapProducts->isNotEmpty() ? $soapProducts->random() : $products->random();
                    JobCardMaterial::create([
                        'job_card_id' => $jobCard->id,
                        'product_id' => $soapProduct->id,
                        'quantity_used' => $jobCard->status === 'completed' ? rand(1, 3) : rand(0, 3),
                        'unit_cost' => $soapProduct->cost_price,
                        'total_cost' => $soapProduct->cost_price * rand(1, 3),
                        'issued_at' => now(),
                        'issued_by' => $users->random()->id,
                    ]);
                    $materialCount++;
                }

                // Add wax/polish products for premium services
                if (in_array('wax', $requiredMaterials) || in_array('polish', $requiredMaterials)) {
                    $waxProduct = $waxProducts->isNotEmpty() ? $waxProducts->random() : $products->random();
                    JobCardMaterial::create([
                        'job_card_id' => $jobCard->id,
                        'product_id' => $waxProduct->id,
                        'quantity_used' => $jobCard->status === 'completed' ? rand(1, 2) : rand(0, 2),
                        'unit_cost' => $waxProduct->cost_price,
                        'total_cost' => $waxProduct->cost_price * rand(1, 2),
                        'issued_at' => now(),
                        'issued_by' => $users->random()->id,
                    ]);
                    $materialCount++;
                }

                // Add tool/accessory products
                if (in_array('towels', $requiredMaterials) || in_array('microfiber', $requiredMaterials)) {
                    $toolProduct = $toolProducts->isNotEmpty() ? $toolProducts->random() : $products->random();
                    JobCardMaterial::create([
                        'job_card_id' => $jobCard->id,
                        'product_id' => $toolProduct->id,
                        'quantity_used' => $jobCard->status === 'completed' ? rand(1, 2) : rand(0, 2),
                        'unit_cost' => $toolProduct->cost_price,
                        'total_cost' => $toolProduct->cost_price * rand(1, 2),
                        'issued_at' => now(),
                        'issued_by' => $users->random()->id,
                    ]);
                    $materialCount++;
                }

                // Add 1-2 additional random products for non-basic services
                if ($serviceType->name !== 'Basic Wash') {
                    $additionalProducts = $products->random(rand(1, 2));
                    foreach ($additionalProducts as $product) {
                        JobCardMaterial::create([
                            'job_card_id' => $jobCard->id,
                            'product_id' => $product->id,
                            'quantity_used' => $jobCard->status === 'completed' ? rand(1, 2) : rand(0, 2),
                            'unit_cost' => $product->cost_price,
                            'total_cost' => $product->cost_price * rand(1, 2),
                            'issued_at' => now(),
                            'issued_by' => $users->random()->id,
                        ]);
                        $materialCount++;
                    }
                }
            }
        }

        $this->command->info("Created " . ($jobCardCount - ($lastJobCard ? (int)substr($lastJobCard->job_number, -4) : 0)) . " job cards with {$materialCount} material usages.");
    }
}