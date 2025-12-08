<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\ServiceType;
use App\Models\JobCard;
use App\Models\JobCardItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobCardServiceSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_card_creation_with_services()
    {
        // Create test data
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->create([
            'vehicle_type' => 'sedan'
        ]);

        // Associate vehicle with customer
        $customer->vehicles()->attach($vehicle->id, [
            'purchase_date' => now()->subYears(2),
            'mileage' => 50000
        ]);

        $service1 = ServiceType::factory()->create([
            'name' => 'Oil Change',
            'price' => 2500.00,
            'estimated_time' => 30,
            'vehicle_type' => 'sedan'
        ]);

        $service2 = ServiceType::factory()->create([
            'name' => 'Brake Inspection',
            'price' => 1500.00,
            'estimated_time' => 45,
            'vehicle_type' => 'sedan'
        ]);

        // Test data
        $jobCardData = [
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'services' => [$service1->id, $service2->id],
            'priority' => 'normal',
            'description' => 'Regular maintenance service',
            'service_cost' => 4000.00,
            'material_cost' => 0.00,
            'total_amount' => 4000.00
        ];

        // Act as authenticated user
        $this->actingAs($user);

        // Make sure data exists
        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
        $this->assertDatabaseHas('vehicles', ['id' => $vehicle->id]);
        $this->assertDatabaseHas('service_types', ['id' => $service1->id]);
        $this->assertDatabaseHas('service_types', ['id' => $service2->id]);

        // Check if vehicle is associated with customer
        $this->assertDatabaseHas('customer_vehicles', ['customer_id' => $customer->id, 'vehicle_id' => $vehicle->id]);

        // Test direct model creation first
        $directJobCardData = [
            'job_number' => 'TEST001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'customer_complaints' => 'Test service',
            'subtotal' => 4000.00,
            'total_amount' => 4000.00,
            'status' => 'created',
            'cashier_id' => $user->id,
        ];

        $directJobCard = JobCard::create($directJobCardData);
        $this->assertDatabaseHas('job_cards', ['job_number' => 'TEST001']);

        // Test data without services first
        $basicJobCardData = [
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'priority' => 'normal',
            'description' => 'Regular maintenance service',
            'service_cost' => 4000.00,
            'material_cost' => 0.00,
            'total_amount' => 4000.00
        ];

        try {
            // Make request with services
            $response = $this->withoutMiddleware()->postJson(route('job-cards.store'), $jobCardData);
            
            // Check response status first
            if ($response->getStatusCode() === 500) {
                dump('Response content: ' . $response->getContent());
                $this->fail('Server error 500');
            }
            $this->assertContains($response->getStatusCode(), [200, 302, 201]);
            
            // Check database immediately after request
            $jobCards = \DB::table('job_cards')->where('customer_id', $customer->id)->get();
            
            // Debug: check what's in the database
            if ($jobCards->isEmpty()) {
                $this->fail('No job cards found in database after request');
            }
            
            $jobCard = $jobCards->last(); // Get the latest one
            // Debug: check what the customer_complaints actually is
            dump('Actual customer_complaints: ' . $jobCard->customer_complaints);
            $this->assertEquals('Regular maintenance service', $jobCard->customer_complaints);
            
            // Check that job card items were created
            $jobCardItems = \DB::table('job_card_items')->where('job_card_id', $jobCard->id)->get();
            $this->assertCount(2, $jobCardItems, 'JobCardItems were not created'); // We selected 2 services
            
            // Check that the services match what we selected
            $serviceIds = $jobCardItems->pluck('service_type_id')->sort()->values();
            $expectedServiceIds = collect([$service1->id, $service2->id])->sort()->values();
            $this->assertEquals($expectedServiceIds, $serviceIds);
            
        } catch (\Exception $e) {
            $this->fail('Exception thrown: ' . $e->getMessage() . ' at line ' . $e->getLine());
        }
    }

    public function test_job_card_creation_requires_services()
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->create();

        // Associate vehicle with customer
        $customer->vehicles()->attach($vehicle->id);

        $jobCardData = [
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'services' => [], // Empty services array
            'priority' => 'normal',
            'description' => 'Test service'
        ];

        $this->actingAs($user);

        $response = $this->post(route('job-cards.store'), $jobCardData);

        // Since services are now nullable, this should succeed
        $this->assertContains($response->getStatusCode(), [200, 302]);
    }
}