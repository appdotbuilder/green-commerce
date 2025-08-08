<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FlashSale>
 */
class FlashSaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Flash Sale ' . $this->faker->words(2, true);
        $startDate = $this->faker->dateTimeBetween('-1 week', '+1 week');
        $endDate = (clone $startDate)->modify('+' . random_int(1, 7) . ' days');
        
        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name) . '-' . Str::random(6),
            'description' => $this->faker->paragraph(3),
            'banner_image' => 'flash-sales/banner-' . $this->faker->numberBetween(1, 5) . '.jpg',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => $this->faker->boolean(70),
            'max_quantity_per_user' => $this->faker->randomElement([null, 2, 3, 5, 10]),
        ];
    }
}