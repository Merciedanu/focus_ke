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

    // Get current stock quantity
    public function getStockQuantityAttribute()
    {
        return $this->stock ? $this->stock->quantity : 0;
    }

    // Get stock status badge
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

    // Get price for user type (Main method)
    public function getPriceForUserType($userType)
    {
        $price = $this->prices()
            ->where('user_type', $userType)
            ->where('is_current', true)
            ->first();

        return $price ? $price->price : 0;
    }

    // Alias method for backward compatibility
    public function getPrice($userType = null)
    {
        if (!$userType && auth()->check()) {
            $userType = auth()->user()->user_type;
        } elseif (!$userType) {
            $userType = 'student';
        }

        return $this->getPriceForUserType($userType);
    }

    // Get student price
    public function getStudentPriceAttribute()
    {
        return $this->getPriceForUserType('student');
    }

    // Get associate price
    public function getAssociatePriceAttribute()
    {
        return $this->getPriceForUserType('associate');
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

        // Log movement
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

        // Check for low stock alert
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
}
