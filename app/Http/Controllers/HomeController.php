<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products (latest 8)
        $featuredProducts = Product::where('is_active', true)
            ->with(['currentPriceForStudent', 'stock'])
            ->latest()
            ->take(8)
            ->get();

        // Get TATUA products
        $tatuaProducts = Product::where('source', 'tatua')
            ->where('is_active', true)
            ->with(['currentPriceForStudent', 'stock'])
            ->latest()
            ->take(5)
            ->get();

        // Get Bookstalls products
        $bookstallsProducts = Product::where('source', 'bookstalls')
            ->where('is_active', true)
            ->with(['currentPriceForStudent', 'stock'])
            ->latest()
            ->take(5)
            ->get();

        // Get categories
        $categories = ProductCategory::whereNull('parent_id')
            ->with('children')
            ->take(6)
            ->get();

        // Get stats
        $stats = [
            'campuses' => \App\Models\Campus::where('is_active', true)->count(),
            'products' => Product::where('is_active', true)->count(),
            'students' => \App\Models\User::where('user_type', 'student')->count(),
        ];

        return view('home', compact('featuredProducts', 'tatuaProducts', 'bookstallsProducts', 'categories', 'stats'));
    }
}
