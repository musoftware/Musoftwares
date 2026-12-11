<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A request from outside the site (a WhatsApp work group) is built by the normal job flow, in a work chat of its own
 * under the project, so nothing of it is ever in the chat the customer opens.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('builder_projects', 'outside_source')) {
            Schema::table('builder_projects', function (Blueprint $table): void {
                $table->string('outside_source', 20)->nullable()->index();
                $table->unsignedBigInteger('parent_id')->nullable()->index();
            });
        }
        if (! Schema::hasColumn('builder_intake_requests', 'request_id')) {
            Schema::table('builder_intake_requests', fn (Blueprint $table) => $table->unsignedBigInteger('request_id')->nullable()->index());
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('builder_projects', 'outside_source')) {
            Schema::table('builder_projects', fn (Blueprint $table) => $table->dropColumn(['outside_source', 'parent_id']));
        }
        if (Schema::hasColumn('builder_intake_requests', 'request_id')) {
            Schema::table('builder_intake_requests', fn (Blueprint $table) => $table->dropColumn('request_id'));
        }
    }
};
