<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * How the player's name shows on the games' weekly tables: full, first (the default) or hidden.
 * Nothing is dropped on the way down: dropping the column would lose the players' choices.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'game_name_shown')) {
                $table->string('game_name_shown', 10)->default('first');
            }
        });
    }

    public function down(): void
    {
        // kept on purpose, see above
    }
};
