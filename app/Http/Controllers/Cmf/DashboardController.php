<?php

namespace App\Http\Controllers\Stem;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $campusId = $user->campus_id;

        // Get statistics
        $pendingApprovals = Order::where('campus_id', $campusId)
            ->where('order_status', 'pending')
            ->where('fifty_percent_reached', true)
            ->count();

        $readyForPickup = Order::where('campus_id', $campusId)
            ->where('order_status', 'ready_for_pickup')
            ->count();

        $totalOrders = Order::where('campus_id', $campusId)->count();
        $deliveredOrders = Order::where('campus_id', $campusId)->where('order_status', 'delivered')->count();

        // Get pending approvals
        $pendingOrders = Order::where('campus_id', $campusId)
            ->where('order_status', 'pending')
            ->where('fifty_percent_reached', true)
            ->with(['user', 'items.product'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Get ready for pickup
        $pickupOrders = Order::where('campus_id', $campusId)
            ->where('order_status', 'ready_for_pickup')
            ->with(['user', 'items.product'])
            ->orderBy('updated_at', 'asc')
            ->get();

        return view('stem.dashboard', compact(
            'user',
            'pendingApprovals',
            'readyForPickup',
            'totalOrders',
            'deliveredOrders',
            'pendingOrders',
            'pickupOrders'
        ));
    }

    public function approveOrder($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->campus_id != Auth::user()->campus_id) {
            return back()->with('error', 'Unauthorized action.');
        }

        DB::beginTransaction();

        try {
            $order->update([
                'order_status' => 'approved',
                'approval_status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now()
            ]);

            DB::commit();
            return back()->with('success', 'Order approved successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to approve order.');
        }
    }

    public function confirmPickup($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->campus_id != Auth::user()->campus_id) {
            return back()->with('error', 'Unauthorized action.');
        }

        DB::beginTransaction();

        try {
            $order->update([
                'order_status' => 'delivered',
                'delivered_by' => Auth::id(),
                'delivered_at' => now()
            ]);

            DB::commit();
            return back()->with('success', 'Pickup confirmed!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to confirm pickup.');
        }
    }
}
