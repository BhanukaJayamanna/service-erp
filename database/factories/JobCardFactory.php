<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobCard>
 */
class JobCardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 100, 1000);
        $taxAmount = $subtotal * 0.1; // 10% tax
        $discountAmount = $this->faker->randomFloat(2, 0, 50);
        $totalAmount = $subtotal + $taxAmount - $discountAmount;

        return [
            'job_number' => 'JC-' . $this->faker->unique()->numberBetween(1000, 9999),
            'customer_id' => null, // Will be set when creating with relationships
            'vehicle_id' => null, // Will be set when creating with relationships
            'current_mileage' => $this->faker->numberBetween(10000, 200000),
            'customer_complaints' => $this->faker->sentence(),
            'inspection_notes' => $this->faker->paragraph(),
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'status' => $this->faker->randomElement(['created', 'in_progress', 'waiting_approval', 'approved', 'completed', 'cancelled']),
            'started_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'completed_at' => null,
            'approved_at' => null,
            'cashier_id' => 1, // Default cashier ID, will be overridden in tests
            'supervisor_id' => null,
            'supervisor_comments' => null,
            'approval_signature' => null,
            'approval_metadata' => null,
            'supervisor_reviewed_at' => null,
        ];
    }
}