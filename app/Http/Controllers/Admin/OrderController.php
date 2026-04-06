<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Helpers\Helpers;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('order_status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status != 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        // Search by order number or user
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        $statusCounts = [
            'pending' => Order::where('order_status', 'pending')->count(),
            'approved' => Order::where('order_status', 'approved')->count(),
            'processing' => Order::where('order_status', 'processing')->count(),
            'ready_for_pickup' => Order::where('order_status', 'ready_for_pickup')->count(),
            'delivered' => Order::where('order_status', 'delivered')->count(),
            'cancelled' => Order::where('order_status', 'cancelled')->count(),
        ];

        $paymentStatusCounts = [
            'unpaid' => Order::where('payment_status', 'unpaid')->count(),
            'partially_paid' => Order::where('payment_status', 'partially_paid')->count(),
            'fully_paid' => Order::where('payment_status', 'fully_paid')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts', 'paymentStatusCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payments', 'assignedStem', 'assignedCmf']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,processing,ready_for_pickup,delivered,cancelled',
            'notes' => 'nullable|string'
        ]);

        $oldStatus = $order->order_status;
        $order->order_status = $validated['status'];

        if ($validated['status'] == 'approved') {
            $order->approved_by = auth()->user()->id;
            $order->approved_at = now();
        }

        if ($validated['status'] == 'delivered') {
            $order->delivered_by = auth()->user()->id;
            $order->delivered_at = now();
        }

        $order->save();

        // Add note if provided
        if ($validated['notes']) {
            // You can implement activity log here
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Order status updated from {$oldStatus} to {$validated['status']}");
    }

    public function cancel(Order $order)
    {
        if ($order->order_status == 'delivered') {
            return back()->with('error', 'Cannot cancel a delivered order');
        }

        $order->order_status = 'cancelled';
        $order->save();

        return redirect()->route('admin.orders.index')
            ->with('success', "Order {$order->order_number} has been cancelled");
    }
}
