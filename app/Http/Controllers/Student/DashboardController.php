<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Order Statistics
        $totalOrders = Order::where('user_id', $user->id)->count();
        $pendingOrders = Order::where('user_id', $user->id)
            ->where('order_status', 'pending')
            ->count();
        $completedOrders = Order::where('user_id', $user->id)
            ->where('order_status', 'delivered')
            ->count();
        $cancelledOrders = Order::where('user_id', $user->id)
            ->where('order_status', 'cancelled')
            ->count();

        // Financial Statistics
        $totalSpent = Order::where('user_id', $user->id)
            ->where('order_status', 'delivered')
            ->sum('total_amount');

        $totalPaid = Payment::whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->sum('amount');

        $totalOrderAmount = Order::where('user_id', $user->id)->sum('total_amount');
        $outstandingBalance = $totalOrderAmount - $totalPaid;

        // Ready for Pickup
        $readyForPickup = Order::where('user_id', $user->id)
            ->where('order_status', 'ready_for_pickup')
            ->count();

        // Pending Payments (orders that need payment to reach 50%)
        $pendingPayments = Order::where('user_id', $user->id)
            ->where('order_status', 'approved')
            ->where('fifty_percent_reached', false)
            ->where('payment_status', '!=', 'fully_paid')
            ->where('total_amount', '>', 'paid_amount')
            ->get();

        // Featured Products
        $featuredProducts = Product::where('is_active', true)
            ->with(['stock', 'prices'])
            ->latest()
            ->limit(4)
            ->get();

        // Cart Total
        $cart = session()->get('cart', []);
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        // Monthly spending for chart (last 6 months)
        $monthlySpending = [];
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M');
            $spent = Order::where('user_id', $user->id)
                ->where('order_status', 'delivered')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
            $monthlySpending[] = $spent;
        }

        // Recent Orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Order Status Counts for Chart
        $orderStatusCounts = [
            'pending' => Order::where('user_id', $user->id)->where('order_status', 'pending')->count(),
            'approved' => Order::where('user_id', $user->id)->where('order_status', 'approved')->count(),
            'processing' => Order::where('user_id', $user->id)->where('order_status', 'processing')->count(),
            'ready_for_pickup' => Order::where('user_id', $user->id)->where('order_status', 'ready_for_pickup')->count(),
            'delivered' => Order::where('user_id', $user->id)->where('order_status', 'delivered')->count(),
            'cancelled' => Order::where('user_id', $user->id)->where('order_status', 'cancelled')->count(),
        ];

        // Recent Payments
        $recentPayments = Payment::whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recommended Products (based on purchase history)
        $purchasedCategories = Order::where('user_id', $user->id)
            ->where('order_status', 'delivered')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.category_id')
            ->distinct()
            ->pluck('category_id')
            ->toArray();

        $recommendedProducts = Product::where('is_active', true)
            ->whereIn('category_id', $purchasedCategories)
            ->with(['stock', 'prices'])
            ->limit(4)
            ->get();

        // If no purchase history, show latest products
        if ($recommendedProducts->isEmpty()) {
            $recommendedProducts = Product::where('is_active', true)
                ->with(['stock', 'prices'])
                ->latest()
                ->limit(4)
                ->get();
        }

        return view('student.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'cancelledOrders',
            'totalSpent',
            'outstandingBalance',
            'readyForPickup',
            'pendingPayments',
            'featuredProducts',
            'cartTotal',
            'monthlySpending',
            'months',
            'recentOrders',
            'orderStatusCounts',
            'recentPayments',
            'recommendedProducts'
        ));
    }

    public function orders(Request $request)
    {
        $user = Auth::user();

        $query = Order::where('user_id', $user->id)
            ->with('items.product');

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('order_status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('student.orders', compact('orders'));
    }

    public function orderDetails($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with(['items.product', 'payments'])
            ->findOrFail($id);

        return view('student.order-details', compact('order'));
    }

    public function profile()
    {
        $user = Auth::user();

        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)
            ->where('order_status', 'delivered')
            ->sum('total_amount');
        $readyForPickup = Order::where('user_id', $user->id)
            ->where('order_status', 'ready_for_pickup')
            ->count();

        return view('student.profile', compact('user', 'totalOrders', 'totalSpent', 'readyForPickup'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()->route('student.profile')->with('success', 'Profile updated successfully!');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty');
        }

        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        $studentDiscount = $cartTotal * 0.1; // 10% student discount
        $finalTotal = $cartTotal - $studentDiscount;

        return view('student.checkout', compact('cart', 'cartTotal', 'studentDiscount', 'finalTotal'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty');
        }

        $user = Auth::user();

        // Calculate totals
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        $studentDiscount = $cartTotal * 0.1;
        $finalTotal = $cartTotal - $studentDiscount;

        // Generate order number
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'campus_id' => $user->campus_id,
                'order_date' => now(),
                'total_amount' => $finalTotal,
                'paid_amount' => 0,
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
                'approval_status' => 'pending',
                'fifty_percent_reached' => false,
            ]);

            // Create order items
            foreach ($cart as $productId => $item) {
                $order->items()->create([
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price_at_time' => $item['price'],
                    'picked_status' => 'pending',
                ]);
            }

            // Clear cart
            session()->forget('cart');

            DB::commit();

            return redirect()->route('student.orders.show', $order->id)
                ->with('success', 'Order placed successfully! Order #: ' . $orderNumber);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error processing order: ' . $e->getMessage());
        }
    }

    public function makePayment(Request $request, $orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . ($order->total_amount - $order->paid_amount),
            'payment_method' => 'required|in:mpesa,cash',
        ]);

        $newPaidAmount = $order->paid_amount + $validated['amount'];

        // Check if 50% threshold is reached
        $reachedFiftyPercent = false;
        if (!$order->fifty_percent_reached) {
            $percentage = ($newPaidAmount / $order->total_amount) * 100;
            $reachedFiftyPercent = $percentage >= 50;
        }

        // Generate payment number
        $paymentNumber = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        DB::beginTransaction();

        try {
            // Create payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_number' => $paymentNumber,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_date' => now(),
                'received_by' => Auth::id(),
            ]);

            // Update order
            $order->paid_amount = $newPaidAmount;

            if ($newPaidAmount >= $order->total_amount) {
                $order->payment_status = 'fully_paid';
            } else {
                $order->payment_status = 'partially_paid';
            }

            if ($reachedFiftyPercent) {
                $order->fifty_percent_reached = true;
                $order->fifty_percent_reached_at = now();
                $order->order_status = 'approved';
                $order->approval_status = 'approved';
            }

            $order->save();

            DB::commit();

            return redirect()->route('student.orders.show', $order->id)
                ->with('success', 'Payment of KES ' . number_format($validated['amount'], 2) . ' received successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error processing payment: ' . $e->getMessage());
        }
    }
}
