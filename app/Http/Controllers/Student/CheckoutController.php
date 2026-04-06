<?php

namespace App\Http\Controllers\Student;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function process(Request $request)
    {
        // Validate cart
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('student.cart')->with('error', 'Your cart is empty');
        }

        $totalAmount = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        // Generate order number using helper
        $orderNumber = Helpers::generateOrderNumber();

        // Create order
        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'campus_id' => auth()->user()->campus_id,
            'order_date' => now(),
            'total_amount' => $totalAmount,
            'paid_amount' => 0,
            'payment_status' => 'unpaid',
            'order_status' => 'pending',
            'approval_status' => 'pending',
        ]);

        // Create order items
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price_at_time' => $item['price'],
                'picked_status' => 'pending',
            ]);
        }

        // Clear cart
        session()->forget('cart');

        // Check if student has reached 50% threshold (for future payments)
        if (Helpers::hasReachedFiftyPercent(0, $totalAmount)) {
            // This will trigger after first payment
            // Logic will be in payment controller
        }

        return redirect()->route('student.orders.show', $order)
            ->with('success', 'Order placed successfully! Order #: ' . $orderNumber);
    }
}
