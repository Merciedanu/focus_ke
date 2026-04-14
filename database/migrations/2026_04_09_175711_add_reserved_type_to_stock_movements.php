<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First modify the column to allow new enum values
        DB::statement("ALTER TABLE stock_movements MODIFY COLUMN movement_type ENUM('received', 'sold', 'adjusted', 'damaged', 'reserved', 'returned') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum values
        DB::statement("ALTER TABLE stock_movements MODIFY COLUMN movement_type ENUM('received', 'sold', 'adjusted', 'damaged') NOT NULL");
    }
};
