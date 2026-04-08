<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'stock', 'prices'])
            ->where('is_active', true);

        // Filter by source
        if ($request->has('source') && in_array($request->source, ['tatua', 'bookstalls'])) {
            $query->where('source', $request->source);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12);

        // Get cart count
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('products.index', compact('products', 'cartCount'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'stock', 'prices' => function ($q) {
            $q->where('is_current', true);
        }])->findOrFail($id);

        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('products.show', compact('product', 'cartCount'));
    }
}
