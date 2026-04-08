<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductStock;

class ProductStockSeeder extends Seeder
{
    public function run()
    {
        $products = Product::all();

        foreach ($products as $product) {
            ProductStock::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'quantity' => rand(10, 100),
                    'last_restocked' => now()
                ]
            );
        }
    }
}
