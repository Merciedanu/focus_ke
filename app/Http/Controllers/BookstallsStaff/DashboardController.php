<?php

namespace App\Http\Controllers\BookstallsStaff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::where('source', 'bookstalls')->with('stock')->get();
        $totalProducts = $products->count();
        $totalStock = $products->sum(function ($p) {
            return $p->stock->quantity ?? 0;
        });
        $lowStockCount = $products->filter(function ($p) {
            return $p->stock && $p->stock->quantity <= 5 && $p->stock->quantity > 0;
        })->count();
        $outOfStockCount = $products->filter(function ($p) {
            return $p->stock && $p->stock->quantity <= 0;
        })->count();

        return view('bookstalls-staff.dashboard', compact('totalProducts', 'totalStock', 'lowStockCount', 'outOfStockCount'));
    }

    public function stockManagement()
    {
        $products = Product::where('source', 'bookstalls')->with('stock')->orderBy('name')->get();
        return view('bookstalls-staff.stock.index', compact('products'));
    }

    public function pickups()
    {
        $pendingPickups = OrderItem::whereHas('product', function ($q) {
            $q->where('source', 'bookstalls');
        })->where('picked_status', 'pending')->with(['order.user', 'product'])->get();

        return view('bookstalls-staff.pickups', compact('pendingPickups'));
    }

    public function updateStock(Request $request, $productId)
    {
        $request->validate(['quantity' => 'required|integer|min:1', 'type' => 'required|in:add,reduce']);

        $product = Product::where('source', 'bookstalls')->findOrFail($productId);
        $stock = $product->stock;
        $oldQuantity = $stock->quantity;

        DB::beginTransaction();
        try {
            if ($request->type === 'add') {
                $newQuantity = $oldQuantity + $request->quantity;
                $message = "Added {$request->quantity} units. New stock: {$newQuantity}";
            } else {
                if ($stock->quantity < $request->quantity) {
                    return response()->json(['success' => false, 'message' => 'Cannot reduce below current stock level.'], 400);
                }
                $newQuantity = $oldQuantity - $request->quantity;
                $message = "Removed {$request->quantity} units. New stock: {$newQuantity}";
            }

            $stock->update(['quantity' => $newQuantity]);

            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => $request->type === 'add' ? $request->quantity : -$request->quantity,
                'previous_stock' => $oldQuantity,
                'new_stock' => $newQuantity,
                'movement_type' => $request->type === 'add' ? 'received' : 'adjusted',
                'reference_type' => 'adjustment',
                'reference_id' => 0,
                'performed_by' => Auth::id(),
                'performed_at' => now(),
                'notes' => 'Stock adjustment by Bookstalls staff'
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => $message, 'new_stock' => $newQuantity]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Failed to update stock'], 500);
        }
    }

    public function confirmPickup($orderItemId)
    {
        $orderItem = OrderItem::findOrFail($orderItemId);

        DB::beginTransaction();
        try {
            $orderItem->update(['picked_status' => 'picked', 'picked_by' => Auth::id(), 'picked_at' => now()]);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Pickup confirmed!']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Failed to confirm pickup'], 500);
        }
    }
}
