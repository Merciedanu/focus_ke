@extends('layouts.app')

@section('title', 'Pickups - TATUA Staff')

@section('content')
<div class="fade-in">
    <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Pending Pickups</h1>
        <p class="text-orange-100">Confirm student pickups for TATUA merchandise</p>
    </div>

    <div class="glass-card p-6">
        @if($pendingPickups->count() > 0)
        <div class="space-y-4">
            @foreach($pendingPickups as $item)
            <div class="bg-gray-800/50 rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-white font-semibold text-lg">{{ $item->product->name }}</p>
                        <p class="text-gray-400 text-sm">Order #{{ $item->order->order_number }}</p>
                        <p class="text-gray-400 text-sm">Quantity: {{ $item->quantity }}</p>
                        <p class="text-gray-400 text-sm">Student: {{ $item->order->user->first_name }} {{ $item->order->user->last_name }}</p>
                    </div>
                    <button onclick="confirmPickup({{ $item->id }})" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                        <i class="fas fa-check-circle mr-2"></i> Confirm Pickup
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-truck text-gray-500 text-6xl mb-4"></i>
            <p class="text-gray-400">No pending pickups at this time</p>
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
    function confirmPickup(orderItemId) {
        if (confirm('Confirm this pickup?')) {
            fetch(`/tatua/confirm-pickup/${orderItemId}`, {
                    method: 'POST',
                    headers: {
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
                });
        }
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