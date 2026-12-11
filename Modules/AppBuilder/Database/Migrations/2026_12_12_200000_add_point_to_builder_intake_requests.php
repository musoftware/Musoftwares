<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Where the engineer is with one request inside its batch (waiting, working, done), for the group's replies. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_intake_requests', 'point')) {
                $table->string('point', 16)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (Schema::hasColumn('builder_intake_requests', 'point')) {
                $table->dropColumn('point');
            }
        });
    }
};
