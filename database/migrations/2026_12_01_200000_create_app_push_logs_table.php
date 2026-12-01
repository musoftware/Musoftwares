<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Pushes the app sends once (a day, or once ever), so a re-run of the schedule never repeats one. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_push_logs')) {
            Schema::create('app_push_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                // daily_gift for now; a new app is told once through android_apks.announced_at
                $table->string('kind', 60);
                $table->date('day');
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['user_id', 'kind', 'day']);
            });
        }

        Schema::table('android_apks', function (Blueprint $table): void {
            if (! Schema::hasColumn('android_apks', 'announced_at')) {
                // when everyone with the app was told about this new app
                $table->timestamp('announced_at')->nullable()->after('is_featured');
            }
        });
        // apps already in the gallery are not news: only apps added from now on are told to everyone
        DB::table('android_apks')->whereNull('announced_at')->update(['announced_at' => now()]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_push_logs');
        if (Schema::hasColumn('android_apks', 'announced_at')) {
            Schema::table('android_apks', fn (Blueprint $table) => $table->dropColumn('announced_at'));
        }
    }
};
