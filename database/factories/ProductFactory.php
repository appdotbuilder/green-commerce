<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $name = $this->faker->words(random_int(2, 4), true);
        $price = $this->faker->numberBetween(50000, 5000000);
        $hasDiscount = $this->faker->boolean(30);
        
        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name) . '-' . Str::random(6),
            'description' => $this->faker->paragraphs(3, true),
            'short_description' => $this->faker->sentence(12),
            'category_id' => ProductCategory::factory(),
            'branch_id' => Branch::factory(),
            'barcode' => $this->faker->unique()->numerify('##########'),
            'internal_code' => $this->faker->unique()->bothify('PRD-####-????'),
            'sku' => $this->faker->unique()->bothify('SKU-########'),
            'size_code' => $this->faker->randomElement(['S', 'M', 'L', 'XL', '25', '26', '27', '28', '29', '30', null]),
            'uom_code' => $this->faker->randomElement(['PCS', 'SET', 'PAIR', 'UNIT', 'KG', 'METER']),
            'quantity_code' => $this->faker->numberBetween(1, 10),
            'price' => $price,
            'discount_price' => $hasDiscount ? $price * 0.8 : null,
            'discount_percentage' => $hasDiscount ? 20 : 0,
            'status' => $this->faker->randomElement(['Y', 'Y', 'Y', 'N']), // 75% active
            'images' => [
                'products/sample-1.jpg',
                'products/sample-2.jpg',
            ],
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'min_stock' => $this->faker->numberBetween(5, 20),
            'track_stock' => $this->faker->boolean(80),
        ];
    }
}