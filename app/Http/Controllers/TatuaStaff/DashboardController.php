<?php

namespace App\Http\Controllers\TatuaStaff;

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
        // Get TATUA products only
        $products = Product::where('source', 'tatua')
            ->with('stock')
            ->orderBy('name')
            ->get();

        // Stock statistics
        $totalProducts = $products->count();
        $totalStock = $products->sum(function ($p) {
            return $p->stock->quantity ?? 0;
        });
        $lowStockCount = $products->filter(function ($p) {
            return $p->stock && $p->stock->quantity <= ($p->low_stock_threshold ?? 5);
        })->count();

        // Pending pickups for TATUA items
        $pendingPickups = OrderItem::whereHas('product', function ($q) {
            $q->where('source', 'tatua');
        })
            ->where('picked_status', 'pending')
            ->with(['order.user', 'product'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('tatua-staff.dashboard', compact(
            'products',
            'totalProducts',
            'totalStock',
            'lowStockCount',
            'pendingPickups'
        ));
    }

    public function updateStock(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:add,reduce'
        ]);

        $product = Product::where('source', 'tatua')->findOrFail($productId);
        $stock = $product->stock;
        $oldQuantity = $stock->quantity;

        DB::beginTransaction();

        try {
            if ($request->type === 'add') {
                $stock->quantity += $request->quantity;
                $movementType = 'received';
                $message = "Added {$request->quantity} units to stock.";
            } else {
                if ($stock->quantity < $request->quantity) {
                    return back()->with('error', 'Cannot reduce below current stock level.');
                }
                $stock->quantity -= $request->quantity;
                $movementType = 'adjusted';
                $message = "Removed {$request->quantity} units from stock.";
            }

            $stock->save();

            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => $request->type === 'add' ? $request->quantity : -$request->quantity,
                'previous_stock' => $oldQuantity,
                'new_stock' => $stock->quantity,
                'movement_type' => $movementType,
                'reference_type' => 'adjustment',
                'performed_by' => Auth::id(),
                'performed_at' => now(),
                'notes' => $request->notes ?? 'Stock adjustment by TATUA staff'
            ]);

            DB::commit();
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to update stock.');
        }
    }

    public function confirmPickup($orderItemId)
    {
        $orderItem = OrderItem::with('product')->findOrFail($orderItemId);

        if ($orderItem->product->source !== 'tatua') {
            return back()->with('error', 'Invalid item for TATUA pickup.');
        }

        DB::beginTransaction();

        try {
            $orderItem->update([
                'picked_status' => 'picked',
                'picked_by' => Auth::id(),
                'picked_at' => now()
            ]);

            DB::commit();
            return back()->with('success', "Pickup confirmed for {$orderItem->product->name}");
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to confirm pickup.');
        }
    }
}
