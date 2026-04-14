@extends('layouts.app')

@section('title', 'TATUA Products Management')

@section('content')
@php use App\Helpers\Helpers; @endphp

<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">TATUA Products</h1>
            <p class="text-gray-400 text-sm mt-1">Manage your merchandise inventory</p>
        </div>
        <a href="{{ route('tatua.products.create') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-5 py-2.5 rounded-lg hover:scale-105 transition-transform flex items-center gap-2">
            <i class="fas fa-plus"></i>
            <span>Add Product</span>
        </a>
    </div>

    <!-- Filters -->
    <div class="glass-card p-4 mb-6">
        <form method="GET" action="{{ route('tatua.products.index') }}" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <select name="status" class="px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div>
                <button type="submit" class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('tatua.products.index') }}" class="px-6 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition ml-2">
                    <i class="fas fa-times mr-2"></i>Clear
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Grid with Images -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $product)
        @php
        $stockStatus = $product->stock_status;
        $associatePrice = $product->associate_price;
        $studentPrice = $product->student_price;
        $shortDescription = $product->description ? (strlen($product->description) > 80 ? substr($product->description, 0, 80) . '...' : $product->description) : 'No description';
        @endphp
        <div class="product-card group">
            <!-- Product Image -->
            <div class="relative h-56 overflow-hidden bg-gray-800">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-110">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gray-800">
                    <i class="fas fa-tshirt text-gray-600 text-6xl"></i>
                </div>
                @endif
                <!-- Stock Badge -->
                <div class="absolute top-3 right-3">
                    <span class="stock-badge inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $stockStatus['class'] }} bg-opacity-20">
                        <i class="fas {{ $stockStatus['icon'] }} mr-1"></i>
                        <span>{{ $stockStatus['text'] }}</span>
                    </span>
                </div>
                <!-- Status Badge -->
                <div class="absolute top-3 left-3">
                    @if($product->is_active)
                    <span class="bg-green-500/20 text-green-400 px-2.5 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                        <i class="fas fa-check-circle text-xs"></i>
                        Active
                    </span>
                    @else
                    <span class="bg-red-500/20 text-red-400 px-2.5 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                        <i class="fas fa-ban text-xs"></i>
                        Inactive
                    </span>
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="p-4">
                <h3 class="text-lg font-bold text-white mb-1 truncate">{{ $product->name }}</h3>
                <p class="text-gray-400 text-xs mb-2">SKU: {{ $product->sku }}</p>
                <p class="text-gray-400 text-sm mb-3 line-clamp-2">{{ $shortDescription }}</p>

                <!-- Prices -->
                <div class="mb-3">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-orange-500 font-bold text-lg">{{ Helpers::formatMoney($studentPrice) }}</span>
                            <span class="text-gray-500 text-xs line-through ml-1">{{ Helpers::formatMoney($associatePrice) }}</span>
                        </div>
                        <span class="text-xs text-gray-500">
                            <i class="fas fa-box mr-1"></i>{{ $product->stock_quantity }} left
                        </span>
                    </div>
                    <p class="text-green-500 text-xs mt-1">Student price: 30% off</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <a href="{{ route('tatua.products.edit', $product) }}"
                        class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-lg text-center hover:bg-blue-700 transition text-sm flex items-center justify-center gap-1">
                        <i class="fas fa-edit"></i>
                        <span>Edit</span>
                    </a>
                    <a href="{{ route('tatua.products.stock', $product) }}"
                        class="flex-1 bg-green-600 text-white px-3 py-2 rounded-lg text-center hover:bg-green-700 transition text-sm flex items-center justify-center gap-1">
                        <i class="fas fa-boxes"></i>
                        <span>Stock</span>
                    </a>
                    <button onclick="toggleStatus({{ $product->id }})"
                        class="px-3 py-2 rounded-lg transition text-sm flex items-center justify-center gap-1 {{ $product->is_active ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white">
                        <i class="fas {{ $product->is_active ? 'fa-ban' : 'fa-check-circle' }}"></i>
                    </button>
                    <button onclick="confirmDelete({{ $product->id }}, '{{ addslashes($product->name) }}')"
                        class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 transition text-sm flex items-center justify-center gap-1">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-box-open text-gray-600 text-6xl mb-4"></i>
            <p class="text-gray-400 text-lg">No products found</p>
            <a href="{{ route('tatua.products.create') }}" class="inline-block mt-4 bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                Add Your First Product
            </a>
        </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center">
    <div class="bg-[#0f172a] rounded-2xl p-6 max-w-md w-full mx-4 border border-orange-500/20">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Delete Product</h2>
            <p class="text-gray-400 mb-4" id="deleteMessage">Are you sure you want to delete this product?</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .product-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        border-color: rgba(249, 115, 22, 0.5);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<script>
    let deleteProductId = null;

    function toggleStatus(productId) {
        if (!confirm('Toggle product status?')) return;

        fetch(`/tatua/products/${productId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => showToast('Error toggling status', 'error'));
    }

    function confirmDelete(productId, productName) {
        deleteProductId = productId;
        document.getElementById('deleteMessage').innerHTML = `Are you sure you want to delete <strong class="text-white">${productName}</strong>? This action cannot be undone.`;
        document.getElementById('deleteForm').action = `/tatua/products/${productId}`;
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.getElementById('deleteModal').style.display = 'none';
        deleteProductId = null;
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} animate-slide-up`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && deleteProductId) {
            closeDeleteModal();
        }
    });
</script>
@endsection