<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function getUpdates()
    {
        $products = Product::with('stock')
            ->whereHas('stock', function ($q) {
                $q->where('quantity', '<=', 50); // Only track products with changes
            })
            ->get();

        $data = [];
        foreach ($products as $product) {
            $data[$product->id] = [
                'quantity' => $product->stock_quantity,
                'status' => $product->stock_status
            ];
        }

        return response()->json($data);
    }

    public function getProductStock($product)
    {
        $product = Product::findOrFail($product);

        return response()->json([
            'product_id' => $product->id,
            'quantity' => $product->stock_quantity,
            'status' => $product->stock_status,
            'low_stock_threshold' => $product->low_stock_threshold
        ]);
    }
}
