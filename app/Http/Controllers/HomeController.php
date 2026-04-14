<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Campus;
use App\Models\Order;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products
        $featuredProducts = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }])
            ->latest()
            ->limit(8)
            ->get();

        // Transform products to include price and stock
        $featuredProducts = $featuredProducts->map(function ($product) {
            $studentPrice = $product->prices->where('user_type', 'student')->first();
            $product->display_price = $studentPrice ? $studentPrice->price : 0;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;
            return $product;
        });

        // Get TATUA products
        $tatuaProducts = Product::where('source', 'tatua')
            ->where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('user_type', 'student')->where('is_current', true);
            }])
            ->latest()
            ->limit(4)
            ->get();

        $tatuaProducts = $tatuaProducts->map(function ($product) {
            $price = $product->prices->first();
            $product->display_price = $price ? $price->price : 0;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;
            return $product;
        });

        // Get Bookstalls products
        $bookstallsProducts = Product::where('source', 'bookstalls')
            ->where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('user_type', 'student')->where('is_current', true);
            }])
            ->latest()
            ->limit(4)
            ->get();

        $bookstallsProducts = $bookstallsProducts->map(function ($product) {
            $price = $product->prices->first();
            $product->display_price = $price ? $price->price : 0;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;
            return $product;
        });

        // Get statistics
        $stats = [
            'products' => Product::where('is_active', true)->count(),
            'students' => User::where('user_type', 'student')->count(),
            'campuses' => Campus::count(),
            'orders' => Order::count(),
        ];

        return view('home', compact('featuredProducts', 'tatuaProducts', 'bookstallsProducts', 'stats'));
    }
}
