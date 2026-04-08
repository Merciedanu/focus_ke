@extends('layouts.app')

@section('title', 'Student Dashboard - FOCUS Kenya')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-8 mb-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Welcome back, {{ $user->first_name ?? 'Student' }}! 👋</h1>
            <p class="text-orange-100">Track your orders, browse products, and manage your account.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-card p-6 text-center">
                <i class="fas fa-shopping-bag text-orange-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $totalOrders ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Total Orders</p>
            </div>

            <div class="glass-card p-6 text-center">
                <i class="fas fa-coins text-orange-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">KSh {{ number_format($totalSpent ?? 0, 2) }}</h3>
                <p class="text-gray-400 text-sm">Total Spent</p>
            </div>

            <div class="glass-card p-6 text-center">
                <i class="fas fa-clock text-yellow-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $pendingOrders ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Pending Orders</p>
            </div>

            <div class="glass-card p-6 text-center">
                <i class="fas fa-box-open text-green-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $readyForPickup ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Ready for Pickup</p>
            </div>
        </div>

        <!-- Featured Products Section -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Featured Products</h2>
                <a href="{{ route('products.index') }}" class="text-orange-500 hover:text-orange-400">
                    View All <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            @if(isset($featuredProducts) && $featuredProducts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                <div class="product-card" data-product-id="{{ $product->id }}">
                    <div class="relative h-48 overflow-hidden bg-gray-800">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-700">
                            <i class="fas fa-image text-gray-500 text-5xl"></i>
                        </div>
                        @endif

                        <!-- Stock Badge -->
                        <div class="absolute top-2 right-2">
                            @php
                            $stockQty = $product->stock_quantity ?? 0;
                            if ($stockQty <= 0) {
                                $stockClass='bg-red-500' ;
                                $stockIcon='fa-times-circle' ;
                                $stockText='Out of Stock' ;
                                } elseif ($stockQty <=5) {
                                $stockClass='bg-yellow-500' ;
                                $stockIcon='fa-exclamation-triangle' ;
                                $stockText='Low Stock' ;
                                } else {
                                $stockClass='bg-green-500' ;
                                $stockIcon='fa-check-circle' ;
                                $stockText='In Stock' ;
                                }
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $stockClass }} bg-opacity-20">
                                <i class="fas {{ $stockIcon }} mr-1"></i>
                                {{ $stockText }}
                                </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-bold text-white mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-sm mb-3">
                            {{ strlen($product->description ?? '') > 60 ? substr($product->description, 0, 60) . '...' : ($product->description ?? 'No description available') }}
                        </p>

                        <div class="mb-3">
                            <div class="flex justify-between items-center">
                                <span class="text-orange-500 font-bold text-xl">
                                    KSh {{ number_format($product->display_price ?? 0, 2) }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-box mr-1"></i> {{ $stockQty }} left
                                </span>
                            </div>
                        </div>

                        @auth
                        @if(auth()->user()->user_type === 'student')
                        <button onclick="addToCart({{ $product->id }}, {{ $product->display_price ?? 0 }})"
                            class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg hover:scale-105 transition-transform"
                            {{ $stockQty <= 0 ? 'disabled' : '' }}>
                            <i class="fas fa-cart-plus mr-2"></i>
                            {{ $stockQty > 0 ? 'Add to Cart' : 'Out of Stock' }}
                        </button>
                        @endif
                        @else
                        <a href="{{ route('login') }}" class="block w-full text-center bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                            Login to Purchase
                        </a>
                        @endauth
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="glass-card p-12 text-center">
                <i class="fas fa-box-open text-gray-500 text-5xl mb-4"></i>
                <p class="text-gray-400">No products available at the moment.</p>
            </div>
            @endif
        </div>

        <!-- Recent Orders Section -->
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
                                <a href="{{ route('student.orders.show', $order->id) }}" class="text-orange-500 text-sm hover:text-orange-400">
                                    View Details <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('student.orders') }}" class="text-orange-500 hover:text-orange-400">
                    View All Orders <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        border-color: rgba(249, 115, 22, 0.5);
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

    button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<script>
    function addToCart(productId, price) {
        const button = event.currentTarget;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Adding...';

        fetch('{{ route("student.cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1,
                    price: price
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartCount(data.cart_count);
                    button.innerHTML = '<i class="fas fa-check mr-2"></i> Added!';
                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i> Add to Cart';
                        button.disabled = false;
                    }, 2000);
                } else {
                    showToast(data.message, 'error');
                    button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i> Add to Cart';
                    button.disabled = false;
                }
            })
            .catch(error => {
                showToast('Error adding to cart', 'error');
                button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i> Add to Cart';
                button.disabled = false;
            });
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    function updateCartCount(count) {
        const cartBadge = document.getElementById('cartCount');
        if (cartBadge) {
            cartBadge.textContent = count;
        }
    }

    // Load cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
        fetch('{{ route("student.cart.count") }}')
            .then(response => response.json())
            .then(data => {
                if (data.count) {
                    updateCartCount(data.count);
                }
            })
            .catch(error => console.log('Cart count error:', error));
    });
</script>
@endsection