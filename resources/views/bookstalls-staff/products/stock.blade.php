@extends('layouts.app')

@section('title', 'Stock Management - ' . $product->name)

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Stock Management: {{ $product->name }}</h1>
            <p class="text-gray-400 text-sm mt-1">SKU: {{ $product->sku }}</p>
        </div>
        <a href="{{ route('bookstalls.products.index') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Back to Products
        </a>
    </div>

    <!-- Current Stock Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="glass-card p-6 text-center">
            <i class="fas fa-boxes text-orange-500 text-3xl mb-3"></i>
            <h3 class="text-gray-400 text-sm mb-1">Current Stock</h3>
            <p class="text-4xl font-bold text-white">{{ $product->stock_quantity }}</p>
            <p class="text-gray-500 text-xs mt-2">Units available</p>
        </div>
        <div class="glass-card p-6 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-3"></i>
            <h3 class="text-gray-400 text-sm mb-1">Low Stock Threshold</h3>
            <p class="text-4xl font-bold text-yellow-500">{{ $product->low_stock_threshold }}</p>
            <p class="text-gray-500 text-xs mt-2">Alert when below this</p>
        </div>
        <div class="glass-card p-6 text-center">
            <i class="fas fa-chart-line text-green-500 text-3xl mb-3"></i>
            <h3 class="text-gray-400 text-sm mb-1">Stock Status</h3>
            @php $stockStatus = $product->stock_status; @endphp
            <p class="text-2xl font-bold {{ $stockStatus['class'] === 'bg-green-500' ? 'text-green-500' : ($stockStatus['class'] === 'bg-yellow-500' ? 'text-yellow-500' : 'text-red-500') }}">
                {{ $stockStatus['text'] }}
            </p>
        </div>
    </div>

    <!-- Add Stock Form -->
    <div class="glass-card p-6 mb-8">
        <h2 class="text-xl font-bold text-white mb-4">Add Stock</h2>
        <form action="{{ route('bookstalls.products.add-stock', $product) }}" method="POST" class="flex gap-4 items-end">
            @csrf
            <div class="flex-1">
                <label class="block text-white mb-2">Quantity to Add</label>
                <input type="number" name="quantity" required min="1" class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
            </div>
            <div class="flex-1">
                <label class="block text-white mb-2">Notes (Optional)</label>
                <input type="text" name="notes" placeholder="e.g., Restock from supplier" class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-plus mr-2"></i>Add Stock
                </button>
            </div>
        </form>
    </div>

    <!-- Stock Movement History -->
    <div class="glass-card p-6">
        <h2 class="text-xl font-bold text-white mb-4">Stock Movement History</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">Date</th>
                        <th class="text-center py-3">Change</th>
                        <th class="text-center py-3">Previous</th>
                        <th class="text-center py-3">New</th>
                        <th class="text-left py-3">Type</th>
                        <th class="text-left py-3">Notes</th>
                        <th class="text-left py-3">Performed By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockMovements as $movement)
                    <tr class="border-b border-gray-800">
                        <td class="py-3 text-gray-400">{{ $movement->performed_at->format('M d, Y H:i') }}</td>
                        <td class="py-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $movement->quantity_change > 0 ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                                <i class="fas {{ $movement->quantity_change > 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                                {{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}
                            </span>
                        </td>
                        <td class="py-3 text-center text-gray-400">{{ $movement->previous_stock }}</td>
                        <td class="py-3 text-center text-white font-bold">{{ $movement->new_stock }}</td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded text-xs font-medium bg-blue-500/20 text-blue-400">
                                {{ ucfirst($movement->movement_type) }}
                            </span>
                        </td>
                        <td class="py-3 text-gray-400 text-sm">{{ $movement->notes ?? '-' }}</td>
                        <td class="py-3 text-gray-400 text-sm">{{ $movement->performer->full_name ?? 'System' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-500">No stock movements recorded yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $stockMovements->links() }}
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
@endsection