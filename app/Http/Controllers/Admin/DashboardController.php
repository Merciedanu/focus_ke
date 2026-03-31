<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $totalRevenue = Order::where('payment_status', 'fully_paid')->sum('total_amount');

        // Recent orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Low stock products
        $lowStockProducts = Product::whereHas('stock', function ($query) {
            $query->whereColumn('quantity', '<=', 'products.low_stock_threshold')
                ->where('quantity', '>', 0);
        })->with('stock')->take(5)->get();

        // Out of stock products
        $outOfStockProducts = Product::whereHas('stock', function ($query) {
            $query->where('quantity', 0);
        })->with('stock')->take(5)->get();

        // Sales chart data (last 7 days)
        $salesData = Order::where('created_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('date')
            ->get();

        $chartLabels = $salesData->pluck('date')->toArray();
        $chartValues = $salesData->pluck('total')->toArray();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalUsers',
            'totalRevenue',
            'recentOrders',
            'lowStockProducts',
            'outOfStockProducts',
            'chartLabels',
            'chartValues'
        ));
    }
}
