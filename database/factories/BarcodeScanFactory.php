<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BarcodeScan>
 */
class BarcodeScanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barcode_value' => $this->faker->ean13(),
            'scan_type' => $this->faker->randomElement(['product', 'vehicle', 'job_card', 'inventory']),
            'scanned_item_id' => $this->faker->numberBetween(1, 100),
            'scanned_item_type' => $this->faker->randomElement(['App\\Models\\Product', 'App\\Models\\Vehicle', 'App\\Models\\JobCard']),
            'user_id' => null, // Will be set when creating with relationships
            'scan_context' => $this->faker->randomElement(['inventory', 'sales', 'service', 'receiving']),
            'context_id' => $this->faker->optional()->numberBetween(1, 100),
            'scan_metadata' => $this->faker->optional()->json(),
            'scan_location' => $this->faker->optional()->randomElement(['counter', 'warehouse', 'service_bay', 'receiving_dock']),
            'is_valid' => $this->faker->boolean(90), // 90% chance of being valid
            'validation_notes' => $this->faker->optional()->sentence(),
        ];
    }
}