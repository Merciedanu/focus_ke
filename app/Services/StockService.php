<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Update stock and broadcast changes
     */
    public function updateStock($productId, $quantity, $type, $referenceType, $referenceId = null, $notes = null)
    {
        DB::beginTransaction();

        try {
            $product = Product::with('stock')->findOrFail($productId);
            $oldQuantity = $product->stock->quantity;

            switch ($type) {
                case 'add':
                    $newQuantity = $oldQuantity + $quantity;
                    $movementType = 'received';
                    break;
                case 'remove':
                    $newQuantity = $oldQuantity - $quantity;
                    $movementType = 'sold';
                    break;
                case 'adjust':
                    $newQuantity = $quantity;
                    $movementType = 'adjusted';
                    break;
                default:
                    throw new \Exception('Invalid stock movement type');
            }

            // Update stock
            $product->stock->update(['quantity' => $newQuantity]);

            // Log movement
            StockMovement::create([
                'product_id' => $productId,
                'quantity_change' => $type === 'remove' ? -$quantity : $quantity,
                'previous_stock' => $oldQuantity,
                'new_stock' => $newQuantity,
                'movement_type' => $movementType,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'performed_by' => auth()->id(),
                'notes' => $notes,
                'performed_at' => now(),
            ]);

            // Clear cache
            Cache::forget("product_stock_{$productId}");

            DB::commit();

            // Return stock data for real-time update
            return [
                'success' => true,
                'product_id' => $productId,
                'old_stock' => $oldQuantity,
                'new_stock' => $newQuantity,
                'change' => $quantity,
                'type' => $type,
                'in_stock' => $newQuantity > 0,
                'low_stock' => $newQuantity <= $product->low_stock_threshold,
                'stock_text' => $newQuantity <= 0 ? 'Out of Stock' : ($newQuantity <= $product->low_stock_threshold ? 'Low Stock' : 'In Stock'),
                'stock_class' => $newQuantity <= 0 ? 'bg-red-500' : ($newQuantity <= $product->low_stock_threshold ? 'bg-yellow-500' : 'bg-green-500')
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get real-time stock for a product
     */
    public function getRealTimeStock($productId)
    {
        return Cache::remember("product_stock_{$productId}", 5, function () use ($productId) {
            $product = Product::with('stock')->find($productId);
            if (!$product || !$product->stock) {
                return ['quantity' => 0, 'status' => 'out_of_stock'];
            }

            $quantity = $product->stock->quantity;
            return [
                'quantity' => $quantity,
                'in_stock' => $quantity > 0,
                'low_stock' => $quantity <= $product->low_stock_threshold,
                'stock_text' => $quantity <= 0 ? 'Out of Stock' : ($quantity <= $product->low_stock_threshold ? 'Low Stock' : 'In Stock'),
                'stock_class' => $quantity <= 0 ? 'bg-red-500' : ($quantity <= $product->low_stock_threshold ? 'bg-yellow-500' : 'bg-green-500'),
                'threshold' => $product->low_stock_threshold
            ];
        });
    }
}
