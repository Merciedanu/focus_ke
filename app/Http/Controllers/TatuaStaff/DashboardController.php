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
        // Get all TATUA products with stock
        $products = Product::where('source', 'tatua')
            ->with('stock')
            ->orderBy('name')
            ->get();

        // Calculate statistics from database
        $totalProducts = $products->count();
        $totalStock = $products->sum(function ($p) {
            return $p->stock ? $p->stock->quantity : 0;
        });

        // Low stock products (quantity between 1 and 5)
        $lowStockProducts = $products->filter(function ($p) {
            return $p->stock && $p->stock->quantity <= 5 && $p->stock->quantity > 0;
        });

        // Out of stock products (quantity = 0)
        $outOfStockProducts = $products->filter(function ($p) {
            return $p->stock && $p->stock->quantity <= 0;
        });

        // In stock products (quantity > 5)
        $inStockProducts = $products->filter(function ($p) {
            return $p->stock && $p->stock->quantity > 5;
        });

        $lowStockCount = $lowStockProducts->count();
        $outOfStockCount = $outOfStockProducts->count();
        $inStockCount = $inStockProducts->count();

        // Get recent stock movements
        $recentMovements = StockMovement::whereHas('product', function ($q) {
            $q->where('source', 'tatua');
        })
            ->with('product')
            ->orderBy('performed_at', 'desc')
            ->limit(10)
            ->get();

        // Get pending pickups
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
            'outOfStockCount',
            'inStockCount',
            'lowStockProducts',
            'outOfStockProducts',
            'recentMovements',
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
                $newQuantity = $oldQuantity + $request->quantity;
                $movementType = 'received';
                $message = "Added {$request->quantity} units. New stock: {$newQuantity}";
            } else {
                if ($stock->quantity < $request->quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot reduce below current stock level.'
                    ], 400);
                }
                $newQuantity = $oldQuantity - $request->quantity;
                $movementType = 'adjusted';
                $message = "Removed {$request->quantity} units. New stock: {$newQuantity}";
            }

            $stock->update(['quantity' => $newQuantity]);

            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => $request->type === 'add' ? $request->quantity : -$request->quantity,
                'previous_stock' => $oldQuantity,
                'new_stock' => $newQuantity,
                'movement_type' => $movementType,
                'reference_type' => 'adjustment',
                'reference_id' => 0,
                'performed_by' => Auth::id(),
                'performed_at' => now(),
                'notes' => 'Stock adjustment by TATUA staff'
            ]);

            DB::commit();

            // Get updated statistics after stock change
            $updatedStats = $this->getUpdatedStats();

            return response()->json([
                'success' => true,
                'message' => $message,
                'new_stock' => $newQuantity,
                'old_stock' => $oldQuantity,
                'product_id' => $productId,
                'is_low_stock' => $newQuantity <= 5 && $newQuantity > 0,
                'is_out_of_stock' => $newQuantity <= 0,
                'stats' => $updatedStats
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update stock: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getUpdatedStats()
    {
        $products = Product::where('source', 'tatua')->with('stock')->get();

        return [
            'total_products' => $products->count(),
            'total_stock' => $products->sum(function ($p) {
                return $p->stock ? $p->stock->quantity : 0;
            }),
            'low_stock_count' => $products->filter(function ($p) {
                return $p->stock && $p->stock->quantity <= 5 && $p->stock->quantity > 0;
            })->count(),
            'out_of_stock_count' => $products->filter(function ($p) {
                return $p->stock && $p->stock->quantity <= 0;
            })->count(),
            'in_stock_count' => $products->filter(function ($p) {
                return $p->stock && $p->stock->quantity > 5;
            })->count()
        ];
    }

    public function getLowStockCount()
    {
        $products = Product::where('source', 'tatua')->with('stock')->get();

        return response()->json([
            'low_stock_count' => $products->filter(function ($p) {
                return $p->stock && $p->stock->quantity <= 5 && $p->stock->quantity > 0;
            })->count(),
            'out_of_stock_count' => $products->filter(function ($p) {
                return $p->stock && $p->stock->quantity <= 0;
            })->count(),
            'total_stock' => $products->sum(function ($p) {
                return $p->stock ? $p->stock->quantity : 0;
            }),
            'total_products' => $products->count()
        ]);
    }

    public function confirmPickup($orderItemId)
    {
        $orderItem = OrderItem::with('product')->findOrFail($orderItemId);

        if ($orderItem->product->source !== 'tatua') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid item for TATUA pickup.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $orderItem->update([
                'picked_status' => 'picked',
                'picked_by' => Auth::id(),
                'picked_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Pickup confirmed for {$orderItem->product->name}"
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to confirm pickup.'
            ], 500);
        }
    }

    public function stockManagement()
    {
        $products = Product::where('source', 'tatua')->with('stock')->orderBy('name')->get();
        return view('tatua-staff.stock.index', compact('products'));
    }

    public function pickups()
    {
        $pendingPickups = OrderItem::whereHas('product', function ($q) {
            $q->where('source', 'tatua');
        })->where('picked_status', 'pending')->with(['order.user', 'product'])->get();

        return view('tatua-staff.pickups', compact('pendingPickups'));
    }
}
