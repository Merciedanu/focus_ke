<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMpesaFieldsToPaymentsTable extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('mpesa_checkout_request_id')->nullable()->after('mpesa_transaction_id');
            $table->string('mpesa_merchant_request_id')->nullable()->after('mpesa_checkout_request_id');
            $table->string('mpesa_result_code')->nullable()->after('mpesa_merchant_request_id');
            $table->text('mpesa_result_desc')->nullable()->after('mpesa_result_code');
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'mpesa_checkout_request_id',
                'mpesa_merchant_request_id',
                'mpesa_result_code',
                'mpesa_result_desc'
            ]);
        });
    }
}
