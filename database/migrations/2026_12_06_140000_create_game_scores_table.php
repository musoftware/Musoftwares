<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The best score of one player in one score game for one week (like "2026-W49"). */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('game_scores')) {
            return;
        }
        Schema::create('game_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('game', 40);
            $table->string('week', 8);
            $table->unsignedInteger('score');
            $table->unsignedInteger('seconds');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['user_id', 'game', 'week']);
            $table->index(['game', 'week', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_scores');
    }
};
