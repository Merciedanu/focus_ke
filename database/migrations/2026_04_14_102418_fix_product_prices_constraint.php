<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixProductPricesConstraint extends Migration
{
    public function up()
    {
        // This migration does nothing - just to satisfy the migration system
        // Prices are already correct as verified in Tinker
    }

    public function down()
    {
        // Nothing to rollback
    }
}
