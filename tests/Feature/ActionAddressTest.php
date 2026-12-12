<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActionAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_action_address_opened_in_the_browser_goes_back_to_its_page_instead_of_405(): void
    {
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $admin = \App\Models\User::factory()->create();
        $admin->assignRole('admin');
        $page = url('/admin/builder');
        $this->actingAs($admin)->get('/admin/builder/00000000-0000-4000-8000-000000000001/requests/21/approve', ['referer' => $page])->assertRedirect($page);
        // elsewhere a GET on a POST-only address keeps its 405
        $this->get('/logout')->assertStatus(405);
    }
}
