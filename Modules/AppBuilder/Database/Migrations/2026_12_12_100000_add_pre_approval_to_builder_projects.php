<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The owner's standing yes for an imported project: its group's requests start by themselves, in order. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_projects', 'intake_pre_approved')) {
                $table->boolean('intake_pre_approved')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            if (Schema::hasColumn('builder_projects', 'intake_pre_approved')) {
                $table->dropColumn('intake_pre_approved');
            }
        });
    }
};
