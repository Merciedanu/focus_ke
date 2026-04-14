<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'is_active' => 'boolean',
        'low_stock_threshold' => 'integer',
    ];

    protected $appends = ['student_price', 'associate_price', 'stock_quantity', 'display_price', 'savings'];

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function stock(): HasOne
    {
        return $this->hasOne(ProductStock::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function lowStockAlerts(): HasMany
    {
        return $this->hasMany(LowStockAlert::class);
    }

    // Stock Methods
    public function getStockQuantityAttribute()
    {
        return $this->stock ? $this->stock->quantity : 0;
    }

    public function getStockStatusAttribute()
    {
        $quantity = $this->stock_quantity;

        if ($quantity <= 0) {
            return ['text' => 'Out of Stock', 'class' => 'bg-red-500', 'icon' => 'fa-times-circle'];
        } elseif ($quantity <= $this->low_stock_threshold) {
            return ['text' => 'Low Stock', 'class' => 'bg-yellow-500', 'icon' => 'fa-exclamation-triangle'];
        } else {
            return ['text' => 'In Stock', 'class' => 'bg-green-500', 'icon' => 'fa-check-circle'];
        }
    }

    public function refreshStock()
    {
        return $this->fresh('stock');
    }

    // Price Methods
    public function getPriceForUserType($userType)
    {
        $price = $this->prices()
            ->where('user_type', $userType)
            ->where('is_current', true)
            ->first();

        return $price ? $price->price : 0;
    }

    // Get associate price (full price)
    public function getAssociatePriceAttribute()
    {
        return $this->getPriceForUserType('associate');
    }

    // Get student price with 30% discount (auto-calculated from associate price)
    public function getStudentPriceAttribute()
    {
        $associatePrice = $this->getAssociatePriceAttribute();
        // ONLY 30% discount: Student Price = Associate Price × 0.7
        return round($associatePrice * 0.7, 2);
    }

    // Get display price based on user type (NO extra 10% here)
    public function getDisplayPriceAttribute()
    {
        if (auth()->check() && auth()->user()->user_type === 'student') {
            // Students see the 30% discounted price
            return $this->student_price;
        }
        // Associates and guests see full price
        return $this->associate_price;
    }

    // Get savings amount for students
    public function getSavingsAttribute()
    {
        if (auth()->check() && auth()->user()->user_type === 'student') {
            return round($this->associate_price - $this->student_price, 2);
        }
        return 0;
    }

    // Get savings percentage
    public function getSavingsPercentageAttribute()
    {
        if ($this->associate_price > 0) {
            return round(($this->savings / $this->associate_price) * 100);
        }
        return 0;
    }

    // Get price based on user type
    public function getPrice($userType = null)
    {
        if (!$userType && auth()->check()) {
            $userType = auth()->user()->user_type;
        } elseif (!$userType) {
            $userType = 'guest';
        }

        if ($userType === 'student') {
            return $this->student_price;
        }
        return $this->associate_price;
    }

    // Update stock with audit trail
    public function updateStock($quantity, $type, $referenceType, $referenceId = null, $notes = null)
    {
        $oldQuantity = $this->stock_quantity;

        if (!$this->stock) {
            ProductStock::create([
                'product_id' => $this->id,
                'quantity' => 0,
                'last_restocked' => now()
            ]);
            $this->refresh();
        }

        switch ($type) {
            case 'add':
                $this->stock->quantity += $quantity;
                $movementType = 'received';
                break;
            case 'remove':
                $this->stock->quantity -= $quantity;
                $movementType = 'sold';
                break;
            case 'adjust':
                $this->stock->quantity = $quantity;
                $movementType = 'adjusted';
                break;
            default:
                throw new \Exception('Invalid stock movement type');
        }

        $this->stock->save();

        StockMovement::create([
            'product_id' => $this->id,
            'quantity_change' => $type === 'remove' ? -$quantity : $quantity,
            'previous_stock' => $oldQuantity,
            'new_stock' => $this->stock->quantity,
            'movement_type' => $movementType,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by' => auth()->id(),
            'performed_at' => now(),
            'notes' => $notes
        ]);

        if ($this->stock->quantity <= $this->low_stock_threshold) {
            $this->createLowStockAlert();
        }

        return true;
    }

    protected function createLowStockAlert()
    {
        LowStockAlert::updateOrCreate(
            [
                'product_id' => $this->id,
                'status' => 'new'
            ],
            [
                'current_stock' => $this->stock->quantity,
                'threshold' => $this->low_stock_threshold,
                'status' => 'new'
            ]
        );
    }

    // Scopes
    public function scopeLowStock($query)
    {
        return $query->whereHas('stock', function ($q) {
            $q->whereColumn('quantity', '<=', 'products.low_stock_threshold');
        });
    }

    public function scopeFromSource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
