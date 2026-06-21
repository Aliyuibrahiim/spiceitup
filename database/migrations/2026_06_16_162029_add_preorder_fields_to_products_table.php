<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_type')->default('normal'); // 'normal' or 'preorder'
            $table->string('shipping_type')->default('standard_fee'); // 'standard_fee' or 'free_shipping'
            $table->string('preorder_deposit_type')->nullable(); // 'full_price', 'percentage', 'fixed_amount', 'pay_later'
            $table->decimal('preorder_deposit_value', 10, 2)->nullable();
            $table->date('expected_arrival_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'product_type',
                'shipping_type',
                'preorder_deposit_type',
                'preorder_deposit_value',
                'expected_arrival_date',
            ]);
        });
    }
};
