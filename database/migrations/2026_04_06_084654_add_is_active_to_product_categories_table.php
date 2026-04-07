<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('product_categories', function (Blueprint $table) {
            // Check if column doesn't exist before adding
            if (!Schema::hasColumn('product_categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description');
            }
            if (!Schema::hasColumn('product_categories', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
            }
        });
    }

    public function down()
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn('is_active');
            $table->dropColumn('slug');
        });
    }
};
