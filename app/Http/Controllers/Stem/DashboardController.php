<?php

namespace App\Http\Controllers\Stem;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get students assigned to this STEM's campus
        $students = User::where('user_type', 'student')
            ->where('campus_id', $user->campus_id)
            ->get();

        $assignedStudents = $students->count();

        // Get pending approvals (orders that reached 50% and need STEM approval)
        $pendingApprovals = Order::where('campus_id', $user->campus_id)
            ->where('fifty_percent_reached', true)
            ->where('approval_status', 'pending')
            ->where('order_status', 'approved')
            ->with('user')
            ->orderBy('fifty_percent_reached_at', 'asc')
            ->get();

        // Get ready for pickup orders (approved by STEM)
        $readyForPickup = Order::where('campus_id', $user->campus_id)
            ->where('approval_status', 'approved')
            ->where('order_status', 'ready_for_pickup')
            ->where('payment_status', '!=', 'unpaid')
            ->with('user')
            ->orderBy('updated_at', 'asc')
            ->get();

        // Get recent approved orders
        $recentApproved = Order::where('campus_id', $user->campus_id)
            ->where('approval_status', 'approved')
            ->whereIn('order_status', ['approved', 'processing', 'ready_for_pickup', 'delivered'])
            ->with('user')
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        // Get statistics
        $stats = [
            'total_students' => $assignedStudents,
            'pending_approvals' => $pendingApprovals->count(),
            'ready_for_pickup' => $readyForPickup->count(),
            'total_approved' => Order::where('campus_id', $user->campus_id)
                ->where('approval_status', 'approved')
                ->count(),
        ];

        return view('stem.dashboard', compact(
            'user',
            'stats',
            'students',
            'pendingApprovals',
            'readyForPickup',
            'recentApproved'
        ));
    }

    public function students()
    {
        $user = Auth::user();

        $students = User::where('user_type', 'student')
            ->where('campus_id', $user->campus_id)
            ->withCount(['orders' => function ($query) {
                $query->where('order_status', '!=', 'cancelled');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('stem.students', compact('students'));
    }

    public function studentDetails($id)
    {
        $user = Auth::user();

        $student = User::where('user_type', 'student')
            ->where('campus_id', $user->campus_id)
            ->with(['orders' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }, 'orders.items.product'])
            ->findOrFail($id);

        $totalOrders = $student->orders->count();
        $totalSpent = $student->orders->where('order_status', 'delivered')->sum('total_amount');
        $pendingOrders = $student->orders->where('order_status', 'pending')->count();
        $completedOrders = $student->orders->where('order_status', 'delivered')->count();

        return view('stem.student-details', compact('student', 'totalOrders', 'totalSpent', 'pendingOrders', 'completedOrders'));
    }

    public function deleteStudent($id)
    {
        $user = Auth::user();

        $student = User::where('user_type', 'student')
            ->where('campus_id', $user->campus_id)
            ->findOrFail($id);

        // Check if student has pending orders
        $hasPendingOrders = $student->orders()
            ->whereIn('order_status', ['pending', 'approved', 'processing'])
            ->exists();

        if ($hasPendingOrders) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete student with pending orders. Please resolve orders first.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            foreach ($student->orders as $order) {
                $order->items()->delete();
                $order->payments()->delete();
                $order->delete();
            }

            $student->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Student account deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting student: ' . $e->getMessage()
            ], 500);
        }
    }

    public function pendingApprovals()
    {
        $user = Auth::user();

        $pendingOrders = Order::where('campus_id', $user->campus_id)
            ->where('fifty_percent_reached', true)
            ->where('approval_status', 'pending')
            ->where('order_status', 'approved')
            ->with(['user', 'items.product'])
            ->orderBy('fifty_percent_reached_at', 'asc')
            ->paginate(20);

        return view('stem.pending-approvals', compact('pendingOrders'));
    }

    public function approveOrder($orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = Auth::user();

        if ($order->campus_id != $user->campus_id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to approve this order.'
            ], 403);
        }

        if (!$order->fifty_percent_reached) {
            return response()->json([
                'success' => false,
                'message' => 'Order has not reached 50% payment threshold.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $order->update([
                'approval_status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => now(),
                'order_status' => 'processing'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order #' . $order->order_number . ' has been approved!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error approving order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectOrder(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = Auth::user();

        if ($order->campus_id != $user->campus_id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to reject this order.'
            ], 403);
        }

        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        DB::beginTransaction();

        try {
            $order->update([
                'approval_status' => 'rejected',
                'order_status' => 'cancelled',
                'notes' => $request->reason
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order #' . $order->order_number . ' has been rejected.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function pickupList()
    {
        $user = Auth::user();

        $pickupOrders = Order::where('campus_id', $user->campus_id)
            ->where('approval_status', 'approved')
            ->where('order_status', 'ready_for_pickup')
            ->where('payment_status', '!=', 'unpaid')
            ->with(['user', 'items.product'])
            ->orderBy('updated_at', 'asc')
            ->paginate(20);

        return view('stem.pickup-list', compact('pickupOrders'));
    }

    public function confirmPickup($orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = Auth::user();

        if ($order->campus_id != $user->campus_id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to confirm this pickup.'
            ], 403);
        }

        DB::beginTransaction();

        try {
            $order->update([
                'order_status' => 'delivered',
                'delivered_by' => $user->id,
                'delivered_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pickup confirmed for Order #' . $order->order_number
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error confirming pickup: ' . $e->getMessage()
            ], 500);
        }
    }
}
