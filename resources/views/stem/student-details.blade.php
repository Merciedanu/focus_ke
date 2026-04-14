@extends('layouts.app')

@section('title', 'Student Details - STEM')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">
                <i class="fas fa-user-graduate text-blue-500 mr-2"></i>
                Student Details
            </h1>
            <p class="text-gray-400 text-sm mt-1">View complete student information and order history</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('stem.students') }}" class="text-gray-400 hover:text-white">
                <i class="fas fa-arrow-left mr-2"></i>Back to Students
            </a>
            <button onclick="deleteStudent({{ $student->id }}, '{{ addslashes($student->first_name . ' ' . $student->last_name) }}')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-trash mr-2"></i>Delete Student
            </button>
        </div>
    </div>

    <!-- Student Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card">
            <div class="stat-icon bg-blue-500/20">
                <i class="fas fa-user text-blue-500 text-2xl"></i>
            </div>
            <div class="mt-2">
                <h3 class="text-white font-semibold">{{ $student->first_name }} {{ $student->last_name }}</h3>
                <p class="text-gray-400 text-sm">Student Name</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-green-500/20">
                <i class="fas fa-id-card text-green-500 text-2xl"></i>
            </div>
            <div class="mt-2">
                <h3 class="text-white font-semibold">{{ $student->registration_number ?? 'N/A' }}</h3>
                <p class="text-gray-400 text-sm">Registration Number</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-phone text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-2">
                <h3 class="text-white font-semibold">{{ $student->phone_number ?? 'N/A' }}</h3>
                <p class="text-gray-400 text-sm">Phone Number</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-purple-500/20">
                <i class="fas fa-envelope text-purple-500 text-2xl"></i>
            </div>
            <div class="mt-2">
                <h3 class="text-white font-semibold text-sm truncate">{{ $student->email }}</h3>
                <p class="text-gray-400 text-sm">Email Address</p>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="glass-card p-4 text-center">
            <i class="fas fa-shopping-bag text-blue-500 text-2xl mb-2"></i>
            <h3 class="text-2xl font-bold text-white">{{ $totalOrders }}</h3>
            <p class="text-gray-400 text-sm">Total Orders</p>
        </div>
        <div class="glass-card p-4 text-center">
            <i class="fas fa-coins text-orange-500 text-2xl mb-2"></i>
            <h3 class="text-2xl font-bold text-white">KSh {{ number_format($totalSpent, 2) }}</h3>
            <p class="text-gray-400 text-sm">Total Spent</p>
        </div>
        <div class="glass-card p-4 text-center">
            <i class="fas fa-clock text-yellow-500 text-2xl mb-2"></i>
            <h3 class="text-2xl font-bold text-white">{{ $pendingOrders }}</h3>
            <p class="text-gray-400 text-sm">Pending Orders</p>
        </div>
        <div class="glass-card p-4 text-center">
            <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
            <h3 class="text-2xl font-bold text-white">{{ $completedOrders }}</h3>
            <p class="text-gray-400 text-sm">Completed Orders</p>
        </div>
    </div>

    <!-- Order History -->
    <div class="glass-card p-6">
        <h2 class="text-xl font-bold text-white mb-4">Order History</h2>
        @if($student->orders->count() > 0)
        <div class="space-y-3">
            @foreach($student->orders as $order)
            <div class="bg-gray-800/50 rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-white font-semibold">Order #{{ $order->order_number }}</p>
                        <p class="text-gray-400 text-sm">{{ $order->created_at->format('M d, Y H:i') }}</p>
                        <p class="text-orange-500 font-bold">KSh {{ number_format($order->total_amount, 2) }}</p>
                        <p class="text-gray-400 text-sm">Paid: KSh {{ number_format($order->paid_amount, 2) }} ({{ $order->paid_amount > 0 ? round(($order->paid_amount / $order->total_amount) * 100) : 0 }}%)</p>
                    </div>
                    <div class="text-right">
                        @php
                        $statusColors = [
                        'pending' => 'bg-yellow-500',
                        'approved' => 'bg-blue-500',
                        'processing' => 'bg-purple-500',
                        'ready_for_pickup' => 'bg-green-500',
                        'delivered' => 'bg-gray-500',
                        'cancelled' => 'bg-red-500'
                        ];
                        $statusColor = $statusColors[$order->order_status] ?? 'bg-gray-500';
                        @endphp
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }} bg-opacity-20">
                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                        @if($order->approval_status == 'pending' && $order->fifty_percent_reached)
                        <div class="mt-2">
                            <span class="text-yellow-500 text-xs">Awaiting Approval</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Order Items -->
                @if($order->items->count() > 0)
                <div class="mt-3 pt-3 border-t border-gray-700">
                    <p class="text-gray-400 text-sm mb-2">Items:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($order->items as $item)
                        <span class="bg-gray-700 px-2 py-1 rounded text-xs text-gray-300">
                            {{ $item->product->name }} x{{ $item->quantity }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-shopping-bag text-gray-600 text-5xl mb-3"></i>
            <p class="text-gray-400">No orders found for this student.</p>
        </div>
        @endif
    </div>
</div>

<!-- Delete Student Modal -->
<div id="deleteStudentModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center">
    <div class="bg-[#0f172a] rounded-2xl p-6 max-w-md w-full mx-4 border border-red-500/20">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Delete Student Account</h2>
            <p class="text-gray-400 mb-4" id="deleteStudentName"></p>
            <p class="text-red-400 text-sm mb-4">⚠️ This action cannot be undone. All student data including orders will be permanently deleted.</p>
            <div class="flex gap-3">
                <button onclick="closeDeleteStudentModal()" class="flex-1 bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button onclick="confirmDeleteStudent()" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                    Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        padding: 1rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(249, 115, 22, 0.5);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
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
</style>

<script>
    let studentToDelete = null;

    function deleteStudent(studentId, studentName) {
        studentToDelete = studentId;
        document.getElementById('deleteStudentName').innerHTML = `Are you sure you want to delete <strong class="text-white">${studentName}</strong>'s account?`;
        document.getElementById('deleteStudentModal').classList.remove('hidden');
        document.getElementById('deleteStudentModal').style.display = 'flex';
    }

    function closeDeleteStudentModal() {
        document.getElementById('deleteStudentModal').classList.add('hidden');
        document.getElementById('deleteStudentModal').style.display = 'none';
        studentToDelete = null;
    }

    function confirmDeleteStudent() {
        if (!studentToDelete) return;

        fetch(`/stem/students/${studentToDelete}/delete`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => window.location.href = '{{ route("stem.students") }}', 1500);
                } else {
                    showToast(data.message, 'error');
                    closeDeleteStudentModal();
                }
            })
            .catch(error => {
                showToast('Error deleting student', 'error');
                closeDeleteStudentModal();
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