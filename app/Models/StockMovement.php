<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'quantity_change',
        'previous_stock',
        'new_stock',
        'movement_type',
        'reference_type',
        'reference_id',
        'performed_by',
        'notes',
        'performed_at'
    ];

    protected $casts = [
        'performed_at' => 'datetime',
        'quantity_change' => 'integer',
        'previous_stock' => 'integer',
        'new_stock' => 'integer'
    ];

    /**
     * Get the product that owns this stock movement
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who performed this stock movement
     */
    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
