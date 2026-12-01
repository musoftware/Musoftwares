<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A visitor tries one of our ready systems (from a /services page) for 24 hours. The worker PC runs the system
 * with its demo data and reports the link; the owner sees every trial in the admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('system_trials')) {
            return;
        }

        Schema::create('system_trials', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // the /services page it came from, and the ready program the worker runs for it
            $table->string('product_slug', 100);
            $table->string('starter', 60);
            // requested -> starting -> live -> ended, or failed
            $table->string('status', 12)->index();
            $table->string('url', 500)->nullable();
            $table->string('login_email', 190)->nullable();
            // encrypted by the model's cast
            $table->text('password')->nullable();
            $table->string('failure', 500)->nullable();
            // the page's language, for the ready email
            $table->string('locale', 5)->default('ar');
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_trials');
    }
};
