<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of products (Public)
     * All products from TATUA and Bookstalls database
     */
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }]);

        // Filter by source (TATUA or Bookstalls)
        if ($request->has('source') && in_array($request->source, ['tatua', 'bookstalls'])) {
            $query->where('source', $request->source);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(12);

        // Transform products to include price and stock info
        $products->getCollection()->transform(function ($product) {
            $userType = auth()->check() ? auth()->user()->user_type : 'guest';

            // Use the model's display_price attribute
            $product->display_price = $product->display_price;
            $product->associate_price = $product->associate_price;
            $product->student_price = $product->student_price;
            $product->savings = $product->savings;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;

            return $product;
        });

        return view('products.index', compact('products'));
    }

    /**
     * Display the specified product (Public)
     */
    public function show($id)
    {
        $product = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }, 'category'])
            ->findOrFail($id);

        $product->display_price = $product->display_price;
        $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;

        // Get related products (same source)
        $relatedProducts = Product::where('source', $product->source)
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }])
            ->limit(4)
            ->get();

        $relatedProducts = $relatedProducts->map(function ($related) {
            $related->display_price = $related->display_price;
            $related->stock_quantity = $related->stock ? $related->stock->quantity : 0;
            return $related;
        });

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Get product stock via API (for AJAX calls)
     */
    public function getStock($id)
    {
        $product = Product::with('stock')->findOrFail($id);
        $cart = session()->get('cart', []);
        $reservedQty = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;

        $dbStock = $product->stock ? $product->stock->quantity : 0;
        $availableStock = $dbStock - $reservedQty;

        return response()->json([
            'success' => true,
            'stock' => $availableStock,
            'total_stock' => $dbStock,
            'reserved_stock' => $reservedQty,
            'stock_text' => $availableStock <= 0 ? 'Out of Stock' : ($availableStock <= 5 ? 'Low Stock' : 'In Stock'),
            'stock_class' => $availableStock <= 0 ? 'bg-red-500' : ($availableStock <= 5 ? 'bg-yellow-500' : 'bg-green-500')
        ]);
    }

    /**
     * Get product price via API
     */
    public function getPrice($id)
    {
        $product = Product::findOrFail($id);
        $price = $product->display_price;

        return response()->json([
            'success' => true,
            'price' => $price,
            'formatted_price' => 'KSh ' . number_format($price, 2)
        ]);
    }
}
