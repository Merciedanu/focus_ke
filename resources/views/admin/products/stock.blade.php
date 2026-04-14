@extends('layouts.app')

@section('title', 'Manage Stock - TATUA Staff')

@section('content')
<div class="fade-in">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">Manage Stock</h1>
            <p class="text-gray-400">{{ $product->name }} ({{ $product->sku }})</p>
        </div>
        <a href="{{ route('tatua.products.index') }}" class="text-orange-500 hover:text-orange-400 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Products
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Current Stock Card -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Current Stock</h2>
            <div class="text-center py-8">
                <div class="text-6xl font-bold {{ $product->stock_quantity <= 5 ? 'text-red-500' : 'text-green-500' }} mb-2">
                    {{ $product->stock_quantity }}
                </div>
                <p class="text-gray-400">units available</p>
                @if($product->stock_quantity <= $product->low_stock_threshold)
                    <div class="mt-4 p-3 bg-yellow-500/10 rounded-lg border border-yellow-500/20">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                        <span class="text-yellow-400">Low stock alert! Threshold: {{ $product->low_stock_threshold }}</span>
                    </div>
                    @endif
            </div>
        </div>

        <!-- Add Stock Card -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Add Stock</h2>
            <form method="POST" action="{{ route('tatua.products.add-stock', $product) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Quantity to Add</label>
                    <input type="number" name="quantity" min="1" required
                        class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="3"
                        class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none"
                        placeholder="Reason for adding stock..."></textarea>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-2 rounded-lg hover:scale-105 transition-transform">
                    <i class="fas fa-plus-circle mr-2"></i> Add Stock
                </button>
            </form>
        </div>

        <!-- Adjust Stock Card -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Adjust Stock</h2>
            <form method="POST" action="{{ route('tatua.products.adjust-stock', $product) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">New Stock Quantity</label>
                    <input type="number" name="quantity" value="{{ $product->stock_quantity }}" min="0" required
                        class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Reason for Adjustment *</label>
                    <textarea name="notes" rows="3" required
                        class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none"
                        placeholder="e.g., Damaged items, inventory correction..."></textarea>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 text-white py-2 rounded-lg hover:scale-105 transition-transform">
                    <i class="fas fa-edit mr-2"></i> Adjust Stock
                </button>
            </form>
        </div>

        <!-- Stock Movement History -->
        <div class="glass-card p-6 lg:col-span-2">
            <h2 class="text-xl font-bold text-white mb-4">Stock Movement History</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="text-gray-400 border-b border-gray-700">
                        <tr>
                            <th class="text-left py-3">Date</th>
                            <th class="text-left py-3">Type</th>
                            <th class="text-right py-3">Change</th>
                            <th class="text-right py-3">Previous</th>
                            <th class="text-right py-3">New</th>
                            <th class="text-left py-3">Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockMovements as $movement)
                        <tr class="border-b border-gray-800">
                            <td class="py-3 text-gray-400">{{ $movement->performed_at->format('M d, Y H:i') }}</td>
                            <td class="py-3">
                                <span class="inline-flex px-2 py-1 rounded text-xs font-medium 
                                    {{ $movement->movement_type == 'received' ? 'bg-green-500/20 text-green-500' : 
                                       ($movement->movement_type == 'sold' ? 'bg-blue-500/20 text-blue-500' : 'bg-yellow-500/20 text-yellow-500') }}">
                                    {{ ucfirst($movement->movement_type) }}
                                </span>
                            </td>
                            <td class="py-3 text-right {{ $movement->quantity_change > 0 ? 'text-green-500' : 'text-red-500' }}">
                                {{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}
                            </td>
                            <td class="py-3 text-right text-gray-400">{{ $movement->previous_stock }}</td>
                            <td class="py-3 text-right text-white font-semibold">{{ $movement->new_stock }}</td>
                            <td class="py-3 text-gray-400">{{ $movement->notes ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">No stock movements recorded</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($stockMovements->hasPages())
            <div class="mt-4">
                {{ $stockMovements->links() }}
            </div>
            @endif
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