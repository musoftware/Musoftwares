<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('serial_softwares', 'api_secret')) {
            Schema::table('serial_softwares', function (Blueprint $table) {
                $table->string('api_secret', 255)->nullable()->after('default_status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('serial_softwares', 'api_secret')) {
            Schema::table('serial_softwares', function (Blueprint $table) {
                $table->dropColumn('api_secret');
            });
        }
    }
};
