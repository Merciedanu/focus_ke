<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->enum('user_type', ['student', 'associate']);
            $table->decimal('price', 10, 2);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_current')->default(true);
            $table->timestamps();

            $table->index(['product_id', 'user_type', 'is_current']);
            $table->unique(['product_id', 'user_type', 'is_current'], 'unique_current_price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};
