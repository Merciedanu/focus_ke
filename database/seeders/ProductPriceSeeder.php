<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductPrice;

class ProductPriceSeeder extends Seeder
{
    public function run()
    {
        $products = Product::all();

        $prices = [
            1 => ['student' => 800, 'associate' => 1000],   // FOCUS T-Shirt
            2 => ['student' => 1500, 'associate' => 1800],  // FOCUS Hoodie
            3 => ['student' => 500, 'associate' => 700],    // FOCUS Cap
            4 => ['student' => 400, 'associate' => 600],    // FOCUS Mug
            5 => ['student' => 1200, 'associate' => 1500],  // FOCUS Backpack
            6 => ['student' => 200, 'associate' => 300],    // FOCUS Notebook
            7 => ['student' => 2500, 'associate' => 3000],  // NIV Study Bible
            8 => ['student' => 800, 'associate' => 1000],   // My Utmost for His Highest
            9 => ['student' => 600, 'associate' => 800],    // The Purpose Driven Life
            10 => ['student' => 500, 'associate' => 700],   // Mere Christianity
            11 => ['student' => 1200, 'associate' => 1500], // Jesus Storybook Bible
            12 => ['student' => 700, 'associate' => 900],   // The Case for Christ
        ];

        foreach ($products as $product) {
            if (isset($prices[$product->id])) {
                // Student price
                ProductPrice::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'user_type' => 'student',
                        'is_current' => true
                    ],
                    [
                        'price' => $prices[$product->id]['student'],
                        'effective_from' => now()->startOfYear(),
                        'effective_to' => null,
                        'is_current' => true
                    ]
                );

                // Associate price
                ProductPrice::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'user_type' => 'associate',
                        'is_current' => true
                    ],
                    [
                        'price' => $prices[$product->id]['associate'],
                        'effective_from' => now()->startOfYear(),
                        'effective_to' => null,
                        'is_current' => true
                    ]
                );
            }
        }

        $this->command->info('Product prices seeded successfully!');
    }
}
