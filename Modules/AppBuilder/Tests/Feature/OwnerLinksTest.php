<?php

namespace Modules\AppBuilder\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\AppBuilder\Models\BuilderProject;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** The owner who opens a customer's chat is shown the way to their own page and trial copy; nobody else is. */
class OwnerLinksTest extends TestCase
{
    use \Modules\AppBuilder\Tests\SignsInWithGoogle, RefreshDatabase;

    private function project(): BuilderProject
    {
        return BuilderProject::create(['title' => 'Pharmacy', 'status' => BuilderProject::READY, 'import_url' => 'https://github.com/a/b', 'staging_url' => 'https://staging.example.com', 'currency' => 'USD']);
    }

    private function admin(): User
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->google()->create(['email_verified_at' => now()]);
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_the_admin_sees_the_links_on_the_customers_chat_and_the_customer_does_not(): void
    {
        $project = $this->project();

        $this->actingAs($this->admin())->get('/ai/'.$project->uuid)->assertOk()
            ->assertSee(route('admin.builder.show', $project), false)->assertSee('https://staging.example.com', false);

        $this->actingAs(User::factory()->google()->create(['email_verified_at' => now()]))->get('/ai/'.$project->uuid)->assertOk()
            ->assertDontSee('/admin/builder/', false)->assertDontSee('staging.example.com', false);
    }

    public function test_only_the_admin_sets_the_trial_address_and_only_a_web_address(): void
    {
        $project = $this->project();
        $project->update(['staging_url' => null]);

        $this->actingAs(User::factory()->google()->create(['email_verified_at' => now()]))->post('/admin/builder/'.$project->uuid.'/staging-url', ['staging_url' => 'https://x.test'])->assertForbidden();
        $this->actingAs($this->admin())->post('/admin/builder/'.$project->uuid.'/staging-url', ['staging_url' => 'javascript:alert(1)'])->assertSessionHasErrors('staging_url');
        $this->post('/admin/builder/'.$project->uuid.'/staging-url', ['staging_url' => 'https://staging.example.com'])->assertRedirect();

        $this->assertSame('https://staging.example.com', $project->fresh()->staging_url);
    }
}
