<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'make' => $this->faker->randomElement(['Toyota', 'Honda', 'Nissan', 'Mitsubishi', 'Suzuki', 'BMW', 'Mercedes', 'Audi']),
            'model' => $this->faker->word(),
            'vehicle_type' => $this->faker->randomElement(['sedan', 'suv', 'hatchback', 'pickup', 'van', 'truck', 'motorcycle', 'other']),
            'year' => $this->faker->year(),
            'license_plate' => strtoupper($this->faker->bothify('??-####')),
            'vin' => strtoupper($this->faker->bothify('?????????????????')),
            'color' => $this->faker->colorName(),
            'fuel_type' => $this->faker->randomElement(['petrol', 'diesel', 'electric', 'hybrid']),
            'status' => 'active',
        ];
    }
}
