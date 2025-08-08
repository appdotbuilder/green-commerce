<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\FlashSale;
use App\Models\FlashSaleProduct;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing categories and branches
        $categories = ProductCategory::all();
        $branches = Branch::all();

        if ($categories->isEmpty() || $branches->isEmpty()) {
            $this->command->error('Please run RoleSeeder, BranchSeeder, and ProductCategorySeeder first!');
            return;
        }

        // Create sample products
        $this->command->info('Creating sample products...');
        
        $sampleProducts = [
            [
                'name' => 'iPhone 15 Pro Max 256GB',
                'category' => 'smartphones',
                'price' => 18999000,
                'discount_price' => 17999000,
                'description' => 'iPhone terbaru dengan teknologi A17 Pro chip dan kamera canggih.',
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'category' => 'smartphones',
                'price' => 16999000,
                'discount_price' => null,
                'description' => 'Smartphone flagship Samsung dengan S Pen dan kamera 200MP.',
            ],
            [
                'name' => 'MacBook Air M3 13 inch',
                'category' => 'laptops',
                'price' => 19999000,
                'discount_price' => 18499000,
                'description' => 'Laptop ultra-thin dengan performa tinggi dan daya tahan baterai luar biasa.',
            ],
            [
                'name' => 'ASUS ROG Strix Gaming Laptop',
                'category' => 'laptops',
                'price' => 25999000,
                'discount_price' => null,
                'description' => 'Laptop gaming dengan RTX 4060 dan processor Intel Core i7.',
            ],
            [
                'name' => 'Kemeja Formal Pria Slim Fit',
                'category' => 'mens-fashion',
                'price' => 299000,
                'discount_price' => 199000,
                'description' => 'Kemeja formal dengan bahan cotton premium dan cutting slim fit.',
            ],
            [
                'name' => 'Dress Elegant Wanita',
                'category' => 'womens-fashion',
                'price' => 449000,
                'discount_price' => 349000,
                'description' => 'Dress elegant untuk acara formal dengan desain modern.',
            ],
            [
                'name' => 'Smart TV 55 inch 4K UHD',
                'category' => 'electronics',
                'price' => 7999000,
                'discount_price' => 6999000,
                'description' => 'Smart TV dengan resolusi 4K dan akses ke berbagai streaming platform.',
            ],
            [
                'name' => 'Air Fryer Digital 5L',
                'category' => 'home-living',
                'price' => 899000,
                'discount_price' => 699000,
                'description' => 'Air fryer dengan kontrol digital dan kapasitas 5 liter.',
            ],
            [
                'name' => 'Sepatu Running Nike Air Max',
                'category' => 'sports-outdoor',
                'price' => 1299000,
                'discount_price' => 999000,
                'description' => 'Sepatu running dengan teknologi Air Max untuk kenyamanan maksimal.',
            ],
            [
                'name' => 'Tas Ransel Laptop Anti Theft',
                'category' => 'electronics',
                'price' => 389000,
                'discount_price' => 299000,
                'description' => 'Tas ransel dengan fitur anti theft dan compartment laptop.',
            ],
        ];

        foreach ($sampleProducts as $productData) {
            $category = ProductCategory::where('slug', $productData['category'])->first();
            if (!$category) {
                $category = $categories->first();
            }

            $branch = $branches->random();
            $discountPercentage = 0;
            
            if ($productData['discount_price']) {
                $discountPercentage = round((($productData['price'] - $productData['discount_price']) / $productData['price']) * 100, 2);
            }

            Product::create([
                'name' => $productData['name'],
                'slug' => \Illuminate\Support\Str::slug($productData['name']) . '-' . \Illuminate\Support\Str::random(6),
                'description' => $productData['description'],
                'short_description' => substr($productData['description'], 0, 100) . '...',
                'category_id' => $category->id,
                'branch_id' => $branch->id,
                'barcode' => fake()->unique()->numerify('##########'),
                'internal_code' => fake()->unique()->bothify('PRD-####-????'),
                'sku' => fake()->unique()->bothify('SKU-########'),
                'size_code' => fake()->randomElement(['S', 'M', 'L', 'XL', null]),
                'uom_code' => 'PCS',
                'quantity_code' => 1,
                'price' => $productData['price'],
                'discount_price' => $productData['discount_price'],
                'discount_percentage' => $discountPercentage,
                'status' => 'Y',
                'images' => ['products/sample-' . random_int(1, 3) . '.jpg'],
                'stock_quantity' => random_int(10, 100),
                'min_stock' => 10,
                'track_stock' => true,
            ]);
        }

        // Create flash sales
        $this->command->info('Creating flash sales...');
        
        $flashSale = FlashSale::create([
            'name' => 'Super Sale Elektronik',
            'slug' => 'super-sale-elektronik-' . \Illuminate\Support\Str::random(6),
            'description' => 'Flash sale elektronik dengan diskon hingga 50%! Jangan sampai terlewat!',
            'banner_image' => 'flash-sales/electronics-banner.jpg',
            'start_date' => now()->subHours(1),
            'end_date' => now()->addDays(2),
            'is_active' => true,
            'max_quantity_per_user' => 3,
        ]);

        // Add products to flash sale
        $electronicsProducts = Product::whereHas('category', function ($query) {
            $query->whereIn('slug', ['smartphones', 'laptops', 'electronics']);
        })->limit(5)->get();

        foreach ($electronicsProducts as $product) {
            $originalPrice = $product->price;
            $flashDiscount = random_int(15, 40);
            $flashPrice = $originalPrice * (1 - $flashDiscount / 100);

            FlashSaleProduct::create([
                'flash_sale_id' => $flashSale->id,
                'product_id' => $product->id,
                'original_price' => $originalPrice,
                'flash_price' => $flashPrice,
                'discount_percentage' => $flashDiscount,
                'max_quantity' => random_int(10, 50),
                'sold_quantity' => random_int(0, 5),
                'is_active' => true,
            ]);
        }

        $this->command->info('Sample data created successfully!');
    }
}