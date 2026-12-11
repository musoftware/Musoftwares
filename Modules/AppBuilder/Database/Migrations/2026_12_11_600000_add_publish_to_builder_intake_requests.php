<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The owner's button "publish this change": asked on the site, done by the build machine, answered back. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('builder_intake_requests', 'publish_status')) {
                $table->string('publish_status', 12)->nullable();
                $table->text('publish_note')->nullable();
                $table->timestamp('publish_requested_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('builder_intake_requests', function (Blueprint $table) {
            foreach (['publish_status', 'publish_note', 'publish_requested_at'] as $column) {
                if (Schema::hasColumn('builder_intake_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
