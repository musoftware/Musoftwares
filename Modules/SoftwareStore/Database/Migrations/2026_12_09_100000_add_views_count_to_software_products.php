<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Public view counter of each store product page (every page view counts, bots do not).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('software_products', 'views_count')) {
            return;
        }

        Schema::table('software_products', function (Blueprint $table) {
            $table->unsignedBigInteger('views_count')->default(0);
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('software_products', 'views_count')) {
            return;
        }

        Schema::table('software_products', function (Blueprint $table) {
            $table->dropColumn('views_count');
        });
    }
};
