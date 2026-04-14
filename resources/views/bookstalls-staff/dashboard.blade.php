@extends('layouts.app')

@section('title', 'Bookstalls Staff Dashboard')

@section('content')
<div class="fade-in">
    <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Bookstalls Stock Management</h1>
        <p class="text-orange-100">Manage book inventory in real-time</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-book text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $totalProducts ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Total Products</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-500/20">
                <i class="fas fa-boxes text-blue-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $totalStock ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Total Stock</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-yellow-500/20">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-yellow-500">{{ $lowStockCount ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Low Stock (<5)< /p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-500/20">
                <i class="fas fa-times-circle text-red-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-red-500">{{ $outOfStockCount ?? 0 }}</h3>
                <p class="text-gray-400 text-sm">Out of Stock</p>
            </div>
        </div>
    </div>

    <div class="glass-card p-6">
        <h2 class="text-2xl font-bold text-white mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('bookstalls.products.index') }}" class="bg-orange-600 text-white p-4 rounded-lg text-center hover:bg-orange-700 transition">
                <i class="fas fa-plus-circle mr-2"></i> Add Product
            </a>
            <a href="{{ route('bookstalls.stock.management') }}" class="bg-green-600 text-white p-4 rounded-lg text-center hover:bg-green-700 transition">
                <i class="fas fa-boxes mr-2"></i> Manage Stock
            </a>
            <a href="{{ route('bookstalls.pickups') }}" class="bg-blue-600 text-white p-4 rounded-lg text-center hover:bg-blue-700 transition">
                <i class="fas fa-truck mr-2"></i> View Pickups
            </a>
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
        padding: 1.5rem;
    }
</style>
@endsection