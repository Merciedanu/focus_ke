<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Payment;
use App\Models\StockMovement;
use App\Models\LowStockAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get featured products from database (both TATUA and Bookstalls)
        $featuredProducts = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($query) {
                $query->where('user_type', 'associate')->where('is_current', true);
            }])
            ->latest()
            ->limit(8)
            ->get();

        // Transform products using model attributes (30% discount only)
        $featuredProducts = $featuredProducts->map(function ($product) {
            $product->display_price = $product->student_price; // 30% off
            $product->associate_price = $product->associate_price;
            $product->savings = $product->savings;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;
            return $product;
        });

        // Get cart items
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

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

        return view('student.dashboard', compact(
            'featuredProducts',
            'cartCount',
            'totalOrders',
            'pendingOrders',
            'totalSpent',
            'readyForPickup',
            'recentOrders'
        ));
    }

    // Rest of your methods remain the same...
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

        $uploadPath = public_path('uploads/profile');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
            unlink(public_path($user->profile_picture));
        }

        $file = $request->file('profile_picture');
        $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $filename);

        $user->profile_picture = 'uploads/profile/' . $filename;
        $user->save();

        return redirect()->back()->with('success', 'Profile picture updated successfully!');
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

        foreach ($cart as $productId => $item) {
            $product = Product::with('stock')->find($productId);
            if (!$product || !$product->stock || $product->stock->quantity < $item['quantity']) {
                return redirect()->back()->with('error', 'Insufficient stock for ' . ($product->name ?? 'product'));
            }
        }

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
                $product = Product::with('stock')->find($productId);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price_at_time' => $item['price'],
                    'picked_status' => 'pending',
                ]);

                StockMovement::create([
                    'product_id' => $productId,
                    'quantity_change' => -$item['quantity'],
                    'previous_stock' => $product->stock->quantity,
                    'new_stock' => $product->stock->quantity - $item['quantity'],
                    'movement_type' => 'sold',
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'performed_by' => $user->id,
                    'performed_at' => now(),
                    'notes' => 'Order placed'
                ]);

                // Update actual stock
                $product->stock->quantity -= $item['quantity'];
                $product->stock->save();

                if ($product->stock->quantity <= $product->low_stock_threshold) {
                    $this->createLowStockAlert($product, $product->stock->quantity);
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

    private function createLowStockAlert($product, $currentStock)
    {
        LowStockAlert::updateOrCreate(
            [
                'product_id' => $product->id,
                'status' => 'new'
            ],
            [
                'current_stock' => $currentStock,
                'threshold' => $product->low_stock_threshold,
                'status' => 'new'
            ]
        );
    }
}
