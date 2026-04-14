@extends('layouts.app')

@section('title', 'Manage Products - Admin Panel')

@section('content')
<div class="fade-in">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">Manage Products</h1>
            <p class="text-gray-400">Add, edit, and manage your product inventory</p>
        </div>
        <a href="{{ route('admin.products.create') }}"
            class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-6 py-3 rounded-lg hover:scale-105 transition-transform">
            <i class="fas fa-plus mr-2"></i> Add New Product
        </a>
    </div>

    <!-- Filters -->
    <div class="glass-card p-4 mb-8">
        <div class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" id="searchInput" placeholder="Search products..."
                    class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <select id="sourceFilter" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                    <option value="">All Sources</option>
                    <option value="tatua">TATUA</option>
                    <option value="bookstalls">Bookstalls</option>
                </select>
            </div>
            <div>
                <select id="stockFilter" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                    <option value="">All Stock</option>
                    <option value="low">Low Stock (≤5)</option>
                    <option value="out">Out of Stock</option>
                    <option value="in">In Stock</option>
                </select>
            </div>
            <div>
                <select id="statusFilter" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button onclick="resetFilters()" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-undo-alt mr-2"></i> Reset
            </button>
        </div>
    </div>

    <!-- Products Table -->
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-800/50 border-b border-orange-500/20">
                    <tr>
                        <th class="text-left py-4 px-6 text-white font-semibold">Product</th>
                        <th class="text-left py-4 px-6 text-white font-semibold">SKU</th>
                        <th class="text-left py-4 px-6 text-white font-semibold">Source</th>
                        <th class="text-right py-4 px-6 text-white font-semibold">Student Price</th>
                        <th class="text-right py-4 px-6 text-white font-semibold">Associate Price</th>
                        <th class="text-center py-4 px-6 text-white font-semibold">Stock</th>
                        <th class="text-center py-4 px-6 text-white font-semibold">Status</th>
                        <th class="text-center py-4 px-6 text-white font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="productsTableBody">
                    @foreach($products as $product)
                    @php
                    $studentPrice = $product->prices->where('user_type', 'student')->where('is_current', true)->first();
                    $associatePrice = $product->prices->where('user_type', 'associate')->where('is_current', true)->first();
                    $stockQty = $product->stock->quantity ?? 0;

                    if ($stockQty <= 0) {
                        $stockClass='text-red-500' ;
                        $stockBadge='bg-red-500/20 text-red-500' ;
                        } elseif ($stockQty <=5) {
                        $stockClass='text-yellow-500' ;
                        $stockBadge='bg-yellow-500/20 text-yellow-500' ;
                        } else {
                        $stockClass='text-green-500' ;
                        $stockBadge='bg-green-500/20 text-green-500' ;
                        }
                        @endphp
                        <tr class="product-row border-b border-gray-800 hover:bg-gray-800/30 transition"
                        data-name="{{ strtolower($product->name) }}"
                        data-sku="{{ strtolower($product->sku) }}"
                        data-source="{{ $product->source }}"
                        data-stock="{{ $stockQty }}"
                        data-status="{{ $product->is_active ? 'active' : 'inactive' }}">

                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gray-800 rounded-lg overflow-hidden">
                                    @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-image text-gray-600 text-sm"></i>
                                    </div>
                                    @endif
                                </div>
                                <span class="text-white font-medium">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-gray-400 text-sm">{{ $product->sku }}</td>
                        <td class="py-4 px-6">
                            @if($product->source === 'tatua')
                            <span class="inline-flex px-2 py-1 rounded text-xs font-medium bg-orange-500/20 text-orange-500">
                                <i class="fas fa-tshirt mr-1"></i> TATUA
                            </span>
                            @else
                            <span class="inline-flex px-2 py-1 rounded text-xs font-medium bg-blue-500/20 text-blue-500">
                                <i class="fas fa-book mr-1"></i> Bookstalls
                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right text-white font-semibold">
                            KSh {{ number_format($studentPrice->price ?? 0, 2) }}
                        </td>
                        <td class="py-4 px-6 text-right text-white font-semibold">
                            KSh {{ number_format($associatePrice->price ?? 0, 2) }}
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex px-2 py-1 rounded text-xs font-medium {{ $stockBadge }}">
                                <i class="fas fa-box mr-1"></i> {{ $stockQty }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($product->is_active)
                            <span class="inline-flex px-2 py-1 rounded text-xs font-medium bg-green-500/20 text-green-500">
                                <i class="fas fa-check-circle mr-1"></i> Active
                            </span>
                            @else
                            <span class="inline-flex px-2 py-1 rounded text-xs font-medium bg-red-500/20 text-red-500">
                                <i class="fas fa-times-circle mr-1"></i> Inactive
                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                    class="text-blue-500 hover:text-blue-400 transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.products.stock', $product) }}"
                                    class="text-green-500 hover:text-green-400 transition" title="Manage Stock">
                                    <i class="fas fa-boxes"></i>
                                </a>
                                <button onclick="toggleProductStatus({{ $product->id }}, {{ $product->is_active ? 'false' : 'true' }})"
                                    class="text-yellow-500 hover:text-yellow-400 transition" title="{{ $product->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas {{ $product->is_active ? 'fa-ban' : 'fa-check-circle' }}"></i>
                                </button>
                                <button onclick="deleteProduct({{ $product->id }})"
                                    class="text-red-500 hover:text-red-400 transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                        </tr>
                        @endforeach
                </tbody>
            </table>
        </div>

        @if($products->isEmpty())
        <div class="text-center py-12">
            <i class="fas fa-box-open text-gray-500 text-5xl mb-4"></i>
            <p class="text-gray-400">No products found. Click "Add New Product" to get started.</p>
        </div>
        @endif
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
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

<script>
    // Search and filter functionality
    const searchInput = document.getElementById('searchInput');
    const sourceFilter = document.getElementById('sourceFilter');
    const stockFilter = document.getElementById('stockFilter');
    const statusFilter = document.getElementById('statusFilter');
    const rows = document.querySelectorAll('.product-row');

    function filterProducts() {
        const searchTerm = searchInput.value.toLowerCase();
        const sourceValue = sourceFilter.value;
        const stockValue = stockFilter.value;
        const statusValue = statusFilter.value;

        rows.forEach(row => {
            const name = row.dataset.name;
            const sku = row.dataset.sku;
            const source = row.dataset.source;
            const stock = parseInt(row.dataset.stock);
            const status = row.dataset.status;

            let show = true;

            // Search filter
            if (searchTerm && !name.includes(searchTerm) && !sku.includes(searchTerm)) {
                show = false;
            }

            // Source filter
            if (sourceValue && source !== sourceValue) {
                show = false;
            }

            // Stock filter
            if (stockValue === 'low' && stock > 5) show = false;
            if (stockValue === 'out' && stock > 0) show = false;
            if (stockValue === 'in' && stock <= 0) show = false;

            // Status filter
            if (statusValue && status !== statusValue) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    searchInput.addEventListener('keyup', filterProducts);
    sourceFilter.addEventListener('change', filterProducts);
    stockFilter.addEventListener('change', filterProducts);
    statusFilter.addEventListener('change', filterProducts);

    function resetFilters() {
        searchInput.value = '';
        sourceFilter.value = '';
        stockFilter.value = '';
        statusFilter.value = '';
        filterProducts();
    }

    function toggleProductStatus(productId, activate) {
        if (confirm(activate ? 'Activate this product?' : 'Deactivate this product?')) {
            fetch(`/admin/products/${productId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        showToast('Failed to update status', 'error');
                    }
                });
        }
    }

    function deleteProduct(productId) {
        if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
            fetch(`/admin/products/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Product deleted successfully', 'success');
                        location.reload();
                    } else {
                        showToast('Failed to delete product', 'error');
                    }
                });
        }
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
</script>
@endsection