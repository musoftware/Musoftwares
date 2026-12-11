<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** What happened in the outside conversation (the group's messages and what was written back), for the owner's timeline. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_intake_requests', 'events')) {
                $table->json('events')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (Schema::hasColumn('builder_intake_requests', 'events')) {
                $table->dropColumn('events');
            }
        });
    }
};
