<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function getStock($id)
    {
        $product = Product::with('stock')->find($id);
        $cart = session()->get('cart', []);
        $reservedQty = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;

        $dbStock = $product && $product->stock ? $product->stock->quantity : 0;
        $availableStock = $dbStock - $reservedQty;

        return response()->json([
            'success' => true,
            'product_id' => $id,
            'available_stock' => $availableStock,
            'total_stock' => $dbStock,
            'reserved_stock' => $reservedQty,
            'stock_text' => $availableStock <= 0 ? 'Out of Stock' : ($availableStock <= 5 ? 'Low Stock' : 'In Stock'),
            'stock_class' => $availableStock <= 0 ? 'bg-red-500' : ($availableStock <= 5 ? 'bg-yellow-500' : 'bg-green-500')
        ]);
    }

    public function getMultipleStocks(Request $request)
    {
        $productIds = $request->input('product_ids', []);
        $cart = session()->get('cart', []);
        $stocks = [];

        foreach ($productIds as $id) {
            $product = Product::with('stock')->find($id);
            $reservedQty = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
            $dbStock = $product && $product->stock ? $product->stock->quantity : 0;
            $availableStock = $dbStock - $reservedQty;

            $stocks[$id] = [
                'available_stock' => $availableStock,
                'total_stock' => $dbStock,
                'reserved_stock' => $reservedQty,
                'stock_text' => $availableStock <= 0 ? 'Out of Stock' : ($availableStock <= 5 ? 'Low Stock' : 'In Stock'),
                'stock_class' => $availableStock <= 0 ? 'bg-red-500' : ($availableStock <= 5 ? 'bg-yellow-500' : 'bg-green-500')
            ];
        }

        return response()->json([
            'success' => true,
            'stocks' => $stocks
        ]);
    }

    public function getLowStockAlerts()
    {
        $lowStockProducts = Product::whereHas('stock', function ($q) {
            $q->where('quantity', '<=', 5)->where('quantity', '>', 0);
        })->with('stock')->get();

        $outOfStockProducts = Product::whereHas('stock', function ($q) {
            $q->where('quantity', '<=', 0);
        })->with('stock')->get();

        return response()->json([
            'success' => true,
            'low_stock' => $lowStockProducts,
            'out_of_stock' => $outOfStockProducts,
            'low_stock_count' => $lowStockProducts->count(),
            'out_of_stock_count' => $outOfStockProducts->count()
        ]);
    }
}
