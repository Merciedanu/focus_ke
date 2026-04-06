<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Helpers;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'source',
        'low_stock_threshold',
        'is_active',
        'image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'low_stock_threshold' => 'integer',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function prices()
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function stock()
    {
        return $this->hasOne(ProductStock::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function lowStockAlerts()
    {
        return $this->hasMany(LowStockAlert::class);
    }

    // Helper Methods
    public function getPrice($userType = 'student')
    {
        $price = $this->prices()
            ->where('user_type', $userType)
            ->where('is_current', true)
            ->first();

        return $price ? $price->price : 0;
    }

    public function getCurrentStock()
    {
        return $this->stock ? $this->stock->quantity : 0;
    }

    public function isLowStock()
    {
        return $this->getCurrentStock() <= $this->low_stock_threshold;
    }

    public function getImageUrl()
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('stock', function ($q) {
            $q->whereRaw('quantity <= products.low_stock_threshold');
        });
    }
    public function getFormattedPrice($userType = 'student')
    {
        return Helpers::formatMoney($this->getPrice($userType));
    }

    public function getFormattedStockValue()
    {
        return Helpers::formatMoney(Helpers::calculateStockValue($this));
    }

    public function getShortDescription()
    {
        return Helpers::truncate($this->description, 100);
    }
}
