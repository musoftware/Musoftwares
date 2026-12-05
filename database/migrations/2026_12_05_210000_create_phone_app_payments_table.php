<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** One invoice for one period of a paid phone app (or a paid part of one, like downloads); paying it extends the account's license. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('phone_app_payments')) {
            return;
        }
        Schema::create('phone_app_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('serial_software_id')->constrained('serial_softwares')->cascadeOnDelete();
            $table->unsignedBigInteger('invoice_id')->unique();
            $table->string('billing_cycle', 20);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'serial_software_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_app_payments');
    }
};
