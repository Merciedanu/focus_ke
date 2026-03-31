@extends('layouts.admin')

@section('title', 'Manage Stock - ' . $product->name)
@section('header', 'Stock Management: ' . $product->name)

@section('content')
<div class="space-y-6">
    <!-- Current Stock Card -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Current Stock</p>
                <p class="text-4xl font-bold text-primary">{{ $product->stock->quantity ?? 0 }}</p>
                @if(($product->stock->quantity ?? 0) <= $product->low_stock_threshold)
                    <p class="text-xs text-red-500 mt-1">⚠️ Low stock alert! Threshold: {{ $product->low_stock_threshold }}</p>
                    @endif
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Last Restocked</p>
                <p class="text-sm font-medium">{{ $product->stock->last_restocked ? $product->stock->last_restocked->format('M d, Y') : 'Never' }}</p>
            </div>
        </div>
    </div>

    <!-- Update Stock Form -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold mb-4">Update Stock</h3>
        <form action="{{ route('admin.products.update-stock', $product) }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Operation *</label>
                    <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                        <option value="add">Add Stock</option>
                        <option value="subtract">Remove Stock</option>
                        <option value="set">Set Exact Quantity</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                    <input type="number"
                        name="quantity"
                        required
                        min="1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <input type="text"
                        name="notes"
                        placeholder="Optional notes"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2 bg-accent text-white rounded-lg hover:bg-opacity-90 transition">
                    Update Stock
                </button>
            </div>
        </form>
    </div>

    <!-- Stock Movement History -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Stock Movement History</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Change</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Previous</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">New</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Performed By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($stockMovements as $movement)
                    <tr class="table-row-hover">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $movement->performed_at->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($movement->movement_type == 'received') bg-green-100 text-green-800
                                @elseif($movement->movement_type == 'sold') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($movement->movement_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm {{ $movement->quantity_change > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $movement->previous_stock }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $movement->new_stock }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $movement->performedBy->full_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $movement->notes ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            No stock movements recorded yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-800">
            ← Back to Products
        </a>
    </div>
</div>
@endsection