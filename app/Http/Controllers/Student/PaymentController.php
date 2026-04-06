<?php

namespace App\Http\Controllers\Student;

use App\Helpers\Helpers;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function makePayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . Helpers::getRemainingBalance($order->total_amount, $order->paid_amount),
            'payment_method' => 'required|in:mpesa,cash',
        ]);

        $newPaidAmount = $order->paid_amount + $validated['amount'];

        // Check if this payment pushes them to 50%
        $reachedFiftyPercent = false;
        if (!$order->fifty_percent_reached) {
            $reachedFiftyPercent = Helpers::hasReachedFiftyPercent($newPaidAmount, $order->total_amount);
        }

        // Generate payment number
        $paymentNumber = Helpers::generatePaymentNumber();

        // Create payment record
        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_number' => $paymentNumber,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_date' => now(),
            'received_by' => auth()->id(),
        ]);

        // Update order
        $order->paid_amount = $newPaidAmount;
        $order->payment_status = $newPaidAmount >= $order->total_amount ? 'fully_paid' : 'partially_paid';

        if ($reachedFiftyPercent) {
            $order->fifty_percent_reached = true;
            $order->fifty_percent_reached_at = now();

            // Notify STEM/CMF (implement notification later)
            // Helpers::notifySTEMForApproval($order);
        }

        $order->save();

        return redirect()->route('student.orders.show', $order)
            ->with('success', 'Payment of ' . Helpers::formatMoney($validated['amount']) . ' received!');
    }
}
