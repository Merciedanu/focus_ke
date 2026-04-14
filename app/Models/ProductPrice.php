<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPrice extends Model
{
    protected $fillable = [
        'product_id',
        'user_type',
        'price',
        'effective_from',
        'effective_to',
        'is_current'
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_current' => 'boolean',
        'price' => 'decimal:2'
    ];

    /**
     * Get the product that owns the price
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate student price from associate price (30% discount)
     */
    public static function calculateStudentPrice($associatePrice): float
    {
        return round($associatePrice * 0.7, 2);
    }

    /**
     * Get student price for a product
     */
    public static function getStudentPrice($productId)
    {
        $price = self::where('product_id', $productId)
            ->where('user_type', 'student')
            ->where('is_current', true)
            ->first();

        return $price ? $price->price : null;
    }

    /**
     * Get associate price for a product
     */
    public static function getAssociatePrice($productId)
    {
        $price = self::where('product_id', $productId)
            ->where('user_type', 'associate')
            ->where('is_current', true)
            ->first();

        return $price ? $price->price : null;
    }
}
