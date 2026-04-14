@extends('layouts.app')

@section('title', 'TATUA Staff Dashboard - FOCUS Kenya')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">TATUA Stock Management</h1>
        <p class="text-orange-100">Manage merchandise inventory in real-time</p>
    </div>

    <!-- Dynamic Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
        <div class="stat-card" id="statTotalProducts">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-tshirt text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $totalProducts }}</h3>
                <p class="text-gray-400 text-sm">Total Products</p>
            </div>
        </div>

        <div class="stat-card" id="statTotalStock">
            <div class="stat-icon bg-blue-500/20">
                <i class="fas fa-boxes text-blue-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">{{ $totalStock }}</h3>
                <p class="text-gray-400 text-sm">Total Stock</p>
            </div>
        </div>

        <div class="stat-card relative cursor-pointer" id="statLowStock" onclick="document.getElementById('lowStockModal').classList.remove('hidden')">
            <div class="stat-icon bg-yellow-500/20">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-yellow-500" id="lowStockCount">{{ $lowStockCount }}</h3>
                <p class="text-gray-400 text-sm">Low Stock (<5)< /p>
            </div>
            @if($lowStockCount > 0)
            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse" id="lowStockBadge">
                {{ $lowStockCount }}
            </span>
            @endif
        </div>

        <div class="stat-card relative cursor-pointer" id="statOutStock" onclick="document.getElementById('outOfStockModal').classList.remove('hidden')">
            <div class="stat-icon bg-red-500/20">
                <i class="fas fa-times-circle text-red-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-red-500" id="outOfStockCount">{{ $outOfStockCount }}</h3>
                <p class="text-gray-400 text-sm">Out of Stock</p>
            </div>
            @if($outOfStockCount > 0)
            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-bounce" id="outStockBadge">
                {{ $outOfStockCount }}
            </span>
            @endif
        </div>

        <div class="stat-card" id="statInStock">
            <div class="stat-icon bg-green-500/20">
                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-green-500" id="inStockCount">{{ $inStockCount }}</h3>
                <p class="text-gray-400 text-sm">In Stock</p>
            </div>
        </div>
    </div>

    <!-- Alert Banners -->
    @if($lowStockCount > 0)
    <div class="bg-yellow-500/20 border border-yellow-500/50 rounded-lg p-4 mb-6" id="lowStockAlert">
        <div class="flex items-center justify-between">
            <div>
                <i class="fas fa-exclamation-triangle text-yellow-500 mr-3 text-xl"></i>
                <span class="text-yellow-400 font-semibold">Low Stock Alert!</span>
                <span class="text-yellow-300 text-sm ml-2" id="lowStockAlertMessage">{{ $lowStockCount }} product(s) are running low (less than 5 items left)</span>
            </div>
            <button onclick="playAlertSound()" class="text-yellow-400 hover:text-yellow-300">
                <i class="fas fa-volume-up"></i>
            </button>
        </div>
    </div>
    @endif

    @if($outOfStockCount > 0)
    <div class="bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6" id="outStockAlert">
        <div class="flex items-center justify-between">
            <div>
                <i class="fas fa-times-circle text-red-500 mr-3 text-xl"></i>
                <span class="text-red-400 font-semibold">Critical Alert!</span>
                <span class="text-red-300 text-sm ml-2" id="outStockAlertMessage">{{ $outOfStockCount }} product(s) are completely out of stock!</span>
            </div>
            <button onclick="playAlertSound()" class="text-red-400 hover:text-red-300">
                <i class="fas fa-volume-up"></i>
            </button>
        </div>
    </div>
    @endif

    <!-- Recent Stock Movements -->
    <div class="glass-card p-6 mb-8">
        <h2 class="text-2xl font-bold text-white mb-4">Recent Stock Movements</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">Product</th>
                        <th class="text-center py-3">Change</th>
                        <th class="text-center py-3">Previous</th>
                        <th class="text-center py-3">New</th>
                        <th class="text-left py-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMovements as $movement)
                    <tr class="border-b border-gray-800">
                        <td class="py-3 text-white">{{ $movement->product->name }}</td>
                        <td class="py-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $movement->quantity_change > 0 ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                                <i class="fas {{ $movement->quantity_change > 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                                {{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}
                            </span>
                        </td>
                        <td class="py-3 text-center text-gray-400">{{ $movement->previous_stock }}</td>
                        <td class="py-3 text-center text-white font-bold">{{ $movement->new_stock }}</td>
                        <td class="py-3 text-gray-400">{{ $movement->performed_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Low Stock Modal -->
    <div id="lowStockModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
        <div class="bg-[#0f172a] rounded-2xl p-6 max-w-md w-full mx-4 border border-orange-500/20">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-white">Low Stock Products</h2>
                <button onclick="document.getElementById('lowStockModal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($lowStockProducts as $product)
                <div class="bg-yellow-500/10 rounded-lg p-3 border border-yellow-500/20">
                    <div class="flex justify-between">
                        <span class="text-white font-semibold">{{ $product->name }}</span>
                        <span class="text-yellow-500 font-bold">{{ $product->stock->quantity }} left</span>
                    </div>
                    <p class="text-gray-400 text-sm">SKU: {{ $product->sku }}</p>
                </div>
                @empty
                <p class="text-gray-400 text-center py-4">No low stock products</p>
                @endforelse
            </div>
            <button onclick="document.getElementById('lowStockModal').classList.add('hidden')" class="w-full mt-4 bg-orange-600 text-white py-2 rounded-lg">Close</button>
        </div>
    </div>

    <!-- Out of Stock Modal -->
    <div id="outOfStockModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
        <div class="bg-[#0f172a] rounded-2xl p-6 max-w-md w-full mx-4 border border-orange-500/20">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-white">Out of Stock Products</h2>
                <button onclick="document.getElementById('outOfStockModal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($outOfStockProducts as $product)
                <div class="bg-red-500/10 rounded-lg p-3 border border-red-500/20">
                    <div class="flex justify-between">
                        <span class="text-white font-semibold">{{ $product->name }}</span>
                        <span class="text-red-500 font-bold">Out of Stock</span>
                    </div>
                    <p class="text-gray-400 text-sm">SKU: {{ $product->sku }}</p>
                </div>
                @empty
                <p class="text-gray-400 text-center py-4">No out of stock products</p>
                @endforelse
            </div>
            <button onclick="document.getElementById('outOfStockModal').classList.add('hidden')" class="w-full mt-4 bg-orange-600 text-white py-2 rounded-lg">Close</button>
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
        position: relative;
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
        padding: 1.5rem;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }
    }

    .animate-pulse {
        animation: pulse 1s ease-in-out infinite;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-3px);
        }
    }

    .animate-bounce {
        animation: bounce 0.5s ease-in-out infinite;
    }
</style>

<script>
    let audio = new Audio();

    function playAlertSound() {
        // Create a simple beep sound
        audio = new Audio('data:audio/wav;base64,U3RlYWx0aCBzb3VuZA==');
        audio.play().catch(e => console.log('Audio play failed'));
    }

    function updateStatistics(stats) {
        // Update all stat cards
        document.getElementById('statTotalProducts').querySelector('.text-2xl').textContent = stats.total_products;
        document.getElementById('statTotalStock').querySelector('.text-2xl').textContent = stats.total_stock;
        document.getElementById('lowStockCount').textContent = stats.low_stock_count;
        document.getElementById('outOfStockCount').textContent = stats.out_of_stock_count;
        document.getElementById('inStockCount').textContent = stats.in_stock_count;

        // Update badges
        const lowStockBadge = document.getElementById('lowStockBadge');
        const outStockBadge = document.getElementById('outStockBadge');

        if (stats.low_stock_count > 0) {
            if (lowStockBadge) lowStockBadge.textContent = stats.low_stock_count;
            document.getElementById('lowStockAlertMessage').textContent = stats.low_stock_count + ' product(s) are running low (less than 5 items left)';
        } else if (lowStockBadge) {
            lowStockBadge.style.display = 'none';
            document.getElementById('lowStockAlert').style.display = 'none';
        }

        if (stats.out_of_stock_count > 0) {
            if (outStockBadge) outStockBadge.textContent = stats.out_of_stock_count;
            document.getElementById('outStockAlertMessage').textContent = stats.out_of_stock_count + ' product(s) are completely out of stock!';
        } else if (outStockBadge) {
            outStockBadge.style.display = 'none';
            document.getElementById('outStockAlert').style.display = 'none';
        }
    }

    function updateStock(productId, type) {
        const quantity = document.getElementById(`quantity_${productId}`).value;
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

                    // Update the stock display in the table
                    const stockSpan = document.getElementById(`stock_${productId}`);
                    if (stockSpan) {
                        stockSpan.textContent = data.new_stock;
                        stockSpan.className = `stock-value font-bold ${data.new_stock <= 0 ? 'text-red-500' : (data.new_stock <= 5 ? 'text-yellow-500' : 'text-green-500')}`;
                    }

                    // Update statistics if provided
                    if (data.stats) {
                        updateStatistics(data.stats);
                    }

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

    // Close modals when clicking outside
    document.getElementById('lowStockModal')?.addEventListener('click', function(e) {
        if (e.target === this) this.classList.add('hidden');
    });
    document.getElementById('outOfStockModal')?.addEventListener('click', function(e) {
        if (e.target === this) this.classList.add('hidden');
    });
</script>
@endsection