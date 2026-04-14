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

        // Sample TATUA Products (with Associate prices only)
        $tatuaProducts = [
            [
                'name' => 'FOCUS Kenya T-Shirt',
                'sku' => 'TAT-TSHIRT-001',
                'associate_price' => 1000,
                'stock' => 50,
                'description' => 'Premium quality cotton t-shirt with FOCUS Kenya logo. Perfect for everyday wear and campus events.'
            ],
            [
                'name' => 'FOCUS Hoodie',
                'sku' => 'TAT-HOODIE-001',
                'associate_price' => 1800,
                'stock' => 30,
                'description' => 'Warm and comfortable hoodie with embroidered FOCUS logo. Ideal for cold weather.'
            ],
            [
                'name' => 'FOCUS Cap',
                'sku' => 'TAT-CAP-001',
                'associate_price' => 700,
                'stock' => 40,
                'description' => 'Adjustable baseball cap with FOCUS Kenya embroidery. Great for outdoor activities.'
            ],
            [
                'name' => 'FOCUS Mug',
                'sku' => 'TAT-MUG-001',
                'associate_price' => 600,
                'stock' => 100,
                'description' => 'Ceramic coffee mug with FOCUS Kenya print. Perfect for your morning coffee.'
            ],
            [
                'name' => 'FOCUS Backpack',
                'sku' => 'TAT-BAG-001',
                'associate_price' => 1500,
                'stock' => 25,
                'description' => 'Durable backpack with FOCUS Kenya logo. Spacious enough for books and laptop.'
            ],
            [
                'name' => 'FOCUS Notebook',
                'sku' => 'TAT-NOTE-001',
                'associate_price' => 300,
                'stock' => 200,
                'description' => 'High-quality notebook with FOCUS Kenya cover. Perfect for lecture notes.'
            ],
        ];

        // Sample Bookstalls Products (with Associate prices only)
        $bookstallsProducts = [
            [
                'name' => 'NIV Study Bible',
                'sku' => 'BKS-BIBLE-001',
                'associate_price' => 3000,
                'stock' => 20,
                'description' => 'The NIV Study Bible features a full-color design with comprehensive study notes.'
            ],
            [
                'name' => 'My Utmost for His Highest',
                'sku' => 'BKS-DEVO-001',
                'associate_price' => 1000,
                'stock' => 45,
                'description' => 'Classic daily devotional by Oswald Chambers. A timeless guide to spiritual growth.'
            ],
            [
                'name' => 'The Purpose Driven Life',
                'sku' => 'BKS-CL-001',
                'associate_price' => 800,
                'stock' => 35,
                'description' => 'Rick Warren\'s bestselling book on discovering God\'s purpose for your life.'
            ],
            [
                'name' => 'Mere Christianity',
                'sku' => 'BKS-TH-001',
                'associate_price' => 700,
                'stock' => 40,
                'description' => 'C.S. Lewis\'s classic defense of the Christian faith. Essential reading for every believer.'
            ],
            [
                'name' => 'Jesus Storybook Bible',
                'sku' => 'BKS-KIDS-001',
                'associate_price' => 1500,
                'stock' => 25,
                'description' => 'Every story whispers his name. Beautifully illustrated children\'s Bible.'
            ],
            [
                'name' => 'The Case for Christ',
                'sku' => 'BKS-GIFT-001',
                'associate_price' => 900,
                'stock' => 30,
                'description' => 'Lee Strobel\'s journalistic investigation into the evidence for Jesus.'
            ],
        ];

        // Create TATUA Products
        $tatuaIndex = 0;
        foreach ($tatuaProducts as $productData) {
            $categoryIndex = $tatuaIndex % count($tatuaCategories);
            $category = $tatuaCategories[$categoryIndex];

            // Calculate student price (30% discount)
            $studentPrice = round($productData['associate_price'] * 0.7, 2);

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $productData['name'],
                'sku' => $productData['sku'],
                'description' => $productData['description'],
                'source' => 'tatua',
                'low_stock_threshold' => 10,
                'is_active' => true,
            ]);

            // Create student price (auto-calculated)
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $studentPrice,
                'effective_from' => now(),
                'is_current' => true,
            ]);

            // Create associate price
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $productData['associate_price'],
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
            $this->command->info("Created TATUA product: {$productData['name']} (Student: KSh {$studentPrice}, Associate: KSh {$productData['associate_price']})");
        }

        // Create Bookstalls Products
        $bookstallsIndex = 0;
        foreach ($bookstallsProducts as $productData) {
            $categoryIndex = $bookstallsIndex % count($bookstallsCategories);
            $category = $bookstallsCategories[$categoryIndex];

            // Calculate student price (30% discount)
            $studentPrice = round($productData['associate_price'] * 0.7, 2);

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $productData['name'],
                'sku' => $productData['sku'],
                'description' => $productData['description'],
                'source' => 'bookstalls',
                'low_stock_threshold' => 10,
                'is_active' => true,
            ]);

            // Create student price (auto-calculated)
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $studentPrice,
                'effective_from' => now(),
                'is_current' => true,
            ]);

            // Create associate price
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $productData['associate_price'],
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
            $this->command->info("Created Bookstalls product: {$productData['name']} (Student: KSh {$studentPrice}, Associate: KSh {$productData['associate_price']})");
        }

        $this->command->info('✓ Product seeding completed successfully!');
        $this->command->info('Total products created: ' . (count($tatuaProducts) + count($bookstallsProducts)));
        $this->command->info('✓ Student prices auto-calculated with 30% discount from associate prices');
    }
}
