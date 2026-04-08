@extends('layouts.app')

@section('title', 'Products - FOCUS Kenya')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-4">All Products</h1>

            <!-- Filter Tabs -->
            <div class="flex space-x-4 border-b border-gray-700 pb-4">
                <a href="{{ route('products.index') }}"
                    class="px-4 py-2 rounded-lg {{ !request('source') ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white' }}">
                    All
                </a>
                <a href="{{ route('products.index', ['source' => 'tatua']) }}"
                    class="px-4 py-2 rounded-lg {{ request('source') === 'tatua' ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white' }}">
                    <i class="fas fa-tshirt mr-2"></i>TATUA
                </a>
                <a href="{{ route('products.index', ['source' => 'bookstalls']) }}"
                    class="px-4 py-2 rounded-lg {{ request('source') === 'bookstalls' ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white' }}">
                    <i class="fas fa-book mr-2"></i>Bookstalls
                </a>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="product-card">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x200?text=' . urlencode($product->name) }}"
                        alt="{{ $product->name }}"
                        class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                    <div class="absolute top-2 right-2">
                        <x-stock-badge :product="$product" />
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold text-white mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-400 text-sm mb-3">{{ Str::limit($product->description, 60) }}</p>

                    <div class="mb-3">
                        <div class="flex items-center justify-between">
                            <span class="text-orange-500 font-bold text-xl">
                                KSh {{ number_format($product->getPriceForUserType(auth()->user()->user_type ?? 'student'), 2) }}
                            </span>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">
                                    <i class="fas fa-box mr-1"></i> Stock: {{ $product->stock_quantity }}
                                </p>
                                @if($product->stock_quantity > 0 && $product->stock_quantity <= $product->low_stock_threshold)
                                    <p class="text-xs text-yellow-500 mt-1">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Low stock!
                                    </p>
                                    @endif
                            </div>
                        </div>
                    </div>

                    @auth
                    @if(in_array(auth()->user()->user_type, ['student', 'associate']))
                    <button onclick="addToCart({{ $product->id }})"
                        class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg hover:scale-105 transition-transform"
                        {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                        <i class="fas fa-cart-plus mr-2"></i>
                        {{ $product->stock_quantity > 0 ? 'Add to Cart' : 'Out of Stock' }}
                    </button>
                    @else
                    <a href="{{ route('products.show', $product->id) }}"
                        class="block w-full text-center bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                        View Details
                    </a>
                    @endif
                    @else
                    <a href="{{ route('products.show', $product->id) }}"
                        class="block w-full text-center bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                        View Details
                    </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
</div>

<style>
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
    function addToCart(productId) {
        const route = '{{ auth()->user()->user_type === "student" ? route("student.cart.add") : route("associate.cart.add") }}';

        fetch(route, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartCount(data.cart_count);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Error adding to cart', 'error');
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
</script>
@endsection