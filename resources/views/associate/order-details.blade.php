@extends('layouts.app')

@section('title', 'Order Details - Associate Portal')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <a href="{{ route('associate.orders') }}" class="text-orange-500 hover:text-orange-400 mb-4 inline-block transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Orders
        </a>
        <h1 class="text-3xl font-bold text-white">Order #{{ $order->order_number }}</h1>
        <p class="text-gray-400">Placed on {{ $order->created_at->format('F d, Y - h:i A') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Items -->
        <div class="lg:col-span-2">
            <div class="glass-card p-6">
                <h2 class="text-xl font-bold text-white mb-4">Order Items</h2>

                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 pb-4 border-b border-gray-700">
                        <div class="w-20 h-20 bg-gray-800 rounded-lg overflow-hidden">
                            @if($item->product && $item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-image text-gray-600 text-2xl"></i>
                            </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-semibold">{{ $item->product ? $item->product->name : 'Product Not Found' }}</h3>
                            <p class="text-gray-400 text-sm">Quantity: {{ $item->quantity }}</p>
                            <p class="text-orange-500 font-bold">KSh {{ number_format($item->price_at_time * $item->quantity, 2) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-400 text-sm">@ KSh {{ number_format($item->price_at_time, 2) }} each</p>
                            @php
                            $statusColors = ['pending' => 'bg-yellow-500', 'picked' => 'bg-green-500'];
                            $statusColor = $statusColors[$item->picked_status] ?? 'bg-gray-500';
                            @endphp
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $statusColor }} bg-opacity-20 mt-2">
                                {{ ucfirst($item->picked_status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="glass-card p-6 mb-6">
                <h2 class="text-xl font-bold text-white mb-4">Order Summary</h2>

                <div class="space-y-3">
                    <div class="flex justify-between text-gray-400">
                        <span>Subtotal</span>
                        <span>KSh {{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="border-t border-gray-700 pt-3">
                        <div class="flex justify-between text-white font-bold text-xl">
                            <span>Total</span>
                            <span>KSh {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6">
                <h2 class="text-xl font-bold text-white mb-4">Payment Status</h2>

                @php
                $percentage = $order->total_amount > 0 ? ($order->paid_amount / $order->total_amount) * 100 : 0;
                @endphp

                <div class="mb-4">
                    <div class="flex justify-between text-gray-400 text-sm mb-2">
                        <span>Paid: KSh {{ number_format($order->paid_amount, 2) }}</span>
                        <span>Remaining: KSh {{ number_format($order->total_amount - $order->paid_amount, 2) }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        <div class="bg-green-500 rounded-full h-2" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>

                @php
                $paymentStatusColors = [
                'unpaid' => 'bg-red-500',
                'partially_paid' => 'bg-yellow-500',
                'fully_paid' => 'bg-green-500'
                ];
                $paymentStatusColor = $paymentStatusColors[$order->payment_status] ?? 'bg-gray-500';
                @endphp
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $paymentStatusColor }} bg-opacity-20">
                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                </span>

                @if($order->order_status === 'ready_for_pickup')
                <div class="mt-4 p-3 bg-green-500/10 rounded-lg border border-green-500/20">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span class="text-green-400 text-sm">Your order is ready for pickup!</span>
                </div>
                @endif

                @if($order->order_status === 'delivered')
                <div class="mt-4 p-3 bg-blue-500/10 rounded-lg border border-blue-500/20">
                    <i class="fas fa-truck text-blue-500 mr-2"></i>
                    <span class="text-blue-400 text-sm">Order delivered on {{ $order->delivered_at ? $order->delivered_at->format('M d, Y') : 'N/A' }}</span>
                </div>
                @endif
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
@endsection