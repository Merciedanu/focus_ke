<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MpesaTransaction extends Model
{
    protected $fillable = [
        'payment_id',
        'order_id',
        'user_id',
        'checkout_request_id',
        'merchant_request_id',
        'mpesa_receipt_number',
        'phone_number',
        'amount',
        'account_reference',
        'transaction_desc',
        'status',
        'result_code',
        'result_desc',
        'request_payload',
        'response_payload',
        'callback_payload',
        'transaction_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'callback_payload' => 'array',
        'transaction_date' => 'datetime',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function markAsCompleted($receiptNumber, $transactionDate)
    {
        $this->update([
            'status' => 'completed',
            'mpesa_receipt_number' => $receiptNumber,
            'transaction_date' => $transactionDate,
        ]);
    }

    public function markAsFailed($resultCode, $resultDesc)
    {
        $this->update([
            'status' => 'failed',
            'result_code' => $resultCode,
            'result_desc' => $resultDesc,
        ]);
    }

    public function markAsProcessing()
    {
        $this->update(['status' => 'processing']);
    }

    public function markAsTimeout()
    {
        $this->update(['status' => 'timeout']);
    }
}
