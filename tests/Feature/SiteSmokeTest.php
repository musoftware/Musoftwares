<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SiteSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_smoke_command_opens_pages_as_the_admin_and_reports_json(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $code = Artisan::call('site:smoke', ['--only' => 'login', '--json' => true]);
        $report = json_decode(trim(Artisan::output()), true);

        $this->assertSame(0, $code, Artisan::output());
        $this->assertGreaterThan(0, $report['opened']);
        $this->assertSame([], $report['failed']);
    }

    public function test_it_stops_when_there_is_no_admin(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->assertSame(1, Artisan::call('site:smoke', ['--only' => 'login']));
    }
}
