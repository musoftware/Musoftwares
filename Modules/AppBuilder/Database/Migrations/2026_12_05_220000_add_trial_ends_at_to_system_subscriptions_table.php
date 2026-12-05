<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A subscription can start with a free week (owner, 2026-12-05): the first bill comes when it ends. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('system_subscriptions', 'trial_ends_at')) {
            return;
        }
        Schema::table('system_subscriptions', function (Blueprint $table) {
            $table->timestamp('trial_ends_at')->nullable()->after('started_at');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('system_subscriptions', 'trial_ends_at')) {
            return;
        }
        Schema::table('system_subscriptions', function (Blueprint $table) {
            $table->dropColumn('trial_ends_at');
        });
    }
};
