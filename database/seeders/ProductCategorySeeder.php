<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Electronic devices and gadgets',
                'is_active' => true,
                'sort_order' => 1,
                'parent_id' => null,
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Clothing and fashion accessories',
                'is_active' => true,
                'sort_order' => 2,
                'parent_id' => null,
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'description' => 'Home appliances and living essentials',
                'is_active' => true,
                'sort_order' => 3,
                'parent_id' => null,
            ],
            [
                'name' => 'Sports & Outdoor',
                'slug' => 'sports-outdoor',
                'description' => 'Sports equipment and outdoor gear',
                'is_active' => true,
                'sort_order' => 4,
                'parent_id' => null,
            ],
        ];

        foreach ($categories as $category) {
            ProductCategory::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // Create subcategories
        $electronics = ProductCategory::where('slug', 'electronics')->first();
        $fashion = ProductCategory::where('slug', 'fashion')->first();

        $subcategories = [
            [
                'name' => 'Smartphones',
                'slug' => 'smartphones',
                'description' => 'Mobile phones and accessories',
                'is_active' => true,
                'sort_order' => 1,
                'parent_id' => $electronics->id,
            ],
            [
                'name' => 'Laptops',
                'slug' => 'laptops',
                'description' => 'Laptops and computer accessories',
                'is_active' => true,
                'sort_order' => 2,
                'parent_id' => $electronics->id,
            ],
            [
                'name' => 'Men\'s Fashion',
                'slug' => 'mens-fashion',
                'description' => 'Men\'s clothing and accessories',
                'is_active' => true,
                'sort_order' => 1,
                'parent_id' => $fashion->id,
            ],
            [
                'name' => 'Women\'s Fashion',
                'slug' => 'womens-fashion',
                'description' => 'Women\'s clothing and accessories',
                'is_active' => true,
                'sort_order' => 2,
                'parent_id' => $fashion->id,
            ],
        ];

        foreach ($subcategories as $subcategory) {
            ProductCategory::firstOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }
    }
}