@extends('layouts.app')

@section('title', 'My Cart - Student Portal')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Shopping Cart</h1>
        <p class="text-gray-400">Review your items before checkout</p>
    </div>

    @if(count($items) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($items as $item)
            <div class="glass-card p-4 cart-item" data-id="{{ $item['id'] }}" data-max-stock="{{ $item['stock'] }}">
                <div class="flex gap-4">
                    <div class="w-24 h-24 bg-gray-800 rounded-lg overflow-hidden flex-shrink-0">
                        @if($item['image'])
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-image text-gray-600 text-3xl"></i>
                        </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-white font-semibold text-lg">{{ $item['name'] }}</h3>
                                <p class="text-orange-500 font-bold mt-1">KSh {{ number_format($item['price'], 2) }}</p>
                                <p class="text-gray-500 text-xs">Student price (10% discount applied)</p>
                            </div>
                            <button onclick="removeItem({{ $item['id'] }})" class="text-red-500 hover:text-red-400">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>

                        <div class="flex justify-between items-center mt-4">
                            <div class="flex items-center space-x-3">
                                <button onclick="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] - 1 }})"
                                    class="w-8 h-8 bg-gray-700 rounded-lg hover:bg-gray-600 transition"
                                    {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                    <i class="fas fa-minus text-white text-sm"></i>
                                </button>
                                <span class="text-white font-semibold w-12 text-center">{{ $item['quantity'] }}</span>
                                <button onclick="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] + 1 }})"
                                    class="w-8 h-8 bg-gray-700 rounded-lg hover:bg-gray-600 transition"
                                    {{ $item['quantity'] >= $item['stock'] ? 'disabled' : '' }}>
                                    <i class="fas fa-plus text-white text-sm"></i>
                                </button>
                            </div>
                            <p class="text-white font-bold">KSh <span class="item-subtotal">{{ number_format($item['subtotal'], 2) }}</span></p>
                        </div>

                        @if($item['stock'] <= 5 && $item['stock']> 0)
                            <p class="text-yellow-500 text-xs mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Only {{ $item['stock'] }} left in stock!
                            </p>
                            @endif
                    </div>
                </div>
            </div>
            @endforeach

            <button onclick="clearCart()" class="text-red-500 hover:text-red-400 text-sm">
                <i class="fas fa-trash-alt mr-1"></i> Clear Cart
            </button>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="glass-card p-6 sticky top-24">
                <h2 class="text-xl font-bold text-white mb-4">Order Summary</h2>

                <div class="space-y-3 border-b border-gray-700 pb-4">
                    <div class="flex justify-between text-gray-400">
                        <span>Subtotal ({{ count($items) }} items)</span>
                        <span>KSh <span id="subtotal">{{ number_format($total, 2) }}</span></span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Student Discount (10%)</span>
                        <span class="text-green-500">Applied</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                </div>

                <div class="flex justify-between text-white font-bold text-xl mt-4">
                    <span>Total</span>
                    <span>KSh <span id="total">{{ number_format($total, 2) }}</span></span>
                </div>

                <a href="{{ route('student.checkout') }}"
                    class="block w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white text-center py-3 rounded-lg mt-6 hover:scale-105 transition-transform">
                    Proceed to Checkout
                </a>

                <a href="{{ route('products.index') }}" class="block w-full text-center text-orange-500 hover:text-orange-400 mt-4">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="glass-card p-12 text-center">
        <i class="fas fa-shopping-cart text-gray-500 text-6xl mb-4"></i>
        <h3 class="text-xl font-bold text-white mb-2">Your cart is empty</h3>
        <p class="text-gray-400 mb-6">Looks like you haven't added any items yet</p>
        <a href="{{ route('products.index') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-6 py-3 rounded-lg hover:scale-105 transition-transform inline-block">
            Browse Products
        </a>
    </div>
    @endif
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

    button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<script>
    function updateQuantity(productId, newQuantity) {
        if (newQuantity < 1) return;

        const cartItem = document.querySelector(`.cart-item[data-id="${productId}"]`);
        const maxStock = parseInt(cartItem.dataset.maxStock);

        if (newQuantity > maxStock) {
            showToast(`Only ${maxStock} items available in stock!`, 'error');
            return;
        }

        fetch(`/student/cart/update/${productId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    quantity: newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    showToast(data.message, 'error');
                }
            });
    }

    function removeItem(productId) {
        if (confirm('Remove this item from cart?')) {
            fetch(`/student/cart/remove/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }
    }

    function clearCart() {
        if (confirm('Clear your entire cart?')) {
            fetch('/student/cart/clear', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }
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
</script>
@endsection