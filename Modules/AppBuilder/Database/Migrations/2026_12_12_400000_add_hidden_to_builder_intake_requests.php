<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Talk from before the system worked: kept in the database, never listed on the owner's pages. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_intake_requests', 'hidden')) {
                $table->boolean('hidden')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (Schema::hasColumn('builder_intake_requests', 'hidden')) {
                $table->dropColumn('hidden');
            }
        });
    }
};
