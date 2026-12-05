<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Community badges: a member the admin marked as verified, and the one AI account that answers posts.
 * Nothing is dropped on the way down: the columns only add, and dropping them would lose the admin's choices.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'community_verified')) {
                $table->boolean('community_verified')->default(false);
            }
            if (! Schema::hasColumn('users', 'community_bot')) {
                $table->boolean('community_bot')->default(false)->index();
            }
        });
    }

    public function down(): void
    {
        // kept on purpose, see above
    }
};
