<?php

namespace App\Http\Controllers\Associate;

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

        // Get statistics
        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)->where('order_status', 'delivered')->sum('total_amount');
        $pendingOrders = Order::where('user_id', $user->id)->whereIn('order_status', ['pending', 'approved', 'processing'])->count();
        $deliveredOrders = Order::where('user_id', $user->id)->where('order_status', 'delivered')->count();

        // Get recent orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get cart count
        $cart = session()->get('associate_cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        // Get featured products with associate pricing
        $featuredProducts = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($query) {
                $query->where('user_type', 'associate')->where('is_current', true);
            }])
            ->latest()
            ->limit(6)
            ->get();

        // Transform products
        $featuredProducts = $featuredProducts->map(function ($product) {
            $price = $product->prices->first();
            $product->display_price = $price ? $price->price : 0;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;

            // Stock status
            if ($product->stock_quantity <= 0) {
                $product->stock_status = 'out_of_stock';
                $product->stock_text = 'Out of Stock';
                $product->stock_class = 'bg-red-500';
            } elseif ($product->stock_quantity <= 5) {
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

        return view('associate.dashboard', compact(
            'user',
            'totalOrders',
            'totalSpent',
            'pendingOrders',
            'deliveredOrders',
            'recentOrders',
            'cartCount',
            'featuredProducts'
        ));
    }

    public function products()
    {
        $products = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($query) {
                $query->where('user_type', 'associate')->where('is_current', true);
            }])
            ->paginate(12);

        // Transform products
        $products->getCollection()->transform(function ($product) {
            $price = $product->prices->first();
            $product->display_price = $price ? $price->price : 0;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;
            return $product;
        });

        return view('associate.products', compact('products'));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('associate.orders', compact('orders'));
    }

    public function orderDetails($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with(['items.product', 'payments'])
            ->findOrFail($id);

        return view('associate.order-details', compact('order'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('associate.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        $user->update($request->only(['first_name', 'last_name', 'phone_number']));

        return back()->with('success', 'Profile updated successfully!');
    }
}
