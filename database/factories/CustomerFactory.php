<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'password' => bcrypt('password'),
            'address' => $this->faker->address(),
            'date_of_birth' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'nic' => $this->faker->unique()->numerify('#########V'),
            'status' => 'active',
            'customer_type' => $this->faker->randomElement(['individual', 'corporate']),
            'registration_date' => now(),
            'emergency_contact' => $this->faker->phoneNumber(),
            'preferred_contact_method' => 'phone',
            'notification_preferences' => json_encode(['sms' => true, 'email' => true]),
        ];
    }
}
