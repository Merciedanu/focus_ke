<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price_at_time',
        'picked_status',
        'picked_by',
        'picked_at',
        'location_confirmed_by'
    ];

    protected $casts = [
        'picked_at' => 'datetime'
    ];

    // Accessor for subtotal
    public function getSubtotalAttribute(): float
    {
        return $this->quantity * $this->price_at_time;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function pickedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'picked_by');
    }

    public function locationConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'location_confirmed_by');
    }
}
