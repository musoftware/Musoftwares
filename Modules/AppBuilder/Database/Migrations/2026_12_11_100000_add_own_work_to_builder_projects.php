<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * An imported project is the owner's own work, so the build machine may use their Claude plan for it. The owner can
 * switch this off for one project; a customer's account on its chat switches it off by itself.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_projects', 'own_work')) {
                $table->boolean('own_work')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            if (Schema::hasColumn('builder_projects', 'own_work')) {
                $table->dropColumn('own_work');
            }
        });
    }
};
