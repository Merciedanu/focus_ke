<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity_change');
            $table->integer('previous_stock');
            $table->integer('new_stock');
            $table->enum('movement_type', ['received', 'sold', 'adjusted', 'damaged']);
            $table->enum('reference_type', ['order', 'restock', 'adjustment']);
            $table->unsignedBigInteger('reference_id');
            $table->foreignId('performed_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamp('performed_at');
            $table->timestamps();

            $table->index(['product_id', 'movement_type']);
            $table->index(['reference_type', 'reference_id']);
            $table->index('performed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
