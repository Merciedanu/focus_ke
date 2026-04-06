<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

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

        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('sku', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy(
                    ProductPrice::select('price')
                        ->whereColumn('product_id', 'products.id')
                        ->where('user_type', auth()->check() ? auth()->user()->user_type : 'student')
                        ->where('is_current', true)
                        ->latest('effective_from'),
                    'asc'
                );
                break;
            case 'price_high':
                $query->orderBy(
                    ProductPrice::select('price')
                        ->whereColumn('product_id', 'products.id')
                        ->where('user_type', auth()->check() ? auth()->user()->user_type : 'student')
                        ->where('is_current', true)
                        ->latest('effective_from'),
                    'desc'
                );
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);

        // Get categories for filter
        $categories = ProductCategory::where('is_active', true)
            ->withCount('products')
            ->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'stock', 'prices' => function ($q) {
            $q->where('is_current', true);
        }])->findOrFail($id);

        // Get related products from same source
        $relatedProducts = Product::where('source', $product->source)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['stock', 'prices' => function ($q) {
                $q->where('is_current', true);
            }])
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
