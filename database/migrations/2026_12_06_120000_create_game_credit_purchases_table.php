<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** One pack of hint credits a phone game bought with the user's wallet; request_id makes a retry return the same purchase. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('game_credit_purchases')) {
            return;
        }
        Schema::create('game_credit_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('game', 40);
            $table->string('pack', 40);
            $table->unsignedInteger('credits');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10);
            $table->uuid('request_id');
            $table->unsignedBigInteger('transaction_id')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['user_id', 'request_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_credit_purchases');
    }
};
