<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $product = Product::with('stock')->find($id);
            if ($product) {
                // 30% discount for students
                $price = $product->getPriceForUserType('student');
                $discountedPrice = $price * 0.7;
                $subtotal = $discountedPrice * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $discountedPrice,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'image' => $product->image,
                    'stock' => $product->stock ? $product->stock->quantity : 0
                ];
            }
        }

        return view('student.cart', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::with('stock')->find($request->product_id);

        if (!$product->stock || $product->stock->quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock! Only ' . ($product->stock->quantity ?? 0) . ' left.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $cart = Session::get('cart', []);
            $currentQty = isset($cart[$request->product_id]) ? $cart[$request->product_id]['quantity'] : 0;
            $newQty = $currentQty + $request->quantity;

            if ($newQty > $product->stock->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot add ' . $request->quantity . ' more. Only ' . ($product->stock->quantity - $currentQty) . ' available.'
                ], 400);
            }

            // IMMEDIATE STOCK DEDUCTION FROM DATABASE
            $oldStock = $product->stock->quantity;
            $newStock = $oldStock - $request->quantity;
            $product->stock->update(['quantity' => $newStock]);

            // Log stock movement - using 0 for reference_id instead of null
            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => -$request->quantity,
                'previous_stock' => $oldStock,
                'new_stock' => $newStock,
                'movement_type' => 'reserved',
                'reference_type' => 'cart',
                'reference_id' => 0, // Use 0 instead of null
                'performed_by' => auth()->id(),
                'performed_at' => now(),
                'notes' => 'Item added to cart - stock reserved'
            ]);

            // Update session cart
            $price = $product->getPriceForUserType('student');
            $discountedPrice = $price * 0.7; // 30% discount

            if (isset($cart[$request->product_id])) {
                $cart[$request->product_id]['quantity'] += $request->quantity;
            } else {
                $cart[$request->product_id] = [
                    'quantity' => $request->quantity,
                    'price' => $discountedPrice
                ];
            }

            Session::put('cart', $cart);
            $cartCount = array_sum(array_column($cart, 'quantity'));

            DB::commit();

            $isLowStock = $newStock <= 5;
            $stockText = $newStock <= 0 ? 'Out of Stock' : ($newStock <= 5 ? 'Low Stock' : 'In Stock');
            $stockClass = $newStock <= 0 ? 'bg-red-500' : ($newStock <= 5 ? 'bg-yellow-500' : 'bg-green-500');

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart! Stock reserved.',
                'cart_count' => $cartCount,
                'available_stock' => $newStock,
                'stock_text' => $stockText,
                'stock_class' => $stockClass,
                'is_low_stock' => $isLowStock,
                'product_name' => $product->name,
                'product_source' => $product->source
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error adding to cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);

        if (!isset($cart[$id])) {
            return response()->json(['success' => false], 404);
        }

        DB::beginTransaction();

        try {
            $product = Product::with('stock')->find($id);
            $quantityToReturn = $cart[$id]['quantity'];

            $oldStock = $product->stock->quantity;
            $newStock = $oldStock + $quantityToReturn;
            $product->stock->update(['quantity' => $newStock]);

            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => $quantityToReturn,
                'previous_stock' => $oldStock,
                'new_stock' => $newStock,
                'movement_type' => 'returned',
                'reference_type' => 'cart_remove',
                'reference_id' => 0,
                'performed_by' => auth()->id(),
                'performed_at' => now(),
                'notes' => 'Item removed from cart - stock returned'
            ]);

            unset($cart[$id]);
            Session::put('cart', $cart);

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:0']);

        $cart = Session::get('cart', []);

        if (!isset($cart[$id])) {
            return response()->json(['success' => false], 404);
        }

        DB::beginTransaction();

        try {
            $product = Product::with('stock')->find($id);
            $oldQty = $cart[$id]['quantity'];
            $newQty = $request->quantity;
            $qtyDifference = $oldQty - $newQty;

            if ($qtyDifference > 0) {
                // Returning items to stock
                $newStock = $product->stock->quantity + $qtyDifference;
                $movementType = 'returned';
                $referenceType = 'cart_update';
                $notes = "Quantity decreased in cart - {$qtyDifference} items returned";
            } else {
                // Removing more items from stock
                $newStock = $product->stock->quantity + $qtyDifference;
                $movementType = 'reserved';
                $referenceType = 'cart_update';
                $notes = "Quantity increased in cart - " . abs($qtyDifference) . " more items reserved";
            }

            $product->stock->update(['quantity' => $newStock]);

            StockMovement::create([
                'product_id' => $product->id,
                'quantity_change' => -$qtyDifference,
                'previous_stock' => $product->stock->quantity,
                'new_stock' => $newStock,
                'movement_type' => $movementType,
                'reference_type' => $referenceType,
                'reference_id' => 0,
                'performed_by' => auth()->id(),
                'performed_at' => now(),
                'notes' => $notes
            ]);

            if ($newQty <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['quantity'] = $newQty;
            }

            Session::put('cart', $cart);

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getCount()
    {
        $cart = Session::get('cart', []);
        $count = array_sum(array_column($cart, 'quantity'));
        return response()->json(['count' => $count]);
    }

    public function clear()
    {
        $cart = Session::get('cart', []);

        DB::beginTransaction();

        try {
            foreach ($cart as $id => $item) {
                $product = Product::with('stock')->find($id);
                $oldStock = $product->stock->quantity;
                $newStock = $oldStock + $item['quantity'];
                $product->stock->update(['quantity' => $newStock]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'quantity_change' => $item['quantity'],
                    'previous_stock' => $oldStock,
                    'new_stock' => $newStock,
                    'movement_type' => 'returned',
                    'reference_type' => 'cart_clear',
                    'reference_id' => 0,
                    'performed_by' => auth()->id(),
                    'performed_at' => now(),
                    'notes' => 'Cart cleared - all stock returned'
                ]);
            }

            Session::forget('cart');
            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
