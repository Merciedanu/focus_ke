<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductPrice;
use App\Models\ProductStock;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Get categories
        $tatuaCategories = ProductCategory::where('source', 'tatua')->get();
        $bookstallsCategories = ProductCategory::where('source', 'bookstalls')->get();

        // Check if categories exist
        if ($tatuaCategories->isEmpty() || $bookstallsCategories->isEmpty()) {
            $this->command->error('Please run ProductCategorySeeder first!');
            return;
        }

        // Sample TATUA Products
        $tatuaProducts = [
            [
                'name' => 'FOCUS Kenya T-Shirt',
                'sku' => 'TAT-TSHIRT-001',
                'price_student' => 800,
                'price_associate' => 1000,
                'stock' => 50,
                'description' => 'Premium quality cotton t-shirt with FOCUS Kenya logo. Perfect for everyday wear and campus events.'
            ],
            [
                'name' => 'FOCUS Hoodie',
                'sku' => 'TAT-HOODIE-001',
                'price_student' => 1500,
                'price_associate' => 1800,
                'stock' => 30,
                'description' => 'Warm and comfortable hoodie with embroidered FOCUS logo. Ideal for cold weather.'
            ],
            [
                'name' => 'FOCUS Cap',
                'sku' => 'TAT-CAP-001',
                'price_student' => 500,
                'price_associate' => 700,
                'stock' => 40,
                'description' => 'Adjustable baseball cap with FOCUS Kenya embroidery. Great for outdoor activities.'
            ],
            [
                'name' => 'FOCUS Mug',
                'sku' => 'TAT-MUG-001',
                'price_student' => 400,
                'price_associate' => 600,
                'stock' => 100,
                'description' => 'Ceramic coffee mug with FOCUS Kenya print. Perfect for your morning coffee.'
            ],
            [
                'name' => 'FOCUS Backpack',
                'sku' => 'TAT-BAG-001',
                'price_student' => 1200,
                'price_associate' => 1500,
                'stock' => 25,
                'description' => 'Durable backpack with FOCUS Kenya logo. Spacious enough for books and laptop.'
            ],
            [
                'name' => 'FOCUS Notebook',
                'sku' => 'TAT-NOTE-001',
                'price_student' => 200,
                'price_associate' => 300,
                'stock' => 200,
                'description' => 'High-quality notebook with FOCUS Kenya cover. Perfect for lecture notes.'
            ],
        ];

        // Sample Bookstalls Products
        $bookstallsProducts = [
            [
                'name' => 'NIV Study Bible',
                'sku' => 'BKS-BIBLE-001',
                'price_student' => 2500,
                'price_associate' => 3000,
                'stock' => 20,
                'description' => 'The NIV Study Bible features a full-color design with comprehensive study notes.'
            ],
            [
                'name' => 'My Utmost for His Highest',
                'sku' => 'BKS-DEVO-001',
                'price_student' => 800,
                'price_associate' => 1000,
                'stock' => 45,
                'description' => 'Classic daily devotional by Oswald Chambers. A timeless guide to spiritual growth.'
            ],
            [
                'name' => 'The Purpose Driven Life',
                'sku' => 'BKS-CL-001',
                'price_student' => 600,
                'price_associate' => 800,
                'stock' => 35,
                'description' => 'Rick Warren\'s bestselling book on discovering God\'s purpose for your life.'
            ],
            [
                'name' => 'Mere Christianity',
                'sku' => 'BKS-TH-001',
                'price_student' => 500,
                'price_associate' => 700,
                'stock' => 40,
                'description' => 'C.S. Lewis\'s classic defense of the Christian faith. Essential reading for every believer.'
            ],
            [
                'name' => 'Jesus Storybook Bible',
                'sku' => 'BKS-KIDS-001',
                'price_student' => 1200,
                'price_associate' => 1500,
                'stock' => 25,
                'description' => 'Every story whispers his name. Beautifully illustrated children\'s Bible.'
            ],
            [
                'name' => 'The Case for Christ',
                'sku' => 'BKS-GIFT-001',
                'price_student' => 700,
                'price_associate' => 900,
                'stock' => 30,
                'description' => 'Lee Strobel\'s journalistic investigation into the evidence for Jesus.'
            ],
        ];

        // Create TATUA Products
        $tatuaIndex = 0;
        foreach ($tatuaProducts as $productData) {
            // Get category using index, but ensure we don't go out of bounds
            $categoryIndex = $tatuaIndex % count($tatuaCategories);
            $category = $tatuaCategories[$categoryIndex];

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $productData['name'],
                'sku' => $productData['sku'],
                'description' => $productData['description'],
                'source' => 'tatua',
                'low_stock_threshold' => 10,
                'is_active' => true,
            ]);

            // Create prices
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $productData['price_student'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $productData['price_associate'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            // Create stock
            ProductStock::create([
                'product_id' => $product->id,
                'quantity' => $productData['stock'],
                'last_restocked' => now(),
            ]);

            $tatuaIndex++;
            $this->command->info("Created TATUA product: {$productData['name']}");
        }

        // Create Bookstalls Products
        $bookstallsIndex = 0;
        foreach ($bookstallsProducts as $productData) {
            // Get category using index, but ensure we don't go out of bounds
            $categoryIndex = $bookstallsIndex % count($bookstallsCategories);
            $category = $bookstallsCategories[$categoryIndex];

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $productData['name'],
                'sku' => $productData['sku'],
                'description' => $productData['description'],
                'source' => 'bookstalls',
                'low_stock_threshold' => 10,
                'is_active' => true,
            ]);

            // Create prices
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $productData['price_student'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $productData['price_associate'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            // Create stock
            ProductStock::create([
                'product_id' => $product->id,
                'quantity' => $productData['stock'],
                'last_restocked' => now(),
            ]);

            $bookstallsIndex++;
            $this->command->info("Created Bookstalls product: {$productData['name']}");
        }

        $this->command->info('✓ Product seeding completed successfully!');
        $this->command->info('Total products created: ' . (count($tatuaProducts) + count($bookstallsProducts)));
    }
}
