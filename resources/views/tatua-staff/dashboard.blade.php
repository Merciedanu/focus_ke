@extends('layouts.app')

@section('title', 'TATUA Staff Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-2xl p-8 mb-8 text-white">
            <h1 class="text-3xl font-bold mb-2">TATUA Stock Management</h1>
            <p class="text-orange-100">Manage merchandise inventory and process pickups.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-card p-6 text-center">
                <i class="fas fa-tshirt text-orange-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $totalProducts }}</h3>
                <p class="text-gray-400">Total Products</p>
            </div>
            <div class="glass-card p-6 text-center">
                <i class="fas fa-boxes text-orange-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $totalStock }}</h3>
                <p class="text-gray-400">Total Stock</p>
            </div>
            <div class="glass-card p-6 text-center">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $lowStockCount }}</h3>
                <p class="text-gray-400">Low Stock Alerts</p>
            </div>
            <div class="glass-card p-6 text-center">
                <i class="fas fa-truck text-blue-500 text-3xl mb-3"></i>
                <h3 class="text-2xl font-bold text-white">{{ $pendingPickups->count() }}</h3>
                <p class="text-gray-400">Pending Pickups</p>
            </div>
        </div>

        <div class="glass-card p-6">
            <h2 class="text-2xl font-bold text-white mb-4">Stock Management</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="text-gray-400 border-b border-gray-700">
                        <tr>
                            <th class="text-left py-3">Product</th>
                            <th class="text-left py-3">SKU</th>
                            <th class="text-center py-3">Current Stock</th>
                            <th class="text-center py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="border-b border-gray-800">
                            <td class="py-3 text-white">{{ $product->name }}</td>
                            <td class="py-3 text-gray-400">{{ $product->sku }}</td>
                            <td class="py-3 text-center">
                                <span class="font-bold {{ $product->stock->quantity <= 5 ? 'text-red-500' : 'text-green-500' }}">
                                    {{ $product->stock->quantity ?? 0 }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <form method="POST" action="{{ route('tatua.update-stock', $product->id) }}" class="inline">
                                    @csrf
                                    <input type="number" name="quantity" value="1" min="1" class="w-20 px-2 py-1 bg-gray-700 rounded">
                                    <select name="type" class="px-2 py-1 bg-gray-700 rounded">
                                        <option value="add">Add</option>
                                        <option value="reduce">Reduce</option>
                                    </select>
                                    <button type="submit" class="bg-orange-600 px-3 py-1 rounded hover:bg-orange-700">Update</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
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
        padding: 1.5rem;
    }
</style>
@endsection