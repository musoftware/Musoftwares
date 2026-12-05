<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A customer rents one of our ready systems by the month (the "اشترك" button) instead of buying its source.
 * The copy runs on our hosting server; the monthly bills and the lock are the client system's (client_systems).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('system_subscriptions')) {
            return;
        }

        Schema::create('system_subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_system_id')->nullable()->constrained()->nullOnDelete();
            // the /services page it came from, and the ready program the host runs for it
            $table->string('product_slug', 100);
            $table->string('starter', 60);
            // the customer's business name, shown in the copy
            $table->string('business_name', 120);
            // the copy's own address: {subdomain}.musoftwares.com
            $table->string('subdomain', 63)->unique();
            // a key of config('saas_hosting.plans'): its price factor and limits
            $table->string('plan', 20)->default('basic');
            // waiting_payment -> setting_up -> live -> ended, or failed
            $table->string('status', 16)->index();
            $table->string('url', 500)->nullable();
            $table->string('login_email', 190)->nullable();
            // encrypted by the model's cast
            $table->text('password')->nullable();
            $table->string('failure', 500)->nullable();
            $table->string('locale', 5)->default('ar');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_subscriptions');
    }
};
