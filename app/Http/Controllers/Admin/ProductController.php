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
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'stock', 'currentPriceForStudent', 'currentPriceForAssociate'])
            ->latest()
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategory::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'source' => 'required|in:tatua,bookstalls',
            'description' => 'nullable|string',
            'low_stock_threshold' => 'integer|min:1',
            'student_price' => 'required|numeric|min:0',
            'associate_price' => 'required|numeric|min:0',
            'initial_stock' => 'integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        // Generate SKU
        $sku = strtoupper(Str::slug($request->source . '-' . $request->name)) . '-' . Str::random(5);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Create product
        $product = Product::create([
            'name' => $request->name,
            'sku' => $sku,
            'category_id' => $request->category_id,
            'source' => $request->source,
            'description' => $request->description,
            'low_stock_threshold' => $request->low_stock_threshold ?? 5,
            'image' => $imagePath,
            'is_active' => $request->is_active ?? true,
        ]);

        // Create student price
        ProductPrice::create([
            'product_id' => $product->id,
            'user_type' => 'student',
            'price' => $request->student_price,
            'effective_from' => now(),
            'is_current' => true,
        ]);

        // Create associate price
        ProductPrice::create([
            'product_id' => $product->id,
            'user_type' => 'associate',
            'price' => $request->associate_price,
            'effective_from' => now(),
            'is_current' => true,
        ]);

        // Create initial stock
        ProductStock::create([
            'product_id' => $product->id,
            'quantity' => $request->initial_stock ?? 0,
            'last_restocked' => $request->initial_stock > 0 ? now() : null,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::where('is_active', true)->get();
        $studentPrice = $product->currentPriceForStudent;
        $associatePrice = $product->currentPriceForAssociate;

        return view('admin.products.edit', compact('product', 'categories', 'studentPrice', 'associatePrice'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'source' => 'required|in:tatua,bookstalls',
            'description' => 'nullable|string',
            'low_stock_threshold' => 'integer|min:1',
            'student_price' => 'required|numeric|min:0',
            'associate_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        // Update product
        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'source' => $request->source,
            'description' => $request->description,
            'low_stock_threshold' => $request->low_stock_threshold ?? 5,
            'is_active' => $request->is_active ?? true,
        ]);

        // Update prices
        $studentPrice = $product->currentPriceForStudent;
        if ($studentPrice) {
            $studentPrice->update([
                'price' => $request->student_price,
                'effective_from' => now(),
            ]);
        } else {
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'student',
                'price' => $request->student_price,
                'effective_from' => now(),
                'is_current' => true,
            ]);
        }

        $associatePrice = $product->currentPriceForAssociate;
        if ($associatePrice) {
            $associatePrice->update([
                'price' => $request->associate_price,
                'effective_from' => now(),
            ]);
        } else {
            ProductPrice::create([
                'product_id' => $product->id,
                'user_type' => 'associate',
                'price' => $request->associate_price,
                'effective_from' => now(),
                'is_current' => true,
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        // Delete image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    public function stock(Product $product)
    {
        $stockMovements = $product->stockMovements()
            ->with('performedBy')
            ->latest()
            ->take(20)
            ->get();

        return view('admin.products.stock', compact('product', 'stockMovements'));
    }

    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:add,subtract,set',
            'notes' => 'nullable|string'
        ]);

        $stock = $product->stock;

        // If stock doesn't exist, create it
        if (!$stock) {
            $stock = ProductStock::create([
                'product_id' => $product->id,
                'quantity' => 0,
                'last_restocked' => null,
            ]);
        }

        $oldQuantity = $stock->quantity;

        switch ($request->type) {
            case 'add':
                $newQuantity = $oldQuantity + $request->quantity;
                $change = $request->quantity;
                $movementType = 'received';
                break;
            case 'subtract':
                $newQuantity = max(0, $oldQuantity - $request->quantity);
                $change = -$request->quantity;
                $movementType = 'sold';
                break;
            case 'set':
                $newQuantity = max(0, $request->quantity);
                $change = $newQuantity - $oldQuantity;
                $movementType = 'adjusted';
                break;
            default:
                $newQuantity = $oldQuantity;
                $change = 0;
                $movementType = 'adjusted';
        }

        // Update stock
        $stock->update([
            'quantity' => $newQuantity,
            'last_restocked' => $request->type === 'add' ? now() : $stock->last_restocked
        ]);

        // Record movement - FIXED: using Auth::id() instead of auth()->id()
        StockMovement::create([
            'product_id' => $product->id,
            'quantity_change' => $change,
            'previous_stock' => $oldQuantity,
            'new_stock' => $newQuantity,
            'movement_type' => $movementType,
            'reference_type' => 'adjustment',
            'reference_id' => 0,
            'performed_by' => Auth::id(),
            'notes' => $request->notes,
            'performed_at' => now(),
        ]);

        // Check for low stock alert
        if ($newQuantity <= $product->low_stock_threshold && $newQuantity > 0) {
            $existingAlert = LowStockAlert::where('product_id', $product->id)
                ->where('status', 'new')
                ->first();

            if (!$existingAlert) {
                LowStockAlert::create([
                    'product_id' => $product->id,
                    'current_stock' => $newQuantity,
                    'threshold' => $product->low_stock_threshold,
                    'status' => 'new',
                ]);
            } else {
                $existingAlert->update([
                    'current_stock' => $newQuantity,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Stock updated successfully!');
    }
}
