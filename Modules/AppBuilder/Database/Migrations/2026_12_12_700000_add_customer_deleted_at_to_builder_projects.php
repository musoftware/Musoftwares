<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A customer took an unpaid chat away: it is gone for them (and nothing more is sent to them about it), kept for the owner. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_projects', 'customer_deleted_at')) {
                $table->timestamp('customer_deleted_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            if (Schema::hasColumn('builder_projects', 'customer_deleted_at')) {
                $table->dropColumn('customer_deleted_at');
            }
        });
    }
};
