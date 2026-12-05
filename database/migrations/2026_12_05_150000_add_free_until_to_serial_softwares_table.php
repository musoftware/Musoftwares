<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A paid program can stay free for everyone until a date the admin picks; after it, the subscription is needed. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('serial_softwares', 'free_until')) {
            return;
        }
        Schema::table('serial_softwares', function (Blueprint $table) {
            $table->timestamp('free_until')->nullable()->after('requires_payment');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('serial_softwares', 'free_until')) {
            return;
        }
        Schema::table('serial_softwares', function (Blueprint $table) {
            $table->dropColumn('free_until');
        });
    }
};
