<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('campus_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['stem', 'cmf']);
            $table->foreignId('assigned_by')->constrained('users')->onDelete('cascade');
            $table->date('assigned_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'campus_id', 'role']);
            $table->index(['campus_id', 'role', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_assignments');
    }
};
