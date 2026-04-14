@extends('layouts.app')

@section('title', 'Stock Management - TATUA Staff')

@section('content')
<div class="fade-in">
    <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Stock Management</h1>
        <p class="text-orange-100">Monitor and update your merchandise inventory levels</p>
    </div>

    <div class="glass-card p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3"><i class="fas fa-tshirt mr-2"></i> Product</th>
                        <th class="text-left py-3"><i class="fas fa-barcode mr-2"></i> SKU</th>
                        <th class="text-center py-3"><i class="fas fa-boxes mr-2"></i> Current Stock</th>
                        <th class="text-center py-3"><i class="fas fa-chart-line mr-2"></i> Status</th>
                        <th class="text-center py-3"><i class="fas fa-edit mr-2"></i> Update Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    @php
                    $stockQty = $product->stock->quantity ?? 0;
                    @endphp
                    <tr class="border-b border-gray-800">
                        <td class="py-3 text-white">{{ $product->name }}</td>
                        <td class="py-3 text-gray-400">{{ $product->sku }}</td>
                        <td class="py-3 text-center">
                            <span class="stock-value font-bold {{ $stockQty <= 0 ? 'text-red-500' : ($stockQty <= 5 ? 'text-yellow-500' : 'text-green-500') }}">
                                {{ $stockQty }}
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium 
                                {{ $stockQty <= 0 ? 'bg-red-500/20 text-red-500' : ($stockQty <= 5 ? 'bg-yellow-500/20 text-yellow-500' : 'bg-green-500/20 text-green-500') }}">
                                {{ $stockQty <= 0 ? 'Out of Stock' : ($stockQty <= 5 ? 'Low Stock' : 'In Stock') }}
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <input type="number" id="qty_{{ $product->id }}" value="1" min="1" class="w-20 px-2 py-1 bg-gray-700 rounded text-white">
                                <button onclick="updateStock({{ $product->id }}, 'add')" class="bg-green-600 px-3 py-1 rounded hover:bg-green-700 text-white text-sm">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                                <button onclick="updateStock({{ $product->id }}, 'reduce')" class="bg-red-600 px-3 py-1 rounded hover:bg-red-700 text-white text-sm">
                                    <i class="fas fa-minus"></i> Reduce
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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

<script>
    function updateStock(productId, type) {
        const quantity = document.getElementById(`qty_${productId}`).value;
        if (!quantity || quantity < 1) {
            showToast('Please enter a valid quantity', 'error');
            return;
        }

        fetch(`/tatua/update-stock/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    quantity: parseInt(quantity),
                    type: type
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(data.message, 'error');
                }
            });
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
</script>
@endsection