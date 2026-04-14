@extends('layouts.app')

@section('title', 'Pending Approvals - CMF')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Pending Approvals</h1>
            <p class="text-gray-400 text-sm">Orders that have reached 50% payment and need your approval</p>
        </div>
        <a href="{{ route('cmf.dashboard') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="glass-card p-6">
        @if($pendingOrders->count() > 0)
        <div class="space-y-3">
            @foreach($pendingOrders as $order)
            <div class="bg-gray-800/50 rounded-lg p-4 border-l-4 border-yellow-500">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <p class="text-white font-semibold text-lg">Order #{{ $order->order_number }}</p>
                            <span class="bg-yellow-500/20 text-yellow-400 px-2 py-0.5 rounded-full text-xs">Pending Approval</span>
                        </div>
                        <p class="text-gray-300"><strong>Student:</strong> {{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                        <p class="text-gray-300"><strong>Phone:</strong> {{ $order->user->phone_number ?? 'N/A' }}</p>
                        <p class="text-gray-300"><strong>Registration:</strong> {{ $order->user->registration_number ?? 'N/A' }}</p>
                        <p class="text-gray-300"><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                        <p class="text-gray-300"><strong>Total Amount:</strong> <span class="text-orange-500 font-bold">KSh {{ number_format($order->total_amount, 2) }}</span></p>
                        <p class="text-gray-300"><strong>Paid Amount:</strong> KSh {{ number_format($order->paid_amount, 2) }} ({{ round(($order->paid_amount / $order->total_amount) * 100) }}%)</p>

                        <!-- Order Items -->
                        <div class="mt-3 pt-3 border-t border-gray-700">
                            <p class="text-gray-400 text-sm mb-2">Items:</p>
                            <div class="space-y-1">
                                @foreach($order->items as $item)
                                <p class="text-gray-400 text-sm">• {{ $item->product->name }} x{{ $item->quantity }} @ KSh {{ number_format($item->price_at_time, 2) }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2 ml-4">
                        <button onclick="approveOrder({{ $order->id }})" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-check mr-1"></i> Approve
                        </button>
                        <button onclick="showRejectModal({{ $order->id }}, '{{ $order->order_number }}')" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-times mr-1"></i> Reject
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $pendingOrders->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-check-circle text-green-500 text-6xl mb-4"></i>
            <p class="text-gray-400 text-lg">No pending approvals at the moment.</p>
            <a href="{{ route('cmf.dashboard') }}" class="inline-block mt-4 bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                Back to Dashboard
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center">
    <div class="bg-[#0f172a] rounded-2xl p-6 max-w-md w-full mx-4 border border-red-500/20">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Reject Order</h2>
            <p class="text-gray-400 mb-4" id="rejectOrderNumber"></p>
            <textarea id="rejectReason" rows="3" class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-red-500 focus:outline-none" placeholder="Reason for rejection..."></textarea>
            <div class="flex gap-3 mt-4">
                <button onclick="closeRejectModal()" class="flex-1 bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button onclick="submitRejection()" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                    Reject Order
                </button>
            </div>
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
    let currentOrderId = null;

    function approveOrder(orderId) {
        if (!confirm('Are you sure you want to approve this order?')) return;

        fetch(`/cmf/approve-order/${orderId}`, {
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
            .catch(error => showToast('Error approving order', 'error'));
    }

    function showRejectModal(orderId, orderNumber) {
        currentOrderId = orderId;
        document.getElementById('rejectOrderNumber').innerHTML = `Order #${orderNumber}`;
        document.getElementById('rejectModal').classList.remove('hidden');
        document.getElementById('rejectModal').style.display = 'flex';
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        document.getElementById('rejectModal').style.display = 'none';
        document.getElementById('rejectReason').value = '';
        currentOrderId = null;
    }

    function submitRejection() {
        const reason = document.getElementById('rejectReason').value;
        if (!reason.trim()) {
            showToast('Please provide a reason for rejection', 'error');
            return;
        }

        fetch(`/cmf/reject-order/${currentOrderId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    reason: reason
                })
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
            .catch(error => showToast('Error rejecting order', 'error'));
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