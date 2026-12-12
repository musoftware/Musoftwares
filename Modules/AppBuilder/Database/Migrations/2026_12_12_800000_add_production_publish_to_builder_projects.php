<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The owner's "publish to production" of a whole imported project (its main branch), done by the build PC. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_projects', 'production_status')) {
                $table->string('production_status', 16)->nullable();
                $table->text('production_note')->nullable();
                $table->timestamp('production_requested_at')->nullable();
                $table->timestamp('production_finished_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_projects', function (Blueprint $table) {
            foreach (['production_status', 'production_note', 'production_requested_at', 'production_finished_at'] as $column) {
                if (Schema::hasColumn('builder_projects', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
