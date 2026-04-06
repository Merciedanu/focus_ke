<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }])
            ->latest()
            ->limit(8)
            ->get();

        $tatuaProducts = Product::where('source', 'tatua')
            ->where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }])
            ->latest()
            ->limit(4)
            ->get();

        $bookstallsProducts = Product::where('source', 'bookstalls')
            ->where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }])
            ->latest()
            ->limit(4)
            ->get();

        return view('home', compact('featuredProducts', 'tatuaProducts', 'bookstallsProducts'));
    }
}
