<?php

namespace Modules\AppBuilder\Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Modules\AppBuilder\Models\BuilderMessage;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\OwnerActions;
use Tests\TestCase;

/** Every change the owner makes on the builder's admin pages is written down, without a secret's value. */
class OwnerActionsTest extends TestCase
{
    use \Modules\AppBuilder\Tests\SignsInWithGoogle, RefreshDatabase;

    private const PASSWORD = 'S3cret-Pass-9921';

    private function admin(): User
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->google()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');

        return $admin;
    }

    private function project(): BuilderProject
    {
        $project = BuilderProject::create(['ip' => '1.1.1.1', 'locale' => 'ar', 'currency' => 'USD', 'status' => BuilderProject::CHATTING]);
        $project->messages()->create(['role' => BuilderMessage::USER, 'content' => 'عايز موقع']);

        return $project;
    }

    public function test_a_change_from_the_admin_page_is_recorded_without_the_secret_value(): void
    {
        $this->signInWithGoogle();
        $admin = $this->admin();
        $project = $this->project();

        $this->actingAs($admin)->post('/admin/builder/'.$project->uuid.'/secrets', ['name' => 'ftp_password', 'value' => self::PASSWORD])->assertRedirect();
        $this->actingAs($admin)->get('/admin/builder/'.$project->uuid)->assertOk();

        $row = DB::table('builder_owner_actions')->sole();
        $this->assertSame('secrets.store', $row->action);
        $this->assertSame((int) $project->id, (int) $row->project_id);
        $this->assertSame((int) $admin->id, (int) $row->user_id);
        $this->assertStringNotContainsString(self::PASSWORD, (string) $row->details);
        $this->assertStringContainsString('ftp_password', (string) $row->details);

        $listed = app(OwnerActions::class)->forAdmin($project);
        $this->assertSame('secrets.store', $listed[0]['action']);
        $this->assertSame($admin->name, $listed[0]['by']);
    }
}
