@extends('layouts.admin')

@section('title', 'Manage Products')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Products</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add New Product
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('error') }}
                    </div>
                    @endif

                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select id="source-filter" class="form-control">
                                <option value="">All Sources</option>
                                <option value="tatua" {{ request('source') == 'tatua' ? 'selected' : '' }}>TATUA</option>
                                <option value="bookstalls" {{ request('source') == 'bookstalls' ? 'selected' : '' }}>Bookstalls</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="status-filter" class="form-control">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="sort-filter" class="form-control">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest First</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name A-Z</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name Z-A</option>
                                <option value="stock_low" {{ request('sort') == 'stock_low' ? 'selected' : '' }}>Stock: Low to High</option>
                                <option value="stock_high" {{ request('sort') == 'stock_high' ? 'selected' : '' }}>Stock: High to Low</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" id="search-input" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="50"><input type="checkbox" id="select-all"></th>
                                    <th width="80">Image</th>
                                    <th>SKU</th>
                                    <th>Name</th>
                                    <th>Source</th>
                                    <th>Student Price</th>
                                    <th>Associate Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" class="product-checkbox" value="{{ $product->id }}">
                                    </td>
                                    <td class="text-center">
                                        @if($product->image)
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                            style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                        @else
                                        <div class="bg-secondary text-white text-center" style="width: 50px; height: 50px; line-height: 50px; border-radius: 5px;">
                                            No img
                                        </div>
                                        @endif
                                    </td>
                                    <td><code>{{ $product->sku }}</code></td>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                        @if($product->description)
                                        <br><small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $product->source === 'tatua' ? 'badge-primary' : 'badge-success' }}">
                                            {{ ucfirst($product->source) }}
                                        </span>
                                    </td>
                                    <td>KSh {{ number_format($product->getPrice('student'), 2) }}</td>
                                    <td>KSh {{ number_format($product->getPrice('associate'), 2) }}</td>
                                    <td>
                                        @php $stock = $product->stock ? $product->stock->quantity : 0; @endphp
                                        <span class="badge {{ $stock <= $product->low_stock_threshold ? 'badge-warning' : 'badge-info' }}">
                                            {{ $stock }}
                                        </span>
                                        @if($stock <= $product->low_stock_threshold)
                                            <i class="fas fa-exclamation-triangle text-warning" title="Low Stock"></i>
                                            @endif
                                            <br>
                                            <small class="text-muted">Threshold: {{ $product->low_stock_threshold }}</small>
                                    </td>
                                    <td>
                                        @if($product->is_active)
                                        <span class="badge badge-success">Active</span>
                                        @else
                                        <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-info" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('admin.products.stock', $product) }}" class="btn btn-warning" title="Manage Stock">
                                                <i class="fas fa-boxes"></i>
                                            </a>
                                            <button type="button" class="btn btn-secondary" onclick="toggleStatus('{{ $product->id }}')" title="{{ $product->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i class="fas {{ $product->is_active ? 'fa-ban' : 'fa-check-circle' }}"></i>
                                            </button>
                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                        <p class="mb-0">No products found.</p>
                                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus"></i> Add Your First Product
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <button id="bulk-delete" class="btn btn-danger btn-sm" disabled>
                                <i class="fas fa-trash"></i> Delete Selected
                            </button>
                        </div>
                        <div class="col-md-6 text-right">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Filter functionality
    document.getElementById('source-filter').addEventListener('change', function() {
        updateUrl();
    });

    document.getElementById('status-filter').addEventListener('change', function() {
        updateUrl();
    });

    document.getElementById('sort-filter').addEventListener('change', function() {
        updateUrl();
    });

    let searchTimeout;
    document.getElementById('search-input').addEventListener('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            updateUrl();
        }, 500);
    });

    function updateUrl() {
        const params = new URLSearchParams();

        const source = document.getElementById('source-filter').value;
        if (source) params.set('source', source);

        const status = document.getElementById('status-filter').value;
        if (status) params.set('status', status);

        const sort = document.getElementById('sort-filter').value;
        if (sort) params.set('sort', sort);

        const search = document.getElementById('search-input').value;
        if (search) params.set('search', search);

        window.location.href = window.location.pathname + '?' + params.toString();
    }

    // Bulk delete functionality
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const bulkDeleteBtn = document.getElementById('bulk-delete');

    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });
        updateBulkDeleteButton();
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkDeleteButton);
    });

    function updateBulkDeleteButton() {
        const checkedCount = document.querySelectorAll('.product-checkbox:checked').length;
        bulkDeleteBtn.disabled = checkedCount === 0;
        bulkDeleteBtn.textContent = `Delete Selected (${checkedCount})`;
    }

    bulkDeleteBtn.addEventListener('click', function() {
        const selected = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(cb => cb.value);

        if (selected.length === 0) return;

        if (confirm(`Are you sure you want to delete ${selected.length} product(s)? This action cannot be undone.`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.products.bulk-delete") }}';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            const products = document.createElement('input');
            products.type = 'hidden';
            products.name = 'products';
            products.value = JSON.stringify(selected);
            form.appendChild(products);

            document.body.appendChild(form);
            form.submit();
        }
    });

    function toggleStatus(productId) {
        fetch(`/admin/products/${productId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            }).then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
    }
</script>
@endpush
@endsection