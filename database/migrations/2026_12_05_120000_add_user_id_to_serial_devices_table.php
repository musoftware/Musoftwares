<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The website account that last used this phone, so the admin sees who uses each phone app. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('serial_devices', 'user_id')) {
            return;
        }
        Schema::table('serial_devices', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('serial_software_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('serial_devices', 'user_id')) {
            return;
        }
        Schema::table('serial_devices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
