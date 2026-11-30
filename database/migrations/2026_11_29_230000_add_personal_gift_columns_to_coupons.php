<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A coupon can belong to one client, with the most it takes off. A redemption can point at the invoice it lowered. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->decimal('max_discount_amount', 15, 2)->nullable();
        });
        Schema::table('coupon_redemptions', function (Blueprint $table) {
            $table->unsignedBigInteger('invoice_id')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'max_discount_amount']);
        });
        Schema::table('coupon_redemptions', function (Blueprint $table) {
            $table->dropColumn('invoice_id');
        });
    }
};
