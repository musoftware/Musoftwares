<?php

use Illuminate\Database\Migrations\Migration;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;

/**
 * Adds the Makhzan game page (/services/makhzan-app) by re-running the store seeder, which only adds
 * what is missing and never overwrites prices, visibility, media or text the admin already edited.
 */
return new class extends Migration
{
    public function up(): void
    {
        app(SoftwareProductSeeder::class)->run();
    }

    public function down(): void
    {
        // Nothing to undo: the page can be hidden from the admin page.
    }
};
