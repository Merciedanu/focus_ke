@extends('layouts.app')

@section('title', 'Checkout - Student Portal')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Checkout</h1>
        <p class="text-gray-400">Complete your purchase</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('student.checkout.process') }}" id="checkoutForm">
                @csrf

                <div class="glass-card p-6 mb-6">
                    <h2 class="text-xl font-bold text-white mb-4">Order Summary</h2>

                    <div class="space-y-4 max-h-96 overflow-y-auto mb-6">
                        @foreach($cart as $productId => $item)
                        @php
                        $product = \App\Models\Product::find($productId);
                        @endphp
                        @if($product)
                        <div class="flex gap-4 pb-4 border-b border-gray-700">
                            <div class="w-16 h-16 bg-gray-800 rounded-lg overflow-hidden flex-shrink-0">
                                @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-image text-gray-600 text-xl"></i>
                                </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="text-white font-semibold">{{ $product->name }}</h3>
                                <p class="text-gray-400 text-sm">Quantity: {{ $item['quantity'] }}</p>
                                <p class="text-orange-500 font-bold">KSh {{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-400 text-sm">@ KSh {{ number_format($item['price'], 2) }} each</p>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>

                    <div class="border-t border-gray-700 pt-4">
                        <div class="flex justify-between text-white font-bold text-xl">
                            <span>Total</span>
                            <span>KSh {{ number_format($cartTotal, 2) }}</span>
                        </div>
                        <p class="text-green-500 text-sm mt-2">
                            <i class="fas fa-tag mr-1"></i> 10% student discount applied!
                        </p>
                    </div>
                </div>

                <div class="glass-card p-6">
                    <h2 class="text-xl font-bold text-white mb-4">Payment Method</h2>

                    <div class="space-y-3">
                        <label class="flex items-center p-4 bg-gray-800/50 rounded-lg cursor-pointer hover:bg-gray-700/50 transition">
                            <input type="radio" name="payment_method" value="mpesa" class="mr-3 text-orange-500" required>
                            <i class="fas fa-mobile-alt text-green-500 text-2xl mr-3"></i>
                            <div>
                                <p class="text-white font-semibold">M-Pesa</p>
                                <p class="text-gray-400 text-sm">Pay using M-Pesa STK Push</p>
                            </div>
                        </label>

                        <label class="flex items-center p-4 bg-gray-800/50 rounded-lg cursor-pointer hover:bg-gray-700/50 transition">
                            <input type="radio" name="payment_method" value="cash" class="mr-3 text-orange-500">
                            <i class="fas fa-money-bill-wave text-yellow-500 text-2xl mr-3"></i>
                            <div>
                                <p class="text-white font-semibold">Cash on Pickup</p>
                                <p class="text-gray-400 text-sm">Pay when you pick up your items</p>
                            </div>
                        </label>
                    </div>

                    <div id="mpesaFields" class="mt-4 hidden">
                        <label class="block text-gray-300 mb-2">M-Pesa Phone Number</label>
                        <input type="tel" name="mpesa_phone" placeholder="0712345678"
                            class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        <p class="text-gray-500 text-xs mt-2">You will receive a prompt on your phone to complete payment</p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-3 rounded-lg font-semibold hover:scale-105 transition-transform mt-6">
                    <i class="fas fa-check-circle mr-2"></i> Place Order
                </button>
            </form>
        </div>

        <!-- Order Tips -->
        <div class="lg:col-span-1">
            <div class="glass-card p-6 sticky top-24">
                <h2 class="text-xl font-bold text-white mb-4">Order Information</h2>

                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-truck text-orange-500 mt-1"></i>
                        <div>
                            <p class="text-white font-semibold">Free Shipping</p>
                            <p class="text-gray-400 text-sm">No delivery fees on all orders</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <i class="fas fa-percent text-orange-500 mt-1"></i>
                        <div>
                            <p class="text-white font-semibold">Student Discount</p>
                            <p class="text-gray-400 text-sm">10% discount automatically applied</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <i class="fas fa-hand-holding-usd text-orange-500 mt-1"></i>
                        <div>
                            <p class="text-white font-semibold">Lipa Mdogo Mdogo</p>
                            <p class="text-gray-400 text-sm">Pay 50% to receive items after STEM/CMF approval</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <i class="fas fa-clock text-orange-500 mt-1"></i>
                        <div>
                            <p class="text-white font-semibold">Processing Time</p>
                            <p class="text-gray-400 text-sm">Orders processed within 2-3 business days</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-orange-500/10 rounded-lg border border-orange-500/20">
                    <i class="fas fa-info-circle text-orange-500 mr-2"></i>
                    <span class="text-orange-400 text-sm">By placing this order, you agree to our terms and conditions.</span>
                </div>
            </div>
        </div>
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
</style>

<script>
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const mpesaFields = document.getElementById('mpesaFields');
            if (this.value === 'mpesa') {
                mpesaFields.classList.remove('hidden');
            } else {
                mpesaFields.classList.add('hidden');
            }
        });
    });
</script>
@endsection