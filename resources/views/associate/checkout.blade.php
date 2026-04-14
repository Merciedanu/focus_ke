@extends('layouts.app')

@section('title', 'Checkout - Associate Portal')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Checkout</h1>
        <p class="text-gray-400">Complete your purchase</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('associate.checkout.place') }}" id="checkoutForm">
                @csrf

                <div class="glass-card p-6 mb-6">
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

                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-3 rounded-lg font-semibold hover:scale-105 transition-transform">
                    Place Order
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="glass-card p-6 sticky top-24">
                <h2 class="text-xl font-bold text-white mb-4">Order Summary</h2>

                <div class="space-y-3 max-h-96 overflow-y-auto mb-4">
                    @foreach($items as $item)
                    <div class="flex justify-between text-gray-300 text-sm">
                        <span>{{ $item['product']->name }} x{{ $item['quantity'] }}</span>
                        <span>KSh {{ number_format($item['subtotal'], 2) }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-700 pt-4">
                    <div class="flex justify-between text-white font-bold text-xl">
                        <span>Total</span>
                        <span>KSh {{ number_format($total, 2) }}</span>
                    </div>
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