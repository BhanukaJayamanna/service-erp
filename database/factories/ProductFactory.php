<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2, true),
            'code' => strtoupper($this->faker->unique()->bothify('PRD-####')),
            'barcode' => $this->faker->unique()->ean13(),
            'qr_code' => $this->faker->unique()->uuid(),
            'description' => $this->faker->sentence(),
            'category' => $this->faker->randomElement(['engine_oil', 'filters', 'brakes', 'tires', 'batteries', 'belts', 'spark_plugs', 'coolant']),
            'unit' => $this->faker->randomElement(['piece', 'liter', 'kg', 'meter', 'box', 'can']),
            'cost_price' => $this->faker->randomFloat(2, 10, 1000),
            'selling_price' => $this->faker->randomFloat(2, 15, 1500),
            'current_stock' => $this->faker->numberBetween(0, 100),
            'minimum_stock' => $this->faker->numberBetween(5, 20),
            'maximum_stock' => $this->faker->numberBetween(50, 200),
            'location' => $this->faker->randomElement(['A1', 'A2', 'B1', 'B2', 'C1', 'C2', 'Warehouse']),
            'status' => $this->faker->randomElement(['active', 'inactive', 'discontinued']),
            'supplier_id' => null, // Will be set when creating with relationships
        ];
    }
}