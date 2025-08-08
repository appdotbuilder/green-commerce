<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Branch>
 */
class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cities = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Semarang', 'Yogyakarta', 'Denpasar'];
        $city = $this->faker->randomElement($cities);
        
        return [
            'name' => 'Branch ' . $city,
            'code' => strtoupper(substr($city, 0, 3)) . $this->faker->unique()->numberBetween(100, 999),
            'address' => $this->faker->streetAddress() . ', ' . $city . ', Indonesia',
            'phone' => $this->faker->phoneNumber(),
            'email' => strtolower($city) . '@ecommerce.com',
            'status' => $this->faker->randomElement(['open', 'open', 'open', 'closed']), // 75% open
            'opening_time' => '08:00:00',
            'closing_time' => '21:00:00',
            'operating_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'],
        ];
    }
}