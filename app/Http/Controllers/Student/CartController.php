<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Display cart page
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $cart = [];
        $cartTotal = 0;

        foreach ($cartItems as $item) {
            $product = $item->product;
            $price = $product->getPrice('student');
            $cart[$product->id] = [
                'name' => $product->name,
                'quantity' => $item->quantity,
                'price' => $price,
                'image' => $product->image,
                'sku' => $product->sku,
            ];
            $cartTotal += $price * $item->quantity;
        }

        $discount = $cartTotal * 0.10;
        $grandTotal = $cartTotal - $discount;

        return view('student.cart', compact('cart', 'cartTotal', 'discount', 'grandTotal'));
    }

    // Add to cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::with('stock')->findOrFail($request->product_id);
        $userId = Auth::id();

        // Check if product already in cart
        $cartItem = Cart::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        // Check stock
        $currentStock = $product->stock ? $product->stock->quantity : 0;
        $newQuantity = $cartItem ? $cartItem->quantity + 1 : 1;

        if ($newQuantity > $currentStock) {
            return response()->json([
                'success' => false,
                'message' => 'Only ' . $currentStock . ' items available!'
            ], 400);
        }

        if ($cartItem) {
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        // Get updated cart count
        $cartCount = Cart::where('user_id', $userId)->sum('quantity');
        $cartTotal = 0;
        $cartItems = Cart::where('user_id', $userId)->with('product')->get();
        foreach ($cartItems as $item) {
            $cartTotal += $item->product->getPrice('student') * $item->quantity;
        }

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart!',
            'cart_count' => $cartCount,
            'cart_total' => $cartTotal,
            'item_quantity' => $newQuantity,
            'remaining_stock' => $currentStock - $newQuantity
        ]);
    }

    // Remove from cart
    public function remove($id)
    {
        Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->delete();

        return redirect()->route('student.cart')->with('success', 'Product removed from cart!');
    }

    // Update cart quantity
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }

        return redirect()->route('student.cart')->with('success', 'Cart updated!');
    }

    // Get cart count for AJAX
    public function getCount()
    {
        $count = Cart::where('user_id', Auth::id())->sum('quantity');
        return response()->json(['count' => $count]);
    }

    // Clear entire cart
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->route('student.cart')->with('success', 'Cart cleared!');
    }

    // Sync session cart to database after login
    public function syncCart()
    {
        $sessionCart = session()->get('cart', []);
        $userId = Auth::id();

        foreach ($sessionCart as $productId => $item) {
            $cartItem = Cart::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {
                $cartItem->quantity += $item['quantity'];
                $cartItem->save();
            } else {
                Cart::create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                ]);
            }
        }

        session()->forget('cart');

        return redirect()->route('student.cart');
    }
}
