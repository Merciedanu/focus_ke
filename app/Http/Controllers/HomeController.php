<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products (TATUA)
        $featuredTatua = Product::with(['stock', 'prices' => function ($q) {
            $q->where('user_type', 'student')->where('is_current', true);
        }])
            ->where('source', 'tatua')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Get featured products (Bookstalls)
        $featuredBooks = Product::with(['stock', 'prices' => function ($q) {
            $q->where('user_type', 'student')->where('is_current', true);
        }])
            ->where('source', 'bookstalls')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Get statistics
        $stats = [
            'products' => Product::where('is_active', true)->count(),
            'students' => \App\Models\User::where('user_type', 'student')->count(),
            'campuses' => \App\Models\Campus::count(),
            'orders' => \App\Models\Order::count(),
        ];

        return view('home', compact('featuredTatua', 'featuredBooks', 'stats'));
    }
}
