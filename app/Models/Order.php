<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'campus_id',
        'assigned_stem_id',
        'assigned_cmf_id',
        'order_date',
        'total_amount',
        'paid_amount',
        'payment_status',
        'order_status',
        'approval_status',
        'fifty_percent_reached',
        'fifty_percent_reached_at',
        'approved_by',
        'approved_at',
        'delivered_by',
        'delivered_at',
        'notes'
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'fifty_percent_reached_at' => 'datetime',
        'approved_at' => 'datetime',
        'delivered_at' => 'datetime',
        'fifty_percent_reached' => 'boolean'
    ];

    // Accessor for balance
    public function getBalanceAttribute(): float
    {
        return $this->total_amount - $this->paid_amount;
    }

    // Accessor for paid percentage
    public function getPaidPercentageAttribute(): float
    {
        if ($this->total_amount == 0) return 0;
        return ($this->paid_amount / $this->total_amount) * 100;
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }

    public function assignedStem(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_stem_id');
    }

    public function assignedCmf(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_cmf_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function deliveredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
