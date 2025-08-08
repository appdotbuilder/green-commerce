<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->numberBetween(100000, 2000000);
        $taxAmount = $subtotal * 0.11;
        $discountAmount = $this->faker->numberBetween(0, $subtotal * 0.2);
        $totalAmount = $subtotal + $taxAmount - $discountAmount;

        return [
            'order_number' => 'ORD-' . $this->faker->unique()->numerify('########'),
            'user_id' => User::factory(),
            'branch_id' => Branch::factory(),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'picking', 'ready', 'completed']),
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'shipping_address' => [
                'name' => $this->faker->name(),
                'address' => $this->faker->address(),
                'phone' => $this->faker->phoneNumber(),
            ],
            'billing_address' => [
                'name' => $this->faker->name(),
                'address' => $this->faker->address(),
                'phone' => $this->faker->phoneNumber(),
            ],
            'notes' => $this->faker->sentence(),
            'confirmed_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
            'picking_started_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
            'ready_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
            'completed_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
        ];
    }
}