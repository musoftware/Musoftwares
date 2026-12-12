<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The owner's channels (WhatsApp, Telegram through Instinct) run on the build PC, never on this hosting. The PC
 * reports what it sees (builder_channel_states) and takes the owner's changes from a queue (builder_channel_commands).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('builder_channel_states')) {
            Schema::create('builder_channel_states', function (Blueprint $table) {
                $table->id();
                $table->string('kind', 24)->unique();
                $table->json('payload');
                $table->timestamp('reported_at');
            });
        }
        if (! Schema::hasTable('builder_channel_commands')) {
            Schema::create('builder_channel_commands', function (Blueprint $table) {
                $table->id();
                $table->string('action', 24);
                $table->json('payload')->nullable();
                $table->string('status', 12)->default('pending')->index();
                $table->string('result', 500)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('builder_channel_commands');
        Schema::dropIfExists('builder_channel_states');
    }
};
