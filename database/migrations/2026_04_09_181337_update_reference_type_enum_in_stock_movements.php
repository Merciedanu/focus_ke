<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update the reference_type enum to include 'cart'
        DB::statement("ALTER TABLE stock_movements MODIFY COLUMN reference_type ENUM('order', 'restock', 'adjustment', 'cart', 'cart_remove', 'cart_update', 'cart_clear') NULL");
    }

    public function down(): void
    {
        // Revert to original
        DB::statement("ALTER TABLE stock_movements MODIFY COLUMN reference_type ENUM('order', 'restock', 'adjustment') NULL");
    }
};
