<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Whether a work file's title is a suggestion (the owner's own names are never replaced). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_works', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_works', 'auto_title')) {
                $table->boolean('auto_title')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_works', function (Blueprint $table) {
            if (Schema::hasColumn('builder_works', 'auto_title')) {
                $table->dropColumn('auto_title');
            }
        });
    }
};
