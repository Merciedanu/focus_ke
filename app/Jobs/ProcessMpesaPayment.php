<?php

namespace App\Jobs;

use App\Models\MpesaTransaction;
use App\Services\MpesaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessMpesaPayment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $transactionId;
    public $tries = 5;
    public $backoff = [10, 20, 30, 60, 120];

    public function __construct($transactionId)
    {
        $this->transactionId = $transactionId;
    }

    public function handle(MpesaService $mpesaService)
    {
        $mpesaTransaction = MpesaTransaction::find($this->transactionId);

        if (!$mpesaTransaction) {
            Log::error('M-PESA Transaction not found for processing', [
                'transaction_id' => $this->transactionId
            ]);
            return;
        }

        // Only process pending transactions
        if ($mpesaTransaction->status !== 'pending') {
            return;
        }

        $result = $mpesaService->queryStatus($mpesaTransaction->checkout_request_id);

        if ($result['success'] && $result['completed']) {
            // Payment completed successfully
            $mpesaTransaction->markAsCompleted(
                $result['mpesa_receipt_number'],
                $result['transaction_date']
            );

            Log::info('M-PESA Payment Completed via Job', [
                'transaction_id' => $this->transactionId,
                'receipt_number' => $result['mpesa_receipt_number']
            ]);
        } elseif ($result['success'] && isset($result['pending']) && $result['pending']) {
            // Still pending, release job back to queue
            $this->release(30);

            Log::info('M-PESA Payment Still Pending', [
                'transaction_id' => $this->transactionId,
                'attempt' => $this->attempts()
            ]);
        } else {
            // Payment failed
            $mpesaTransaction->markAsFailed(
                $result['result_code'] ?? null,
                $result['message']
            );

            Log::warning('M-PESA Payment Failed via Job', [
                'transaction_id' => $this->transactionId,
                'message' => $result['message']
            ]);
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::error('M-PESA Payment Job Failed', [
            'transaction_id' => $this->transactionId,
            'error' => $exception->getMessage()
        ]);

        $mpesaTransaction = MpesaTransaction::find($this->transactionId);
        if ($mpesaTransaction && $mpesaTransaction->status === 'pending') {
            $mpesaTransaction->markAsTimeout();
        }
    }
}
