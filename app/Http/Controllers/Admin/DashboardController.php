<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Stats
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::whereHas('stock', function ($q) {
            $q->whereRaw('quantity <= products.low_stock_threshold');
        })->count();

        // Order Stats
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $processingOrders = Order::where('order_status', 'processing')->count();
        $completedOrders = Order::where('order_status', 'delivered')->count();
        $cancelledOrders = Order::where('order_status', 'cancelled')->count();

        // Revenue Stats
        $totalRevenue = Order::where('order_status', 'delivered')->sum('total_amount');
        $pendingPayments = Order::where('payment_status', 'unpaid')->sum('total_amount');
        $partialPayments = Order::where('payment_status', 'partially_paid')->sum('total_amount');

        // User Stats
        $totalStudents = User::where('user_type', 'student')->count();
        $totalAssociates = User::where('user_type', 'associate')->count();
        $totalStaff = User::whereIn('user_type', ['tatua_staff', 'bookstalls_staff'])->count();
        $totalStemCmf = User::whereIn('user_type', ['stem', 'cmf'])->count();

        // Recent Orders
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Low Stock Products
        $lowStockProductsList = Product::with('stock', 'category')
            ->whereHas('stock', function ($q) {
                $q->whereRaw('quantity <= products.low_stock_threshold');
            })
            ->limit(5)
            ->get();

        // Monthly Revenue Chart Data (Last 6 Months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenue = Order::where('order_status', 'delivered')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');

            $monthlyRevenue[] = [
                'month' => $month->format('M'),
                'revenue' => $revenue,
            ];
        }

        // Top Selling Products
        $topProducts = Product::withCount(['orderItems as total_sold' => function ($q) {
            $q->whereHas('order', function ($order) {
                $order->where('order_status', 'delivered');
            });
        }])
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Recent Payments
        $recentPayments = Payment::with('order.user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Dashboard Stats Array
        $stats = [
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'low_stock_products' => $lowStockProducts,
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'completed_orders' => $completedOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_revenue' => $totalRevenue,
            'pending_payments' => $pendingPayments,
            'partial_payments' => $partialPayments,
            'total_students' => $totalStudents,
            'total_associates' => $totalAssociates,
            'total_staff' => $totalStaff,
            'total_stem_cmf' => $totalStemCmf,
        ];

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'totalStudents',
            'totalAssociates',
            'pendingOrders',
            'completedOrders',
            'lowStockProducts',
            'recentOrders',
            'lowStockProductsList',
            'monthlyRevenue',
            'topProducts',
            'recentPayments',
            'stats'
        ));
    }
}
