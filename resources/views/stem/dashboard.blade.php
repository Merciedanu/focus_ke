@extends('layouts.app')

@section('title', 'STEM Dashboard - FOCUS Kenya')

@section('content')
<div class="fade-in">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-700 to-blue-800 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Welcome, {{ auth()->user()->first_name }}! 👋</h1>
        <p class="text-blue-200">STEM Representative Dashboard - Manage Student Orders</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Students Under Your Care Card -->
        <div class="stat-card cursor-pointer group" onclick="window.location='{{ route('stem.students') }}'">
            <div class="stat-icon bg-blue-500/20 group-hover:bg-blue-500/30 transition">
                <i class="fas fa-users text-blue-500 text-3xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-bold text-white">{{ $stats['total_students'] ?? 0 }}</h3>
                <p class="text-gray-400 text-sm flex items-center justify-center gap-1">
                    <i class="fas fa-user-graduate text-xs"></i>
                    Students Under Your Care
                </p>
            </div>
            <div class="mt-2 opacity-0 group-hover:opacity-100 transition">
                <span class="text-blue-400 text-xs">Click to view <i class="fas fa-arrow-right ml-1"></i></span>
            </div>
        </div>

        <!-- Pending Approvals Card -->
        <div class="stat-card cursor-pointer group" onclick="window.location='{{ route('stem.pending-approvals') }}'">
            <div class="stat-icon bg-orange-500/20 group-hover:bg-orange-500/30 transition">
                <i class="fas fa-clock text-orange-500 text-3xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-bold text-orange-500">{{ $stats['pending_approvals'] ?? 0 }}</h3>
                <p class="text-gray-400 text-sm flex items-center justify-center gap-1">
                    <i class="fas fa-hourglass-half text-xs"></i>
                    Pending Approvals
                </p>
            </div>
            <div class="mt-2 opacity-0 group-hover:opacity-100 transition">
                <span class="text-orange-400 text-xs">Click to view <i class="fas fa-arrow-right ml-1"></i></span>
            </div>
        </div>

        <!-- Ready for Pickup Card -->
        <div class="stat-card cursor-pointer group" onclick="window.location='{{ route('stem.pickup-list') }}'">
            <div class="stat-icon bg-green-500/20 group-hover:bg-green-500/30 transition">
                <i class="fas fa-box-open text-green-500 text-3xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-bold text-green-500">{{ $stats['ready_for_pickup'] ?? 0 }}</h3>
                <p class="text-gray-400 text-sm flex items-center justify-center gap-1">
                    <i class="fas fa-truck text-xs"></i>
                    Ready for Pickup
                </p>
            </div>
            <div class="mt-2 opacity-0 group-hover:opacity-100 transition">
                <span class="text-green-400 text-xs">Click to view <i class="fas fa-arrow-right ml-1"></i></span>
            </div>
        </div>

        <!-- Total Approved Card -->
        <div class="stat-card">
            <div class="stat-icon bg-purple-500/20">
                <i class="fas fa-check-circle text-purple-500 text-3xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-3xl font-bold text-white">{{ $stats['total_approved'] ?? 0 }}</h3>
                <p class="text-gray-400 text-sm flex items-center justify-center gap-1">
                    <i class="fas fa-check-double text-xs"></i>
                    Total Approved Orders
                </p>
            </div>
        </div>
    </div>

    <!-- Students Under Your Care Section -->
    <div class="glass-card p-6 mb-8">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-2xl font-bold text-white">
                    <i class="fas fa-users text-blue-500 mr-2"></i>
                    Students Under Your Care
                </h2>
                <p class="text-gray-400 text-sm mt-1">Manage students assigned to your campus</p>
            </div>
            <a href="{{ route('stem.students') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                <i class="fas fa-eye"></i>
                <span>View All Students</span>
            </a>
        </div>

        @if(isset($students) && $students->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">Student Name</th>
                        <th class="text-left py-3">Registration No</th>
                        <th class="text-left py-3">Phone</th>
                        <th class="text-center py-3">Total Orders</th>
                        <th class="text-center py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students->take(5) as $student)
                    <tr class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                        <td class="py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                </div>
                                <span class="text-white">{{ $student->first_name }} {{ $student->last_name }}</span>
                            </div>
                        </td>
                        <td class="text-gray-300 text-sm">{{ $student->registration_number ?? 'N/A' }}</td>
                        <td class="text-gray-300 text-sm">{{ $student->phone_number ?? 'N/A' }}</td>
                        <td class="text-center text-white">{{ $student->orders->count() }}</td>
                        <td class="text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('stem.student-details', $student->id) }}" class="text-blue-400 hover:text-blue-300" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="deleteStudent({{ $student->id }}, '{{ addslashes($student->first_name . ' ' . $student->last_name) }}')" class="text-red-400 hover:text-red-300" title="Delete Account">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($students->count() > 5)
        <div class="mt-4 text-center">
            <a href="{{ route('stem.students') }}" class="text-blue-400 hover:text-blue-300 text-sm">
                View all {{ $students->count() }} students <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        @endif
        @else
        <div class="text-center py-8">
            <i class="fas fa-user-graduate text-gray-600 text-5xl mb-3"></i>
            <p class="text-gray-400">No students assigned to your campus yet.</p>
        </div>
        @endif
    </div>

    <!-- Pending Approvals Section -->
    @if(isset($pendingApprovals) && $pendingApprovals->count() > 0)
    <div class="glass-card p-6 mb-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-white">
                <i class="fas fa-clock text-orange-500 mr-2"></i>
                Pending Approvals
            </h2>
            <a href="{{ route('stem.pending-approvals') }}" class="text-orange-500 hover:text-orange-400 text-sm">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-3">
            @foreach($pendingApprovals as $order)
            <div class="bg-gray-800/50 rounded-lg p-4 border-l-4 border-orange-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-white font-semibold">Order #{{ $order->order_number }}</p>
                        <p class="text-gray-400 text-sm">Student: {{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                        <p class="text-gray-400 text-sm">Amount: <span class="text-orange-500 font-bold">KSh {{ number_format($order->total_amount, 2) }}</span></p>
                        <p class="text-gray-400 text-sm">Paid: KSh {{ number_format($order->paid_amount, 2) }} ({{ round(($order->paid_amount / $order->total_amount) * 100) }}%)</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="approveOrder({{ $order->id }})" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-check mr-1"></i> Approve
                        </button>
                        <button onclick="showRejectModal({{ $order->id }}, '{{ $order->order_number }}')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-times mr-1"></i> Reject
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Ready for Pickup Section -->
    @if(isset($readyForPickup) && $readyForPickup->count() > 0)
    <div class="glass-card p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-white">
                <i class="fas fa-box-open text-green-500 mr-2"></i>
                Ready for Pickup
            </h2>
            <a href="{{ route('stem.pickup-list') }}" class="text-green-500 hover:text-green-400 text-sm">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-3">
            @foreach($readyForPickup as $order)
            <div class="bg-gray-800/50 rounded-lg p-4 border-l-4 border-green-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-white font-semibold">Order #{{ $order->order_number }}</p>
                        <p class="text-gray-400 text-sm">Student: {{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                        <p class="text-gray-400 text-sm">Phone: {{ $order->user->phone_number ?? 'N/A' }}</p>
                    </div>
                    <button onclick="confirmPickup({{ $order->id }})" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-check-double mr-1"></i> Confirm Pickup
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if((!isset($pendingApprovals) || $pendingApprovals->count() == 0) && (!isset($readyForPickup) || $readyForPickup->count() == 0))
    <div class="glass-card p-12 text-center">
        <i class="fas fa-check-circle text-green-500 text-6xl mb-4"></i>
        <h3 class="text-xl font-bold text-white mb-2">All Caught Up!</h3>
        <p class="text-gray-400">No pending approvals or pickups at the moment.</p>
    </div>
    @endif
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
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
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
</style>

<script>
    let currentOrderId = null;
    let studentToDelete = null;

    function approveOrder(orderId) {
        if (!confirm('Are you sure you want to approve this order?')) return;

        fetch(`/stem/approve-order/${orderId}`, {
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

        fetch(`/stem/reject-order/${currentOrderId}`, {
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

    function confirmPickup(orderId) {
        if (!confirm('Confirm that the student has picked up their items?')) return;

        fetch(`/stem/confirm-pickup/${orderId}`, {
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
                    setTimeout(() => location.reload(), 1500);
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
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} animate-slide-up`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
</script>
@endsection