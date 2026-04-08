@extends('layouts.app')

@section('title', 'STEM Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-2xl p-8 mb-8 text-white">
            <h1 class="text-3xl font-bold mb-2">STEM Dashboard</h1>
            <p class="text-green-100">Manage student approvals and pickups for your campus.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-card p-6 text-center">
                <i class="fas fa-clock text-yellow-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $pendingApprovals }}</h3>
                <p class="text-gray-400">Pending Approvals</p>
            </div>
            <div class="glass-card p-6 text-center">
                <i class="fas fa-box-open text-blue-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $readyForPickup }}</h3>
                <p class="text-gray-400">Ready for Pickup</p>
            </div>
            <div class="glass-card p-6 text-center">
                <i class="fas fa-shopping-bag text-orange-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $totalOrders }}</h3>
                <p class="text-gray-400">Total Orders</p>
            </div>
            <div class="glass-card p-6 text-center">
                <i class="fas fa-check-circle text-green-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $deliveredOrders }}</h3>
                <p class="text-gray-400">Delivered</p>
            </div>
        </div>

        <div class="glass-card p-6">
            <h2 class="text-2xl font-bold text-white mb-4">Pending Approvals</h2>
            @foreach($pendingOrders as $order)
            <div class="bg-gray-800/50 rounded-lg p-4 mb-3">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-white font-semibold">Order #{{ $order->order_number }}</p>
                        <p class="text-gray-400 text-sm">Student: {{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                        <p class="text-orange-500">KSh {{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <form method="POST" action="{{ route('stem.approve-order', $order->id) }}">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                            <i class="fas fa-check mr-2"></i> Approve
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(34, 197, 94, 0.2);
        border-radius: 1rem;
    }
</style>
@endsection