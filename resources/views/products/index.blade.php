@extends('layouts.app')

@section('title', 'Products - FOCUS Kenya')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">All Products</h1>
        <p class="text-gray-400">Browse our collection of merchandise and books</p>
    </div>

    <!-- Filter Tabs -->
    <div class="flex space-x-4 border-b border-orange-500/20 pb-4 mb-8">
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg transition {{ !request('source') ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white' }}">All</a>
        <a href="{{ route('products.index', ['source' => 'tatua']) }}" class="px-4 py-2 rounded-lg transition {{ request('source') === 'tatua' ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white' }}"><i class="fas fa-tshirt mr-2"></i>TATUA</a>
        <a href="{{ route('products.index', ['source' => 'bookstalls']) }}" class="px-4 py-2 rounded-lg transition {{ request('source') === 'bookstalls' ? 'bg-orange-500 text-white' : 'text-gray-400 hover:text-white' }}"><i class="fas fa-book mr-2"></i>Bookstalls</a>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="productsGrid">
        @foreach($products as $product)
        @php
        $userType = auth()->check() ? auth()->user()->user_type : 'student';

        // Show appropriate price based on user type
        if ($userType === 'student') {
        // Student gets 30% discount + additional 10%
        $displayPrice = $product->student_price * 0.9;
        $originalPrice = $product->associate_price;
        $savings = $originalPrice - $displayPrice;
        } elseif ($userType === 'associate') {
        $displayPrice = $product->associate_price;
        $originalPrice = null;
        $savings = null;
        } else {
        $displayPrice = $product->associate_price;
        $originalPrice = null;
        $savings = null;
        }

        $cart = session()->get('cart', []);
        $reservedQty = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;
        $totalStock = $product->stock_quantity ?? 0;
        $availableStock = $totalStock - $reservedQty;

        if ($availableStock <= 0) {
            $stockClass='bg-red-500' ;
            $stockIcon='fa-times-circle' ;
            $stockText='Out of Stock' ;
            } elseif ($availableStock <=5) {
            $stockClass='bg-yellow-500' ;
            $stockIcon='fa-exclamation-triangle' ;
            $stockText='Low Stock' ;
            } else {
            $stockClass='bg-green-500' ;
            $stockIcon='fa-check-circle' ;
            $stockText='In Stock' ;
            }
            @endphp
            <div class="product-card" data-product-id="{{ $product->id }}">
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
            </div>
            <span class="stock-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $stockClass }} bg-opacity-20">
                <i class="fas {{ $stockIcon }} mr-1"></i>
                <span class="stock-text">{{ $stockText }}</span>
            </span>
    </div>
    @if($userType === 'student' && $savings)
    <div class="absolute bottom-2 left-2">
        <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">
            Save {{ formatMoney($savings) }}
        </span>
    </div>
    @endif
</div>
<div class="p-4">
    <h3 class="text-lg font-bold text-white mb-2">{{ $product->name }}</h3>
    <p class="text-gray-400 text-sm mb-3">{{ strlen($product->description ?? '') > 80 ? substr($product->description, 0, 80) . '...' : ($product->description ?? 'No description') }}</p>
    <div class="mb-3">
        <div class="flex justify-between items-center">
            <div>
                <span class="text-orange-500 font-bold text-xl">{{ formatMoney($displayPrice) }}</span>
                @if($userType === 'student' && $originalPrice)
                <span class="text-gray-500 text-sm line-through ml-2">{{ formatMoney($originalPrice) }}</span>
                @endif
            </div>
            <span class="text-xs text-gray-500"><i class="fas fa-box mr-1"></i> <span class="stock-quantity">{{ $availableStock }}</span> left</span>
        </div>
        @if($reservedQty > 0)
        <p class="text-xs text-blue-500 mt-1"><i class="fas fa-shopping-cart mr-1"></i> {{ $reservedQty }} in your cart</p>
        @endif
    </div>
    @auth
    @if(auth()->user()->user_type === 'student')
    <button onclick="addToCart({{ $product->id }})" class="add-to-cart-btn w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg hover:scale-105 transition-transform" {{ $availableStock <= 0 ? 'disabled' : '' }}>
        <i class="fas fa-cart-plus mr-2"></i>
        <span class="btn-text">{{ $availableStock > 0 ? 'Add to Cart' : 'Out of Stock' }}</span>
    </button>
    @else
    <button disabled class="w-full bg-gray-700 text-gray-400 px-4 py-2 rounded-lg cursor-not-allowed">
        <i class="fas fa-lock mr-2"></i>Associates contact admin
    </button>
    @endif
    @else
    <a href="{{ route('login') }}" class="block w-full text-center bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Login to Purchase</a>
    @endauth
</div>
</div>
@endforeach
</div>

<div class="mt-8">{{ $products->withQueryString()->links() }}</div>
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
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateCartCount(data.cart_count);
                    if (window.stockManager) window.stockManager.refreshProduct(productId);
                    button.innerHTML = '<i class="fas fa-check mr-2"></i> Added!';
                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i><span class="btn-text"> Add to Cart</span>';
                        button.disabled = false;
                    }, 2000);
                } else {
                    showToast(data.message, 'error');
                    button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i><span class="btn-text"> Add to Cart</span>';
                    button.disabled = false;
                }
            })
            .catch(error => {
                showToast('Error adding to cart', 'error');
                button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i><span class="btn-text"> Add to Cart</span>';
                button.disabled = false;
            });
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    function updateCartCount(count) {
        const badge = document.getElementById('cartBadge');
        if (badge) badge.textContent = count;
    }
</script>
@endsection