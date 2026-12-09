<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_categories', function (Blueprint $table): void {
            if (! Schema::hasColumn('shop_categories', 'seo_title')) {
                $table->string('seo_title')->nullable()->after('description');
            }
            if (! Schema::hasColumn('shop_categories', 'seo_description')) {
                $table->string('seo_description', 320)->nullable()->after('seo_title');
            }
            if (! Schema::hasColumn('shop_categories', 'seo_generated_at')) {
                $table->timestamp('seo_generated_at')->nullable()->after('seo_description');
            }
        });

        Schema::table('shop_products', function (Blueprint $table): void {
            if (! Schema::hasColumn('shop_products', 'seo_generated_at')) {
                $table->timestamp('seo_generated_at')->nullable()->after('seo_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shop_categories', function (Blueprint $table): void {
            $table->dropColumn(['seo_title', 'seo_description', 'seo_generated_at']);
        });

        Schema::table('shop_products', function (Blueprint $table): void {
            $table->dropColumn('seo_generated_at');
        });
    }
};
