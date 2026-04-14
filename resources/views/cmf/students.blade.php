@extends('layouts.app')

@section('title', 'Students Under Your Care - CMF')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">
                <i class="fas fa-users text-teal-500 mr-2"></i>
                Students Under Your Care
            </h1>
            <p class="text-gray-400 text-sm mt-1">Manage students assigned to your campus</p>
        </div>
        <a href="{{ route('cmf.dashboard') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="glass-card p-6">
        @if($students->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">#</th>
                        <th class="text-left py-3">Student Name</th>
                        <th class="text-left py-3">Registration No</th>
                        <th class="text-left py-3">Email</th>
                        <th class="text-left py-3">Phone</th>
                        <th class="text-center py-3">Orders</th>
                        <th class="text-center py-3">Total Spent</th>
                        <th class="text-center py-3">Member Since</th>
                        <th class="text-center py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $index => $student)
                    <tr class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                        <td class="py-3 text-gray-400">{{ $students->firstItem() + $index }}</td>
                        <td class="py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-teal-500 to-teal-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                </div>
                                <span class="text-white font-medium">{{ $student->first_name }} {{ $student->last_name }}</span>
                            </div>
                        </td>
                        <td class="text-gray-300 text-sm">{{ $student->registration_number ?? 'N/A' }}</td>
                        <td class="text-gray-300 text-sm">{{ $student->email }}</td>
                        <td class="text-gray-300 text-sm">{{ $student->phone_number ?? 'N/A' }}</td>
                        <td class="text-center text-white">{{ $student->orders_count ?? $student->orders->count() }}</td>
                        <td class="text-center text-orange-500">KSh {{ number_format($student->orders->where('order_status', 'delivered')->sum('total_amount'), 2) }}</td>
                        <td class="text-center text-gray-400 text-sm">{{ $student->created_at->format('M d, Y') }}</td>
                        <td class="text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('cmf.student-details', $student->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition text-sm flex items-center gap-1">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <button onclick="deleteStudent({{ $student->id }}, '{{ addslashes($student->first_name . ' ' . $student->last_name) }}')" class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition text-sm flex items-center gap-1">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    <tr>
                        @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $students->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-user-graduate text-gray-600 text-6xl mb-4"></i>
            <p class="text-gray-400 text-lg">No students assigned to your campus yet.</p>
            <p class="text-gray-500 text-sm mt-2">When students register with your campus, they will appear here.</p>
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
    let studentNameToDelete = null;

    function deleteStudent(studentId, studentName) {
        studentToDelete = studentId;
        studentNameToDelete = studentName;
        document.getElementById('deleteStudentName').innerHTML = `Are you sure you want to delete <strong class="text-white">${studentName}</strong>'s account?`;
        document.getElementById('deleteStudentModal').classList.remove('hidden');
        document.getElementById('deleteStudentModal').style.display = 'flex';
    }

    function closeDeleteStudentModal() {
        document.getElementById('deleteStudentModal').classList.add('hidden');
        document.getElementById('deleteStudentModal').style.display = 'none';
        studentToDelete = null;
        studentNameToDelete = null;
    }

    function confirmDeleteStudent() {
        if (!studentToDelete) return;

        fetch(`/cmf/students/${studentToDelete}/delete`, {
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
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
</script>
@endsection