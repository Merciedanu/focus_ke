@extends('layouts.app')

@section('content')
<nav class="fixed top-0 left-0 right-0 z-50 bg-slate-900/80 backdrop-blur-md border-b border-orange-500/20">
    <div class="max-w-7xl mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center transform rotate-45">
                    <i class="fas fa-cross text-white text-xl transform -rotate-45"></i>
                </div>
                <span class="text-xl font-bold text-white">FOCUS <span class="text-orange-500">Kenya</span></span>
            </div>
            <div class="hidden md:flex space-x-6">
                <a href="{{ route('student.dashboard') }}" class="text-gray-300 hover:text-white">Dashboard</a>
                <a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white">Shop</a>
                <a href="{{ route('student.cart') }}" class="text-orange-500 font-semibold">Cart</a>
                <a href="{{ route('student.orders') }}" class="text-gray-300 hover:text-white">Orders</a>
                <a href="{{ route('student.profile') }}" class="text-gray-300 hover:text-white">Profile</a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-gray-300 hover:text-white">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="pt-20 pb-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-white mb-8">Shopping Cart</h1>

        @if(session('success'))
        <div class="bg-green-500/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        @if(count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-slate-800/50 rounded-xl overflow-hidden">
                    <table class="w-full">
                        <thead class="border-b border-gray-700">
                            <tr class="text-left text-gray-400">
                                <th class="p-4">Product</th>
                                <th class="p-4">Price</th>
                                <th class="p-4">Quantity</th>
                                <th class="p-4">Subtotal</th>
                                <th class="p-4"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                            <tr class="border-b border-gray-800">
                                <td class="p-4 text-white">{{ $item['name'] }}</td>
                                <td class="p-4 text-white">KES {{ number_format($item['price'], 2) }}</td>
                                <td class="p-4">{{ $item['quantity'] }}</td>
                                <td class="p-4 text-orange-500">KES {{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                <td class="p-4">
                                    <form action="{{ route('student.cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-400">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="lg:col-span-1">
                <div class="bg-slate-800/50 rounded-xl p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-4">Order Summary</h2>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-400">Subtotal</span>
                        <span class="text-white">KES {{ number_format($cartTotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-400">Discount (10%)</span>
                        <span class="text-green-500">- KES {{ number_format($discount, 2) }}</span>
                    </div>
                    <div class="border-t border-gray-700 pt-2 mt-2">
                        <div class="flex justify-between">
                            <span class="text-white font-bold">Total</span>
                            <span class="text-orange-500 font-bold">KES {{ number_format($grandTotal, 2) }}</span>
                        </div>
                    </div>
                    <a href="{{ route('student.checkout') }}" class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center py-3 rounded-lg mt-4">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
        @else
        <div class="bg-slate-800/50 rounded-xl p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-600 mb-4"></i>
            <p class="text-gray-400">Your cart is empty</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-orange-500 text-white px-6 py-2 rounded-lg mt-4">Start Shopping</a>
        </div>
        @endif
    </div>
</div>
@endsection