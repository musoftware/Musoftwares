<?php

namespace Modules\SoftwareStore\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\TestCase;

class MakhzanGamePageMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_migration_adds_the_makhzan_page_to_a_live_store_and_can_run_twice(): void
    {
        app(SoftwareProductSeeder::class)->run();
        SoftwareProduct::withTrashed()->where('slug', 'makhzan-app')->forceDelete();

        $this->migration()->up();
        $this->migration()->up();

        $this->assertSame(1, SoftwareProduct::where('slug', 'makhzan-app')->count());
    }

    public function test_an_empty_store_is_left_alone(): void
    {
        $this->migration()->up();

        $this->assertSame(0, SoftwareProduct::withTrashed()->count());
    }

    private function migration(): object
    {
        return require base_path('Modules/SoftwareStore/Database/Migrations/2026_12_09_230000_add_makhzan_game_page.php');
    }
}
