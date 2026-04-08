<?php

namespace App\Http\Controllers\Associate;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Session::get('associate_cart', []);

        if (empty($cart)) {
            return redirect()->route('associate.cart')->with('error', 'Your cart is empty!');
        }

        $items = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $price = $product->getPriceForUserType('associate');
                $subtotal = $price * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $subtotal
                ];
            }
        }

        return view('associate.checkout', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:mpesa,cash',
            'mpesa_phone' => 'required_if:payment_method,mpesa|nullable|string'
        ]);

        $cart = Session::get('associate_cart', []);

        if (empty($cart)) {
            return redirect()->route('associate.cart')->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();

        try {
            $total = 0;
            $items = [];

            foreach ($cart as $id => $item) {
                $product = Product::find($id);
                if (!$product) continue;

                $price = $product->getPriceForUserType('associate');
                $subtotal = $price * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $price
                ];
            }

            // Create order
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'order_date' => now(),
                'total_amount' => $total,
                'paid_amount' => $request->payment_method === 'cash' ? 0 : $total,
                'payment_status' => $request->payment_method === 'cash' ? 'unpaid' : 'fully_paid',
                'order_status' => 'pending',
                'approval_status' => 'pending'
            ]);

            // Create order items and update stock
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price_at_time' => $item['price'],
                    'picked_status' => 'pending'
                ]);

                // Update stock
                $stock = $item['product']->stock;
                $stock->quantity -= $item['quantity'];
                $stock->save();
            }

            DB::commit();

            // Clear cart
            Session::forget('associate_cart');

            return redirect()->route('associate.orders.show', $order->id)
                ->with('success', 'Order placed successfully! Order #: ' . $orderNumber);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to place order. Please try again.');
        }
    }
}
