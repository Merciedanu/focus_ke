<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductPrice;
use App\Models\ProductStock;
use App\Models\StockMovement;
use App\Models\LowStockAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'stock']);

        // Filter by source
        if ($request->has('source') && in_array($request->source, ['tatua', 'bookstalls'])) {
            $query->where('source', $request->source);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $sources = ['tatua' => 'TATUA', 'bookstalls' => 'Bookstalls'];

        return view('admin.products.index', compact('products', 'sources'));
    }

    public function create()
    {
        $categories = ProductCategory::where('is_active', true)->get();
        $sources = ['tatua' => 'TATUA', 'bookstalls' => 'Bookstalls'];

        return view('admin.products.create', compact('categories', 'sources'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|unique:products,sku',
            'description' => 'nullable|string',
            'source' => 'required|in:tatua,bookstalls',
            'low_stock_threshold' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'associate_price' => 'required|numeric|min:0', // Only associate price required now
            'initial_stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            if (empty($validated['sku'])) {
                $validated['sku'] = $this->generateSku($validated['name'], $validated['source']);
            }

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $this->uploadImage($request->file('image'));
            }

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'sku' => $validated['sku'],
                'description' => $validated['description'],
                'source' => $validated['source'],
                'low_stock_threshold' => $validated['low_stock_threshold'],
                'is_active' => $validated['is_active'] ?? true,
                'image' => $imagePath,
            ]);

            // Calculate student price (30% discount)
            $studentPrice = round($validated['associate_price'] * 0.7, 2);

            // Create student price (auto-calculated)
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $studentPrice,
                'effective_from' => now(),
                'is_current' => true,
            ]);

            // Create associate price
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $validated['associate_price'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            ProductStock::create([
                'product_id' => $product->id,
                'quantity' => $validated['initial_stock'],
                'last_restocked' => $validated['initial_stock'] > 0 ? now() : null,
            ]);

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully! Student price auto-calculated with 30% discount.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating product: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::where('is_active', true)->get();
        $sources = ['tatua' => 'TATUA', 'bookstalls' => 'Bookstalls'];

        $associatePrice = $product->prices()
            ->where('user_type', 'associate')
            ->where('is_current', true)
            ->first();

        return view('admin.products.edit', compact('product', 'categories', 'sources', 'associatePrice'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'source' => 'required|in:tatua,bookstalls',
            'low_stock_threshold' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'associate_price' => 'required|numeric|min:0', // Only associate price
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            if ($request->hasFile('image')) {
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $imagePath = $this->uploadImage($request->file('image'));
                $product->image = $imagePath;
            }

            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'],
                'source' => $validated['source'],
                'low_stock_threshold' => $validated['low_stock_threshold'],
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // Deactivate old prices
            ProductPrice::where('product_id', $product->id)
                ->where('is_current', true)
                ->update(['is_current' => false, 'effective_to' => now()]);

            // Calculate student price (30% discount)
            $studentPrice = round($validated['associate_price'] * 0.7, 2);

            // Create new student price (auto-calculated)
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $studentPrice,
                'effective_from' => now(),
                'is_current' => true,
            ]);

            // Create new associate price
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $validated['associate_price'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully! Student price auto-calculated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating product: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Cannot delete product with existing orders.');
        }

        DB::beginTransaction();

        try {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->prices()->delete();
            $product->stock()->delete();
            $product->stockMovements()->delete();
            $product->lowStockAlerts()->delete();
            $product->delete();

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    public function stock(Product $product)
    {
        $stockMovements = $product->stockMovements()
            ->with('performer')
            ->orderBy('performed_at', 'desc')
            ->paginate(20);

        return view('admin.products.stock', compact('product', 'stockMovements'));
    }

    public function addStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $stock = $product->stock;
            $oldQuantity = $stock->quantity;
            $newQuantity = $oldQuantity + $validated['quantity'];

            $stock->update([
                'quantity' => $newQuantity,
                'last_restocked' => now(),
            ]);

            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => $validated['quantity'],
                'previous_stock' => $oldQuantity,
                'new_stock' => $newQuantity,
                'movement_type' => 'received',
                'reference_type' => 'restock',
                'reference_id' => $product->id,
                'performed_by' => auth()->id(),
                'notes' => $validated['notes'] ?? 'Stock added by admin',
                'performed_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('admin.products.stock', $product)
                ->with('success', 'Stock added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error adding stock: ' . $e->getMessage());
        }
    }

    public function adjustStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0',
            'notes' => 'required|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $stock = $product->stock;
            $oldQuantity = $stock->quantity;
            $newQuantity = $validated['quantity'];
            $quantityChange = $newQuantity - $oldQuantity;

            $stock->update(['quantity' => $newQuantity]);

            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => $quantityChange,
                'previous_stock' => $oldQuantity,
                'new_stock' => $newQuantity,
                'movement_type' => 'adjusted',
                'reference_type' => 'adjustment',
                'reference_id' => $product->id,
                'performed_by' => auth()->id(),
                'notes' => $validated['notes'],
                'performed_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('admin.products.stock', $product)
                ->with('success', 'Stock adjusted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error adjusting stock: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        $status = $product->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.products.index')->with('success', "Product {$status} successfully!");
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
        ]);

        $products = Product::whereIn('id', $validated['products'])->get();
        $deletedCount = 0;

        foreach ($products as $product) {
            if ($product->orderItems()->exists()) {
                continue;
            }

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->prices()->delete();
            $product->stock()->delete();
            $product->stockMovements()->delete();
            $product->delete();
            $deletedCount++;
        }

        return redirect()->route('admin.products.index')
            ->with('success', "Deleted {$deletedCount} products.");
    }

    // Helper Methods
    private function generateSku($name, $source)
    {
        $prefix = $source === 'tatua' ? 'TAT' : 'BKS';
        $base = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 5));
        $random = strtoupper(substr(uniqid(), -4));
        $sku = $prefix . '-' . $base . '-' . $random;

        while (Product::where('sku', $sku)->exists()) {
            $random = strtoupper(substr(uniqid(), -4));
            $sku = $prefix . '-' . $base . '-' . $random;
        }

        return $sku;
    }

    private function uploadImage($file)
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('products', $filename, 'public');
    }
}
