<?php

namespace App\Http\Controllers\Associate;

use App\Http\Controllers\Controller;
use App\Models\Order;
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

        // Get featured products from database (both TATUA and Bookstalls)
        $featuredProducts = Product::where('is_active', true)
            ->with(['stock', 'prices' => function ($query) {
                $query->where('user_type', 'associate')->where('is_current', true);
            }])
            ->latest()
            ->limit(6)
            ->get();

        // Transform products - Associates see FULL price (no discount)
        $featuredProducts = $featuredProducts->map(function ($product) {
            $product->display_price = $product->associate_price;
            $product->stock_quantity = $product->stock ? $product->stock->quantity : 0;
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

        $products->getCollection()->transform(function ($product) {
            $product->display_price = $product->associate_price;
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
        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)->where('order_status', 'delivered')->sum('total_amount');

        $cart = session()->get('associate_cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('associate.profile', compact('user', 'totalOrders', 'totalSpent', 'cartCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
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
}
