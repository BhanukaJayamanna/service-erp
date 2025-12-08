<?php

namespace Tests\Feature;

use App\Models\ApprovalWorkflow;
use App\Models\ApprovalStep;
use App\Models\BarcodeScan;
use App\Models\JobCard;
use App\Models\Product;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3EnhancedWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $customer;
    protected $vehicle;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test user
        $this->user = User::factory()->create([
            'user_type' => 'admin'
        ]);

        // Create test customer
        $this->customer = Customer::factory()->create();

        // Create test vehicle
        $this->vehicle = Vehicle::factory()->create([
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2020
        ]);

        // Create test product
        $this->product = Product::factory()->create([
            'name' => 'Engine Oil',
            'barcode' => '1234567890123'
        ]);
    }

    /** @test */
    public function approval_workflow_can_be_created_for_job_card()
    {
        $this->actingAs($this->user);

        $jobCard = JobCard::factory()->create([
            'customer_id' => $this->customer->id,
            'vehicle_id' => $this->vehicle->id,
            'cashier_id' => $this->user->id,
            'status' => 'created'
        ]);

        $workflow = $jobCard->submitForApproval();

        $this->assertInstanceOf(ApprovalWorkflow::class, $workflow);
        $this->assertEquals('job_card', $workflow->workflow_type);
        $this->assertEquals($jobCard->id, $workflow->workflow_id);
        $this->assertEquals('waiting_approval', $jobCard->fresh()->status);
    }

    /** @test */
    public function approval_steps_can_be_processed()
    {
        $this->actingAs($this->user);

        $jobCard = JobCard::factory()->create([
            'customer_id' => $this->customer->id,
            'vehicle_id' => $this->vehicle->id,
            'cashier_id' => $this->user->id,
            'status' => 'created'
        ]);

        $workflow = ApprovalWorkflow::createForJobCard($jobCard);
        $workflow->start(); // Start the workflow to create steps

        $step = $workflow->steps()->first();
        $this->assertNotNull($step);

        $step->approve($this->user, 'Approved for service');

        $this->assertEquals('approved', $step->fresh()->status);
        $this->assertEquals('Approved for service', $step->fresh()->comments);
    }

    /** @test */
    public function barcode_scan_can_be_processed()
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/api/barcode-scan/process', [
            'barcode' => '1234567890123',
            'context' => 'inventory'
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'item' => [
                            'id' => $this->product->id,
                            'name' => 'Engine Oil'
                        ]
                    ]
                ]);

        $this->assertDatabaseHas('barcode_scans', [
            'barcode_value' => '1234567890123',
            'user_id' => $this->user->id,
            'scan_context' => 'inventory'
        ]);
    }

    /** @test */
    public function bulk_barcode_scanning_works()
    {
        $this->actingAs($this->user);

        $barcodes = [
            ['barcode' => '1234567890123'],
            ['barcode' => '9876543210987']
        ];

        $response = $this->postJson('/api/barcode-scan/bulk', [
            'scans' => $barcodes,
            'context' => 'inventory'
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'summary' => [
                            'total' => 2,
                            'successful' => 1,
                            'failed' => 1
                        ]
                    ]
                ]);

        $this->assertDatabaseHas('barcode_scans', [
            'barcode_value' => '1234567890123'
        ]);
    }

    /** @test */
    public function barcode_scan_history_can_be_retrieved()
    {
        $this->actingAs($this->user);

        // Create some scan records
        BarcodeScan::create([
            'barcode_value' => '1234567890123',
            'user_id' => $this->user->id,
            'scan_context' => 'inventory',
            'scanned_item_id' => $this->product->id,
            'scanned_item_type' => 'App\\Models\\Product',
            'scan_type' => 'product'
        ]);

        $response = $this->getJson('/api/barcode-scan/history');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'barcode_value',
                            'scan_context',
                            'created_at'
                        ]
                    ],
                    'current_page',
                    'per_page'
                ]);
    }

    /** @test */
    public function barcode_scan_statistics_work()
    {
        $this->actingAs($this->user);

        // Create some scan records
        BarcodeScan::create([
            'barcode_value' => '1234567890123',
            'user_id' => $this->user->id,
            'scan_context' => 'inventory',
            'scanned_item_id' => $this->product->id,
            'scanned_item_type' => 'App\\Models\\Product',
            'scan_type' => 'product'
        ]);

        $response = $this->getJson('/api/barcode-scan/stats/summary');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'total_scans' => 1,
                        'successful_scans' => 1,
                        'failed_scans' => 0
                    ]
                ]);
    }

    /** @test */
    public function invalid_barcode_format_is_rejected()
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/api/barcode-scan/process', [
            'barcode' => '',
            'context' => 'inventory'
        ]);

        $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'message' => 'Invalid scan data'
                ]);
    }

    /** @test */
    public function job_card_approval_status_can_be_retrieved()
    {
        $this->actingAs($this->user);

        $jobCard = JobCard::factory()->create([
            'customer_id' => $this->customer->id,
            'vehicle_id' => $this->vehicle->id,
            'cashier_id' => $this->user->id,
            'status' => 'created'
        ]);

        $approvalStatus = $jobCard->getApprovalStatus();

        $this->assertIsArray($approvalStatus);
        $this->assertArrayHasKey('status', $approvalStatus);
        $this->assertArrayHasKey('progress', $approvalStatus);
        $this->assertArrayHasKey('current_step', $approvalStatus);
    }

    /** @test */
    public function job_card_can_be_approved_with_signature()
    {
        $this->actingAs($this->user);

        $jobCard = JobCard::factory()->create([
            'customer_id' => $this->customer->id,
            'vehicle_id' => $this->vehicle->id,
            'cashier_id' => $this->user->id,
            'status' => 'waiting_approval'
        ]);

        $jobCard->approveWithSignOff($this->user, 'Approved for service', 'Digital signature data');

        $this->assertEquals('approved', $jobCard->fresh()->status);
        $this->assertEquals('Digital signature data', $jobCard->fresh()->approval_signature);
        $this->assertNotNull($jobCard->fresh()->approval_metadata);
    }
}