@extends('layouts.app')

@section('title', 'Associate Dashboard - FOCUS Kenya')

@section('content')
<div class="fade-in">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Welcome back, {{ auth()->user()->first_name }}! 👋</h1>
        <p class="text-orange-100">Browse products at associate prices</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-shopping-bag text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $totalOrders ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Total Orders</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-coins text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">KSh {{ number_format($totalSpent ?? 0, 2) }}</h3>
                <p class="text-gray-400 text-sm">Total Spent</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-yellow-500/20">
                <i class="fas fa-clock text-yellow-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $pendingOrders ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Pending Orders</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-green-500/20">
                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $deliveredOrders ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Delivered Orders</p>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-white">Featured Products</h2>
            <a href="{{ route('associate.products') }}" class="text-orange-500 hover:text-orange-400 transition">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        @if(isset($featuredProducts) && $featuredProducts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            @php
            $totalStock = $product->stock_quantity ?? 0;
            $displayPrice = $product->display_price ?? $product->associate_price;

            if ($totalStock <= 0) {
                $stockClass='bg-red-500' ;
                $stockIcon='fa-times-circle' ;
                $stockText='Out of Stock' ;
                } elseif ($totalStock <=5) {
                $stockClass='bg-yellow-500' ;
                $stockIcon='fa-exclamation-triangle' ;
                $stockText='Low Stock' ;
                } else {
                $stockClass='bg-green-500' ;
                $stockIcon='fa-check-circle' ;
                $stockText='In Stock' ;
                }

                $description=$product->description ?? 'No description';
                $shortDescription = strlen($description) > 80 ? substr($description, 0, 80) . '...' : $description;
                @endphp
                <div class="product-card group">
                    <!-- Product Image -->
                    <div class="relative h-56 overflow-hidden bg-gray-800">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-110">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-800">
                            <i class="fas fa-image text-gray-600 text-5xl"></i>
                        </div>
                        @endif

                        <!-- Stock Badge -->
                        <div class="absolute top-2 right-2">
                            <span class="stock-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $stockClass }} bg-opacity-20">
                                <i class="fas {{ $stockIcon }} mr-1"></i>
                                <span class="stock-text">{{ $stockText }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="p-4">
                        <h3 class="text-lg font-bold text-white mb-1 truncate">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-sm mb-3 line-clamp-2">{{ $shortDescription }}</p>

                        <div class="mb-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="text-orange-500 font-bold text-xl">{{ formatMoney($displayPrice) }}</span>
                                </div>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-box mr-1"></i>{{ $totalStock }} left
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('associate.products') }}"
                            class="block w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg text-center hover:scale-105 transition-transform">
                            <i class="fas fa-shopping-cart mr-2"></i>Shop Now
                        </a>
                    </div>
                </div>
                @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-box-open text-gray-600 text-6xl mb-4"></i>
            <p class="text-gray-400 text-lg">No products available</p>
        </div>
        @endif
    </div>

    <!-- Recent Orders -->
    @if(isset($recentOrders) && $recentOrders->count() > 0)
    <div class="glass-card p-6">
        <h2 class="text-2xl font-bold text-white mb-4">Recent Orders</h2>
        <div class="space-y-3">
            @foreach($recentOrders as $order)
            <div class="bg-gray-800/50 rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-white font-semibold">Order #{{ $order->order_number }}</p>
                        <p class="text-gray-400 text-sm">{{ $order->created_at->format('M d, Y') }}</p>
                        <p class="text-orange-500 font-bold">KSh {{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <div class="text-right">
                        @php
                        $statusColors = [
                        'pending' => 'bg-yellow-500',
                        'approved' => 'bg-blue-500',
                        'processing' => 'bg-purple-500',
                        'ready_for_pickup' => 'bg-green-500',
                        'delivered' => 'bg-gray-500',
                        'cancelled' => 'bg-red-500'
                        ];
                        $statusColor = $statusColors[$order->order_status] ?? 'bg-gray-500';
                        @endphp
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }} bg-opacity-20">
                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                        <div class="mt-2">
                            <a href="{{ route('associate.orders.show', $order->id) }}" class="text-orange-500 text-sm hover:text-orange-400">
                                View Details <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
    .stat-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(249, 115, 22, 0.5);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        border-color: rgba(249, 115, 22, 0.5);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        padding: 1.5rem;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection