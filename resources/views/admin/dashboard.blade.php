@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Products</p>
                <p class="text-3xl font-bold text-primary">{{ $totalProducts }}</p>
            </div>
            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-primary text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Orders</p>
                <p class="text-3xl font-bold text-primary">{{ $totalOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-primary text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Users</p>
                <p class="text-3xl font-bold text-primary">{{ $totalUsers }}</p>
            </div>
            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Revenue</p>
                <p class="text-3xl font-bold text-primary">KES {{ number_format($totalRevenue) }}</p>
            </div>
            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-line text-primary text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Recent Orders -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Sales Chart -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold mb-4">Sales (Last 7 Days)</h3>
        <canvas id="salesChart" height="250"></canvas>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Recent Orders</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentOrders as $order)
            <div class="p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-800">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-500">{{ $order->user->full_name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary">KES {{ number_format($order->total_amount) }}</p>
                        <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                No recent orders
            </div>
            @endforelse
        </div>
        <div class="p-4 border-t border-gray-200 text-center">
            <a href="{{ route('admin.orders.index') }}" class="text-accent hover:underline text-sm">View All Orders →</a>
        </div>
    </div>
</div>

<!-- Stock Alerts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Low Stock Products -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-yellow-600">
                <i class="fas fa-exclamation-triangle mr-2"></i>Low Stock Alerts
            </h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($lowStockProducts as $product)
            <div class="p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-800">{{ $product->name }}</p>
                        <p class="text-sm text-yellow-600">Stock: {{ $product->stock->quantity }} (Threshold: {{ $product->low_stock_threshold }})</p>
                    </div>
                    <a href="{{ route('admin.products.stock', $product) }}" class="text-accent hover:underline text-sm">
                        Update Stock →
                    </a>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                No low stock products
            </div>
            @endforelse
        </div>
    </div>

    <!-- Out of Stock Products -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-red-600">
                <i class="fas fa-times-circle mr-2"></i>Out of Stock
            </h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($outOfStockProducts as $product)
            <div class="p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-800">{{ $product->name }}</p>
                        <p class="text-sm text-red-600">Out of Stock</p>
                    </div>
                    <a href="{{ route('admin.products.stock', $product) }}" class="text-accent hover:underline text-sm">
                        Add Stock →
                    </a>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                No out of stock products
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($chartLabels); ?>,
                    datasets: [{
                        label: 'Sales (KES)',
                        data: <?php echo json_encode($chartValues); ?>,
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#f97316',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'KES ' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'KES ' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush