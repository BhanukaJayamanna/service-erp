<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceType>
 */
class ServiceTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'category' => $this->faker->randomElement(['Engine Service', 'Brake Service', 'Electrical', 'Body Work', 'General Maintenance']),
            'vehicle_type' => $this->faker->randomElement(['sedan', 'suv', 'hatchback', 'coupe', 'truck', 'van']),
            'price' => $this->faker->numberBetween(500, 15000),
            'estimated_time' => $this->faker->numberBetween(15, 240),
            'is_default' => $this->faker->boolean(30),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'status' => 'active',
        ];
    }
}
