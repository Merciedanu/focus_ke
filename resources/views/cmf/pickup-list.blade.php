@extends('layouts.app')

@section('title', 'Ready for Pickup - CMF')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Ready for Pickup</h1>
            <p class="text-gray-400 text-sm">Orders approved and ready for student pickup</p>
        </div>
        <a href="{{ route('cmf.dashboard') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="glass-card p-6">
        @if($pickupOrders->count() > 0)
        <div class="space-y-3">
            @foreach($pickupOrders as $order)
            <div class="bg-gray-800/50 rounded-lg p-4 border-l-4 border-green-500">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <p class="text-white font-semibold text-lg">Order #{{ $order->order_number }}</p>
                            <span class="bg-green-500/20 text-green-400 px-2 py-0.5 rounded-full text-xs">Ready for Pickup</span>
                        </div>
                        <p class="text-gray-300"><strong>Student:</strong> {{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                        <p class="text-gray-300"><strong>Phone:</strong> {{ $order->user->phone_number ?? 'N/A' }}</p>
                        <p class="text-gray-300"><strong>Registration:</strong> {{ $order->user->registration_number ?? 'N/A' }}</p>

                        <!-- Order Items -->
                        <div class="mt-3 pt-3 border-t border-gray-700">
                            <p class="text-gray-400 text-sm mb-2">Items to Pickup:</p>
                            <div class="space-y-1">
                                @foreach($order->items as $item)
                                <p class="text-gray-400 text-sm">• {{ $item->product->name }} x{{ $item->quantity }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="ml-4">
                        <button onclick="confirmPickup({{ $order->id }})" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-check-double mr-1"></i> Confirm Pickup
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $pickupOrders->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-box-open text-gray-600 text-6xl mb-4"></i>
            <p class="text-gray-400 text-lg">No orders ready for pickup.</p>
            <a href="{{ route('cmf.dashboard') }}" class="inline-block mt-4 bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                Back to Dashboard
            </a>
        </div>
        @endif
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
    function confirmPickup(orderId) {
        if (!confirm('Confirm that the student has picked up their items?')) return;

        fetch(`/cmf/confirm-pickup/${orderId}`, {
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
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => showToast('Error confirming pickup', 'error'));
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