@extends('layouts.app')

@section('title', 'Admin Dashboard - FOCUS Kenya')

@section('content')
<div class="fade-in">
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Admin Dashboard</h1>
        <p class="text-orange-100">Manage orders, users, and monitor system performance.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-shopping-cart text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $totalOrders }}</h3>
                <p class="text-gray-400 text-sm">Total Orders</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-users text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $totalUsers }}</h3>
                <p class="text-gray-400 text-sm">Total Users</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-chart-line text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">KSh {{ number_format($totalRevenue, 2) }}</h3>
                <p class="text-gray-400 text-sm">Total Revenue</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-yellow-500/20">
                <i class="fas fa-clock text-yellow-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $pendingOrders }}</h3>
                <p class="text-gray-400 text-sm">Pending Orders</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Recent Orders</h2>
            <div class="space-y-3">
                @foreach($recentOrders as $order)
                <div class="bg-gray-800/50 rounded-lg p-3">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-white font-semibold text-sm">#{{ $order->order_number }}</p>
                            <p class="text-gray-400 text-xs">{{ $order->user->first_name ?? 'N/A' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-orange-500 font-bold text-sm">KSh {{ number_format($order->total_amount, 2) }}</p>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-500">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Recent Users</h2>
            <div class="space-y-3">
                @foreach($recentUsers as $user)
                <div class="bg-gray-800/50 rounded-lg p-3">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-white font-semibold text-sm">{{ $user->first_name }} {{ $user->last_name }}</p>
                            <p class="text-gray-400 text-xs">{{ $user->email }}</p>
                        </div>
                        <div>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium 
                                {{ $user->user_type == 'student' ? 'bg-blue-500/20 text-blue-500' : 
                                   ($user->user_type == 'associate' ? 'bg-purple-500/20 text-purple-500' : 
                                   ($user->user_type == 'tatua_staff' ? 'bg-orange-500/20 text-orange-500' : 'bg-gray-500/20 text-gray-500')) }}">
                                {{ ucfirst(str_replace('_', ' ', $user->user_type)) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(249, 115, 22, 0.5);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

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