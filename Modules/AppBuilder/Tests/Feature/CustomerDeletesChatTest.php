<?php

namespace Modules\AppBuilder\Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\BuilderPush;
use Modules\AppBuilder\Services\ChatFollowUp;
use Tests\TestCase;

class CustomerDeletesChatTest extends TestCase
{
    use RefreshDatabase;

    private function chat(User $owner, array $more = []): BuilderProject
    {
        return BuilderProject::create($more + [
            'ip' => '1.1.1.1', 'locale' => 'ar', 'currency' => 'USD', 'title' => 'متجر', 'user_id' => $owner->id,
            'client_email' => 'client@example.com', 'status' => BuilderProject::QUOTED, 'amount' => 50,
        ]);
    }

    public function test_the_customer_deletes_an_unpaid_chat_it_is_gone_for_them_and_kept_for_the_owner(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $customer = User::factory()->google()->create(['onboarding_completed' => true, 'email_verified_at' => now()]);
        $admin = User::factory()->google()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');
        $chat = $this->chat($customer);

        $this->actingAs($customer)->get('/ai')->assertOk()->assertSee(route('builder.forget', $chat), false);
        $this->post(route('builder.forget', $chat))->assertRedirect(route('builder.index'));

        $this->assertNotNull($chat->fresh()->customer_deleted_at);
        $this->assertNotNull(BuilderProject::find($chat->id), 'only hidden, never removed');
        $this->get('/ai')->assertOk()->assertDontSee($chat->uuid);
        $this->get('/ai/'.$chat->uuid)->assertNotFound();
        // the owner of the site still opens it
        $this->actingAs($admin)->get('/ai/'.$chat->uuid)->assertOk();
    }

    public function test_a_paid_chat_or_one_being_built_cannot_be_deleted_and_someone_else_cannot_delete_it(): void
    {
        $customer = User::factory()->google()->create(['onboarding_completed' => true, 'email_verified_at' => now()]);
        $paid = $this->chat($customer, ['paid_total' => 10]);
        $building = $this->chat($customer, ['status' => BuilderProject::BUILDING]);

        $this->actingAs($customer)->post(route('builder.forget', $paid))->assertStatus(409);
        $this->post(route('builder.forget', $building))->assertStatus(409);
        $this->actingAs(User::factory()->google()->create(['onboarding_completed' => true, 'email_verified_at' => now()]))->post(route('builder.forget', $this->chat($customer)))->assertNotFound();
    }

    public function test_nothing_more_is_sent_to_the_customer_about_a_deleted_chat(): void
    {
        Mail::fake();
        $customer = User::factory()->google()->create(['onboarding_completed' => true, 'email_verified_at' => now()]);
        $chat = $this->chat($customer, ['customer_deleted_at' => now(), 'push_token' => 'device']);
        $chat->messages()->create(['role' => 'user', 'content' => 'عايز متجر']);
        $chat->messages()->update(['created_at' => now()->subDays(10)]);

        $this->assertSame(0, app(ChatFollowUp::class)->sendDue());
        app(BuilderPush::class)->notify($chat, 'delivered');
        Mail::assertNothingSent();
    }
}
