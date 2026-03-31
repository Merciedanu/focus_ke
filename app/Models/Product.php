<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'source',
        'low_stock_threshold',
        'is_active',
        'image'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function currentPriceForStudent()
    {
        return $this->hasOne(ProductPrice::class)
            ->where('user_type', 'student')
            ->where('is_current', true);
    }

    public function currentPriceForAssociate()
    {
        return $this->hasOne(ProductPrice::class)
            ->where('user_type', 'associate')
            ->where('is_current', true);
    }

    public function getFormattedStudentPriceAttribute()
    {
        $price = $this->currentPriceForStudent;
        return $price ? 'KES ' . number_format($price->price, 2) : 'Coming Soon';
    }

    public function getFormattedAssociatePriceAttribute()
    {
        $price = $this->currentPriceForAssociate;
        return $price ? 'KES ' . number_format($price->price, 2) : 'Coming Soon';
    }

    public function stock(): HasOne
    {
        return $this->hasOne(ProductStock::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function lowStockAlerts(): HasMany
    {
        return $this->hasMany(LowStockAlert::class);
    }

    public function getCurrentStockAttribute(): int
    {
        return $this->stock ? $this->stock->quantity : 0;
    }
}
