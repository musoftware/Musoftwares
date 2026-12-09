<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\TestCase;

class MakhzanGamePageMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_migration_adds_the_makhzan_page_and_can_run_twice(): void
    {
        $migration = require base_path('Modules/SoftwareStore/Database/Migrations/2026_12_09_230000_add_makhzan_game_page.php');

        $migration->up();
        $migration->up();

        $this->assertSame(1, SoftwareProduct::where('slug', 'makhzan-app')->count());
    }
}
