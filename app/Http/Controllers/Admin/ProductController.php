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
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'stock', 'prices' => function ($q) {
            $q->where('is_current', true);
        }]);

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
            } elseif ($request->status === 'low_stock') {
                $query->lowStock();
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

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'stock_low':
                $query->orderBy(
                    ProductStock::select('quantity')
                        ->whereColumn('product_id', 'products.id'),
                    'asc'
                );
                break;
            case 'stock_high':
                $query->orderBy(
                    ProductStock::select('quantity')
                        ->whereColumn('product_id', 'products.id'),
                    'desc'
                );
                break;
        }

        $products = $query->paginate(20)->withQueryString();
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
            'student_price' => 'required|numeric|min:0',
            'associate_price' => 'required|numeric|min:0',
            'initial_stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Generate SKU if not provided
            if (empty($validated['sku'])) {
                $validated['sku'] = $this->generateSku($validated['name'], $validated['source']);
            }

            // Handle image upload
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $this->uploadImage($request->file('image'), $validated['sku']);
            }

            // Create product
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

            // Create prices
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $validated['student_price'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $validated['associate_price'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            // Create stock
            $stock = ProductStock::create([
                'product_id' => $product->id,
                'quantity' => $validated['initial_stock'],
                'last_restocked' => $validated['initial_stock'] > 0 ? now() : null,
            ]);

            // Create stock movement record
            if ($validated['initial_stock'] > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'quantity_change' => $validated['initial_stock'],
                    'previous_stock' => 0,
                    'new_stock' => $validated['initial_stock'],
                    'movement_type' => 'received',
                    'reference_type' => 'restock',
                    'reference_id' => $product->id,
                    'performed_by' => auth()->id(),
                    'notes' => 'Initial stock setup',
                    'performed_at' => now(),
                ]);

                // Check low stock alert
                if ($validated['initial_stock'] <= $validated['low_stock_threshold']) {
                    $this->createLowStockAlert($product, $validated['initial_stock']);
                }
            }

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating product: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::where('is_active', true)->get();
        $sources = ['tatua' => 'TATUA', 'bookstalls' => 'Bookstalls'];

        $studentPrice = $product->prices()
            ->where('user_type', 'student')
            ->where('is_current', true)
            ->first();

        $associatePrice = $product->prices()
            ->where('user_type', 'associate')
            ->where('is_current', true)
            ->first();

        return view('admin.products.edit', compact('product', 'categories', 'sources', 'studentPrice', 'associatePrice'));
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
            'student_price' => 'required|numeric|min:0',
            'associate_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }

                $validated['image'] = $this->uploadImage($request->file('image'), $product->sku);
            }

            // Update product
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'],
                'source' => $validated['source'],
                'low_stock_threshold' => $validated['low_stock_threshold'],
                'is_active' => $validated['is_active'] ?? true,
                'image' => $validated['image'] ?? $product->image,
            ]);

            // Update prices - mark old ones as not current
            ProductPrice::where('product_id', $product->id)
                ->where('is_current', true)
                ->update(['is_current' => false, 'effective_to' => now()]);

            // Create new prices
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $validated['student_price'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $validated['associate_price'],
                'effective_from' => now(),
                'is_current' => true,
            ]);

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating product: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        // Check if product has orders
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Cannot delete product with existing orders. You can deactivate it instead.');
        }

        DB::beginTransaction();

        try {
            // Delete image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Delete related records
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

            // Update stock
            $stock->update([
                'quantity' => $newQuantity,
                'last_restocked' => now(),
            ]);

            // Create stock movement record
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

            // Check and resolve low stock alert
            if ($newQuantity > $product->low_stock_threshold) {
                $this->resolveLowStockAlert($product);
            } else {
                $this->createLowStockAlert($product, $newQuantity);
            }

            DB::commit();

            return redirect()->route('admin.products.stock', $product)
                ->with('success', 'Stock added successfully! Current stock: ' . $newQuantity);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error adding stock: ' . $e->getMessage());
        }
    }

    public function adjustStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'new_quantity' => 'required|integer|min:0',
            'notes' => 'required|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $stock = $product->stock;
            $oldQuantity = $stock->quantity;
            $newQuantity = $validated['new_quantity'];
            $quantityChange = $newQuantity - $oldQuantity;

            // Update stock
            $stock->update(['quantity' => $newQuantity]);

            // Create stock movement record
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

            // Check low stock alert
            if ($newQuantity <= $product->low_stock_threshold) {
                $this->createLowStockAlert($product, $newQuantity);
            } else {
                $this->resolveLowStockAlert($product);
            }

            DB::commit();

            return redirect()->route('admin.products.stock', $product)
                ->with('success', 'Stock adjusted successfully! New stock: ' . $newQuantity);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error adjusting stock: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        $status = $product->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.products.index')
            ->with('success', "Product {$status} successfully!");
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
        ]);

        $products = Product::whereIn('id', $validated['products'])->get();
        $deletedCount = 0;
        $errorCount = 0;

        foreach ($products as $product) {
            if ($product->orderItems()->exists()) {
                $errorCount++;
                continue;
            }

            // Delete image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->prices()->delete();
            $product->stock()->delete();
            $product->stockMovements()->delete();
            $product->delete();
            $deletedCount++;
        }

        $message = "Deleted {$deletedCount} products.";
        if ($errorCount > 0) {
            $message .= " Skipped {$errorCount} products with existing orders.";
        }

        return redirect()->route('admin.products.index')
            ->with('success', $message);
    }

    // Helper Methods
    private function generateSku($name, $source)
    {
        $prefix = $source === 'tatua' ? 'TAT' : 'BKS';
        $base = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 5));
        $random = strtoupper(substr(uniqid(), -4));

        $sku = $prefix . '-' . $base . '-' . $random;

        // Ensure uniqueness
        while (Product::where('sku', $sku)->exists()) {
            $random = strtoupper(substr(uniqid(), -4));
            $sku = $prefix . '-' . $base . '-' . $random;
        }

        return $sku;
    }

    private function uploadImage($image, $sku)
    {
        $imageName = time() . '_' . $sku . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('products', $imageName, 'public');

        // Resize image
        $img = Image::make(Storage::disk('public')->path($path));
        $img->resize(500, 500, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $img->save();

        return $path;
    }

    private function createLowStockAlert($product, $currentStock)
    {
        $alert = $product->lowStockAlerts()
            ->where('status', 'new')
            ->orWhere('status', 'acknowledged')
            ->first();

        if (!$alert) {
            $product->lowStockAlerts()->create([
                'current_stock' => $currentStock,
                'threshold' => $product->low_stock_threshold,
                'status' => 'new',
            ]);
        } else {
            $alert->update(['current_stock' => $currentStock]);
        }
    }

    private function resolveLowStockAlert($product)
    {
        $product->lowStockAlerts()
            ->where('status', '!=', 'resolved')
            ->update([
                'status' => 'resolved',
                'resolved_by' => auth()->id(),
                'resolved_at' => now(),
            ]);
    }
}
