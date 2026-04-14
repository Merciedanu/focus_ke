<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\MpesaTransaction;
use App\Services\MpesaService;
use App\Jobs\ProcessMpesaPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $mpesaService;

    public function __construct(MpesaService $mpesaService)
    {
        $this->mpesaService = $mpesaService;
    }

    /**
     * Initiate M-PESA STK Push
     */
    public function initiateMpesaPayment(Request $request, $orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        $request->validate([
            'phone_number' => 'required|string|min:10|max:13',
            'amount' => 'required|numeric|min:1|max:' . ($order->total_amount - $order->paid_amount),
        ]);

        $amount = $request->amount;
        $phoneNumber = $request->phone_number;
        $remainingBalance = $order->total_amount - $order->paid_amount;

        if ($amount > $remainingBalance) {
            return response()->json([
                'success' => false,
                'message' => 'Amount exceeds remaining balance.'
            ], 400);
        }

        $accountReference = 'ORDER-' . $order->order_number;
        $transactionDesc = 'Payment for Order #' . $order->order_number;

        DB::beginTransaction();

        try {
            // Initiate STK Push
            $result = $this->mpesaService->stkPush(
                $phoneNumber,
                $amount,
                $accountReference,
                $transactionDesc
            );

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }

            // Create M-PESA transaction record
            $mpesaTransaction = MpesaTransaction::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'checkout_request_id' => $result['checkout_request_id'],
                'merchant_request_id' => $result['merchant_request_id'],
                'phone_number' => $phoneNumber,
                'amount' => $amount,
                'account_reference' => $accountReference,
                'transaction_desc' => $transactionDesc,
                'status' => 'pending',
                'request_payload' => [
                    'amount' => $amount,
                    'phone_number' => $phoneNumber,
                    'account_reference' => $accountReference,
                ],
                'response_payload' => $result,
            ]);

            DB::commit();

            // Dispatch job to query status after delay
            ProcessMpesaPayment::dispatch($mpesaTransaction->id)->delay(now()->addSeconds(10));

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'checkout_request_id' => $result['checkout_request_id'],
                'transaction_id' => $mpesaTransaction->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('M-PESA Initiation Error', [
                'error' => $e->getMessage(),
                'order_id' => $order->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * M-PESA Callback URL (called by Safaricom)
     */
    public function mpesaCallback(Request $request)
    {
        $callbackData = $request->all();

        Log::info('M-PESA Callback Received', $callbackData);

        $body = $callbackData['Body']['stkCallback'] ?? null;

        if (!$body) {
            Log::error('Invalid M-PESA Callback', $callbackData);
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid callback']);
        }

        $checkoutRequestId = $body['CheckoutRequestID'];
        $resultCode = $body['ResultCode'];
        $resultDesc = $body['ResultDesc'];

        $mpesaTransaction = MpesaTransaction::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$mpesaTransaction) {
            Log::error('M-PESA Transaction not found', ['checkout_request_id' => $checkoutRequestId]);
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Transaction not found']);
        }

        DB::beginTransaction();

        try {
            if ($resultCode == 0) {
                // Payment successful
                $callbackMetadata = $body['CallbackMetadata']['Item'] ?? [];
                $receiptNumber = null;
                $transactionDate = null;

                foreach ($callbackMetadata as $item) {
                    if ($item['Name'] == 'MpesaReceiptNumber') {
                        $receiptNumber = $item['Value'];
                    }
                    if ($item['Name'] == 'TransactionDate') {
                        $transactionDate = $item['Value'];
                    }
                }

                // Update M-PESA transaction
                $mpesaTransaction->update([
                    'status' => 'completed',
                    'mpesa_receipt_number' => $receiptNumber,
                    'result_code' => $resultCode,
                    'result_desc' => $resultDesc,
                    'callback_payload' => $callbackData,
                    'transaction_date' => $transactionDate ? date('Y-m-d H:i:s', strtotime($transactionDate)) : now(),
                ]);

                // Create payment record
                $order = $mpesaTransaction->order;
                $newPaidAmount = $order->paid_amount + $mpesaTransaction->amount;

                $paymentNumber = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_number' => $paymentNumber,
                    'amount' => $mpesaTransaction->amount,
                    'payment_method' => 'mpesa',
                    'mpesa_transaction_id' => $receiptNumber,
                    'mpesa_checkout_request_id' => $checkoutRequestId,
                    'mpesa_merchant_request_id' => $mpesaTransaction->merchant_request_id,
                    'mpesa_result_code' => $resultCode,
                    'mpesa_result_desc' => $resultDesc,
                    'payment_date' => now(),
                    'received_by' => $order->user_id,
                    'notes' => 'M-PESA Payment via STK Push'
                ]);

                // Link payment to M-PESA transaction
                $mpesaTransaction->update(['payment_id' => $payment->id]);

                // Update order
                $order->paid_amount = $newPaidAmount;
                $order->payment_status = $newPaidAmount >= $order->total_amount ? 'fully_paid' : 'partially_paid';

                // Check for 50% threshold
                if (!$order->fifty_percent_reached) {
                    $percentage = ($newPaidAmount / $order->total_amount) * 100;
                    if ($percentage >= 50) {
                        $order->fifty_percent_reached = true;
                        $order->fifty_percent_reached_at = now();
                        $order->order_status = 'approved';
                        $order->approval_status = 'approved';
                    }
                }

                $order->save();

                DB::commit();

                Log::info('M-PESA Payment Successful', [
                    'order_id' => $order->id,
                    'amount' => $mpesaTransaction->amount,
                    'receipt_number' => $receiptNumber
                ]);
            } else {
                // Payment failed
                $mpesaTransaction->markAsFailed($resultCode, $resultDesc);
                DB::commit();

                Log::warning('M-PESA Payment Failed', [
                    'checkout_request_id' => $checkoutRequestId,
                    'result_code' => $resultCode,
                    'result_desc' => $resultDesc
                ]);
            }

            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('M-PESA Callback Processing Error', [
                'error' => $e->getMessage(),
                'checkout_request_id' => $checkoutRequestId
            ]);

            return response()->json(['ResultCode' => 1, 'ResultDesc' => $e->getMessage()]);
        }
    }

    /**
     * Check M-PESA Payment Status
     */
    public function checkPaymentStatus($transactionId)
    {
        $mpesaTransaction = MpesaTransaction::with('order')
            ->where('user_id', Auth::id())
            ->findOrFail($transactionId);

        $result = $this->mpesaService->queryStatus($mpesaTransaction->checkout_request_id);

        if ($result['success'] && $result['completed']) {
            $mpesaTransaction->markAsCompleted(
                $result['mpesa_receipt_number'],
                $result['transaction_date']
            );
        } elseif ($result['success'] && isset($result['pending']) && $result['pending']) {
            // Still pending, keep checking
        } else {
            $mpesaTransaction->markAsFailed($result['result_code'] ?? null, $result['message']);
        }

        return response()->json([
            'success' => $result['success'],
            'completed' => $result['completed'] ?? false,
            'message' => $result['message'],
            'receipt_number' => $result['mpesa_receipt_number'] ?? null
        ]);
    }

    /**
     * Retry Failed M-PESA Payment
     */
    public function retryPayment($transactionId)
    {
        $mpesaTransaction = MpesaTransaction::with('order')
            ->where('user_id', Auth::id())
            ->findOrFail($transactionId);

        if ($mpesaTransaction->status !== 'failed') {
            return response()->json([
                'success' => false,
                'message' => 'Only failed transactions can be retried.'
            ], 400);
        }

        $result = $this->mpesaService->stkPush(
            $mpesaTransaction->phone_number,
            $mpesaTransaction->amount,
            $mpesaTransaction->account_reference,
            $mpesaTransaction->transaction_desc . ' (Retry)'
        );

        if ($result['success']) {
            $mpesaTransaction->update([
                'status' => 'pending',
                'checkout_request_id' => $result['checkout_request_id'],
                'merchant_request_id' => $result['merchant_request_id'],
                'response_payload' => $result,
            ]);

            ProcessMpesaPayment::dispatch($mpesaTransaction->id)->delay(now()->addSeconds(10));

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'checkout_request_id' => $result['checkout_request_id']
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message']
        ], 400);
    }
}
