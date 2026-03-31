<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('is_active', true)
            ->with(['currentPriceForStudent', 'stock', 'category'])
            ->latest()
            ->paginate(20);

        return view('products.index', compact('products'));
    }

    public function bySource($source, Request $request)
    {
        $products = Product::where('source', $source)
            ->where('is_active', true)
            ->with(['currentPriceForStudent', 'stock', 'category'])
            ->latest()
            ->paginate(20);

        return view('products.index', compact('products', 'source'));
    }

    public function show($id)
    {
        $product = Product::with(['currentPriceForStudent', 'currentPriceForAssociate', 'stock', 'category', 'images'])
            ->findOrFail($id);

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
