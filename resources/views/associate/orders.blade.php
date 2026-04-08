@extends('layouts.app')

@section('title', 'My Orders - Associate Portal')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">My Orders</h1>
        <p class="text-gray-400">Track your order history</p>
    </div>

    @if($orders->count() > 0)
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="glass-card p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <p class="text-white font-semibold text-lg">Order #{{ $order->order_number }}</p>
                    <p class="text-gray-400 text-sm">{{ $order->created_at->format('F d, Y - h:i A') }}</p>
                    <p class="text-purple-500 font-bold mt-1">KSh {{ number_format($order->total_amount, 2) }}</p>
                </div>

                <div class="mt-3 md:mt-0 text-right">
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
                        <a href="{{ route('associate.orders.show', $order->id) }}" class="text-purple-500 hover:text-purple-400 text-sm">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-4 pt-4">
                <p class="text-gray-400 text-sm">Items: {{ $order->items->count() }} product(s)</p>
                @if($order->payment_status === 'unpaid')
                <p class="text-red-500 text-sm mt-1">Payment pending</p>
                @elseif($order->payment_status === 'partially_paid')
                <p class="text-yellow-500 text-sm mt-1">Partially paid - Balance: KSh {{ number_format($order->total_amount - $order->paid_amount, 2) }}</p>
                @else
                <p class="text-green-500 text-sm mt-1">Payment completed</p>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @else
    <div class="glass-card p-12 text-center">
        <i class="fas fa-shopping-bag text-gray-500 text-6xl mb-4"></i>
        <h3 class="text-xl font-bold text-white mb-2">No orders yet</h3>
        <p class="text-gray-400 mb-6">Start shopping to see your orders here</p>
        <a href="{{ route('associate.products') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 inline-block">
            Browse Products
        </a>
    </div>
    @endif
</div>

<style>
    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(168, 85, 247, 0.2);
        border-radius: 1rem;
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        border-color: rgba(168, 85, 247, 0.5);
    }
</style>
@endsection