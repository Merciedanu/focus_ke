<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get featured products with prices and stock
        $featuredProducts = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($query) {
                $query->where('user_type', 'student')
                    ->where('is_current', true);
            }])
            ->latest()
            ->limit(4)
            ->get();

        // Transform products to include price and stock info
        $featuredProducts = $featuredProducts->map(function ($product) {
            $price = $product->prices->first();
            $product->display_price = $price ? $price->price : 0;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;

            // Add stock status
            if ($product->stock_quantity <= 0) {
                $product->stock_status = 'out_of_stock';
                $product->stock_text = 'Out of Stock';
                $product->stock_class = 'bg-red-500';
            } elseif ($product->stock_quantity <= ($product->low_stock_threshold ?? 5)) {
                $product->stock_status = 'low_stock';
                $product->stock_text = 'Low Stock';
                $product->stock_class = 'bg-yellow-500';
            } else {
                $product->stock_status = 'in_stock';
                $product->stock_text = 'In Stock';
                $product->stock_class = 'bg-green-500';
            }

            return $product;
        });

        // Get cart items and calculate cart count
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        // Get order statistics
        $totalOrders = Order::where('user_id', $user->id)->count();
        $pendingOrders = Order::where('user_id', $user->id)->where('order_status', 'pending')->count();
        $totalSpent = Order::where('user_id', $user->id)->where('order_status', 'delivered')->sum('total_amount');
        $readyForPickup = Order::where('user_id', $user->id)->where('order_status', 'ready_for_pickup')->count();

        // Get recent orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get monthly spending for chart
        $months = [];
        $monthlySpending = [];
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

        // Get pending payments for Lipa Mdogo Mdogo
        $pendingPayments = Order::where('user_id', $user->id)
            ->where('order_status', 'approved')
            ->where('fifty_percent_reached', false)
            ->where('payment_status', '!=', 'fully_paid')
            ->where('total_amount', '>', 'paid_amount')
            ->get();

        // Calculate outstanding balance
        $totalPaid = Payment::whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->sum('amount');
        $totalOrderAmount = Order::where('user_id', $user->id)->sum('total_amount');
        $outstandingBalance = $totalOrderAmount - $totalPaid;

        return view('student.dashboard', compact(
            'user',  // <-- THIS WAS MISSING!
            'featuredProducts',
            'cartCount',
            'cartTotal',
            'totalOrders',
            'pendingOrders',
            'totalSpent',
            'readyForPickup',
            'recentOrders',
            'months',
            'monthlySpending',
            'pendingPayments',
            'outstandingBalance'
        ));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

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
        $totalSpent = Order::where('user_id', $user->id)->where('order_status', 'delivered')->sum('total_amount');
        $readyForPickup = Order::where('user_id', $user->id)->where('order_status', 'ready_for_pickup')->count();

        // Get cart count for profile page
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('student.profile', compact('user', 'totalOrders', 'totalSpent', 'readyForPickup', 'cartCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone_number = $request->phone_number;
        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function uploadPicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $user = Auth::user();

        // Create directory if not exists
        if (!file_exists(public_path('uploads/profile'))) {
            mkdir(public_path('uploads/profile'), 0777, true);
        }

        // Delete old picture if exists
        if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
            unlink(public_path($user->profile_picture));
        }

        $file = $request->file('profile_picture');
        $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/profile'), $filename);

        $user->profile_picture = 'uploads/profile/' . $filename;
        $user->save();

        return redirect()->back()->with('success', 'Profile picture updated!');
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

        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('student.checkout', compact('cart', 'cartTotal', 'cartCount'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty');
        }

        $user = Auth::user();
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        DB::beginTransaction();

        try {
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'campus_id' => $user->campus_id,
                'order_date' => now(),
                'total_amount' => $cartTotal,
                'paid_amount' => 0,
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
                'approval_status' => 'pending',
                'fifty_percent_reached' => false,
            ]);

            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price_at_time' => $item['price'],
                    'picked_status' => 'pending',
                ]);

                // Update stock
                $product = Product::find($productId);
                if ($product && $product->stock) {
                    $product->stock->decrement('quantity', $item['quantity']);
                }
            }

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

        $request->validate([
            'amount' => 'required|numeric|min:1|max:' . ($order->total_amount - $order->paid_amount),
            'payment_method' => 'required|in:mpesa,cash',
        ]);

        $newPaidAmount = $order->paid_amount + $request->amount;
        $reachedFiftyPercent = false;

        if (!$order->fifty_percent_reached) {
            $percentage = ($newPaidAmount / $order->total_amount) * 100;
            $reachedFiftyPercent = $percentage >= 50;
        }

        $paymentNumber = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        DB::beginTransaction();

        try {
            Payment::create([
                'order_id' => $order->id,
                'payment_number' => $paymentNumber,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'payment_date' => now(),
                'received_by' => Auth::id(),
            ]);

            $order->paid_amount = $newPaidAmount;
            $order->payment_status = $newPaidAmount >= $order->total_amount ? 'fully_paid' : 'partially_paid';

            if ($reachedFiftyPercent) {
                $order->fifty_percent_reached = true;
                $order->fifty_percent_reached_at = now();
                $order->order_status = 'approved';
                $order->approval_status = 'approved';
            }

            $order->save();
            DB::commit();

            return redirect()->route('student.orders.show', $order->id)
                ->with('success', 'Payment of KES ' . number_format($request->amount, 2) . ' received successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error processing payment: ' . $e->getMessage());
        }
    }
}
