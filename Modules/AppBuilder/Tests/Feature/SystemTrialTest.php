<?php

namespace Modules\AppBuilder\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Modules\AppBuilder\Models\SystemTrial;
use Modules\AppBuilder\Notifications\SystemTrialReady;
use Modules\AppBuilder\Tests\SignsInWithGoogle;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** A visitor tries a ready system for a day: asks from its page, the worker starts it, and it ends on time. */
class SystemTrialTest extends TestCase
{
    use RefreshDatabase, SignsInWithGoogle;

    private const TOKEN = 'worker-secret-token';

    /** A day and a minute: a trial started now is over. */
    private const A_DAY_LATER = 24 * 60 + 1;

    protected function setUp(): void
    {
        parent::setUp();
        config(['builder.worker_token' => self::TOKEN]);
        Notification::fake();
        SoftwareProduct::create(['slug' => 'fleet-system', 'name_en' => 'Fleet System', 'name_ar' => 'نظام الأسطول', 'price' => 500, 'currency' => 'USD', 'is_active' => true]);
    }

    private function worker(): array
    {
        return ['Authorization' => 'Bearer '.self::TOKEN, 'Accept' => 'application/json'];
    }

    private function startTrial(): SystemTrial
    {
        $this->post('/services/fleet-system/try')->assertRedirect('/services/fleet-system/try');

        return SystemTrial::latest('id')->firstOrFail();
    }

    private function goLive(SystemTrial $trial): void
    {
        $this->postJson('/api/builder/worker/system-trials/'.$trial->uuid.'/starting', [], $this->worker())->assertJsonPath('ok', true);
        $this->postJson('/api/builder/worker/system-trials/'.$trial->uuid.'/started', ['url' => 'https://demo-ab12cd34.musoftwares.com', 'password' => 'k3y9x2pqm7', 'minutes' => 1440], $this->worker())
            ->assertJsonPath('ok', true);
    }

    public function test_a_visitor_must_sign_in_with_google_before_the_trial_page(): void
    {
        $this->get('/services/fleet-system/try')->assertOk()->assertSee(__('builder.system_trial.google_gate.title'));
        $this->post('/services/fleet-system/try')->assertRedirect('/services/fleet-system/try');
        $this->assertSame(0, SystemTrial::count());
    }

    public function test_the_services_page_shows_the_try_button_only_for_systems_with_a_trial(): void
    {
        // no worker has called: nobody could make the trial, so the button hides
        $this->get('/services/fleet-system')->assertOk()->assertDontSee('/services/fleet-system/try');
        $this->getJson('/api/builder/worker/system-trials', $this->worker())->assertOk();
        $this->get('/services/fleet-system')->assertOk()->assertSee('/services/fleet-system/try');
        SoftwareProduct::create(['slug' => 'gridreader', 'name_en' => 'GridReader', 'name_ar' => 'جريد', 'price' => 5, 'currency' => 'USD', 'is_active' => true]);
        $this->get('/services/gridreader')->assertOk()->assertDontSee('/services/gridreader/try');
        $this->signInWithGoogle();
        $this->get('/services/gridreader/try')->assertNotFound();
    }

    public function test_the_worker_starts_a_requested_trial_and_the_visitor_sees_the_link_for_a_day(): void
    {
        $this->signInWithGoogle();
        $this->get('/services/fleet-system/try')->assertOk()->assertSee(__('builder.system_trial.start'));
        $trial = $this->startTrial();
        $this->assertSame('fleet-management', $trial->starter);

        $this->getJson('/api/builder/worker/system-trials', $this->worker())->assertOk()
            ->assertJsonPath('start.0.uuid', $trial->uuid)->assertJsonPath('start.0.starter', 'fleet-management')->assertJsonCount(0, 'keep');
        $this->goLive($trial);
        $this->getJson('/api/builder/worker/system-trials', $this->worker())->assertJsonCount(0, 'start')->assertJsonPath('keep.0.uuid', $trial->uuid);

        $this->getJson('/services/fleet-system/try/status')->assertJsonPath('status', 'live')
            ->assertJsonPath('url', 'https://demo-ab12cd34.musoftwares.com')->assertJsonPath('login', 'admin@fleet.test')->assertJsonPath('password', 'k3y9x2pqm7');
        $this->get('/services/fleet-system/try')->assertSee('k3y9x2pqm7')->assertSee('admin@fleet.test');
        Notification::assertSentTo($this->customer, SystemTrialReady::class);

        $this->travel(self::A_DAY_LATER)->minutes();
        $this->getJson('/services/fleet-system/try/status')->assertJsonPath('status', 'ended')->assertJsonPath('password', null);
        $this->getJson('/api/builder/worker/system-trials', $this->worker())->assertJsonCount(0, 'keep');
        $this->assertSame(SystemTrial::ENDED, $trial->refresh()->status);
    }

    public function test_the_teachers_platform_trial_shows_every_role_and_the_phone_app(): void
    {
        SoftwareProduct::create(['slug' => 'teachers-video-platform', 'name_en' => 'Teachers', 'name_ar' => 'المدرسين', 'price' => 5000, 'currency' => 'EGP', 'is_active' => true]);
        $this->signInWithGoogle();
        $this->post('/services/teachers-video-platform/try');
        $trial = SystemTrial::latest('id')->firstOrFail();
        $this->assertSame('teachers-platform', $trial->starter);
        $this->getJson('/services/teachers-video-platform/try/status')->assertJsonPath('app_url', null)->assertJsonPath('accounts', []);

        $this->goLive($trial);
        $this->getJson('/services/teachers-video-platform/try/status')->assertJsonPath('app_url', 'https://demo-ab12cd34.musoftwares.com/app/')
            ->assertJsonPath('accounts.teacher', 'teacher@hessa.test');
        $this->get('/services/teachers-video-platform/try')->assertOk()
            ->assertSee(['student@hessa.test', 'teacher@hessa.test', 'admin@hessa.test', 'https://demo-ab12cd34.musoftwares.com/app/', __('builder.system_trial.open_app')]);
    }

    public function test_the_chatbot_trial_lists_the_owner_and_agent_and_says_to_add_an_ai_key(): void
    {
        SoftwareProduct::create(['slug' => 'ai-chatbot-system', 'name_en' => 'Chatbot', 'name_ar' => 'شات بوت', 'price' => 5000, 'currency' => 'EGP', 'is_active' => true]);
        $this->signInWithGoogle();
        $this->post('/services/ai-chatbot-system/try');
        $trial = SystemTrial::latest('id')->firstOrFail();
        $this->assertSame('ai-chatbot', $trial->starter);

        $this->goLive($trial);
        $this->getJson('/services/ai-chatbot-system/try/status')->assertJsonPath('accounts.agent', 'sara@raddad.test')->assertJsonPath('app_url', null)
            ->assertJsonPath('note', __('builder.system_trial.notes.own_ai_key'));
        $this->get('/services/ai-chatbot-system/try')->assertOk()->assertSee(['admin@raddad.test', 'sara@raddad.test', 'aistudio.google.com']);
    }

    public function test_one_trial_at_a_time_and_three_a_month(): void
    {
        $this->signInWithGoogle();
        $first = $this->startTrial();
        $this->post('/services/fleet-system/try')->assertSessionHas('trial_error', __('builder.system_trial.refused.one_at_a_time'));
        $this->assertSame(1, SystemTrial::count());

        $this->postJson('/api/builder/worker/system-trials/'.$first->uuid.'/failed', ['reason' => 'composer install failed'], $this->worker())->assertJsonPath('ok', true);
        foreach (range(1, 3) as $round) {
            $trial = $this->startTrial();
            $this->goLive($trial);
            $this->travel(self::A_DAY_LATER)->minutes();
        }
        // the failed one does not count; three real trials do
        $this->post('/services/fleet-system/try')->assertSessionHas('trial_error', __('builder.system_trial.refused.monthly_limit'));
        $this->assertSame(4, SystemTrial::count());
    }

    public function test_the_owner_sees_every_trial_and_can_end_one(): void
    {
        $visitor = $this->signInWithGoogle();
        $trial = $this->startTrial();
        $this->goLive($trial);

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::factory()->create(['onboarding_completed' => true, 'email_verified_at' => now()]);
        $admin->assignRole('admin');
        $this->actingAs($admin);

        $this->get('/admin/builder/system-trials')->assertOk()
            ->assertInertia(fn ($page) => $page->component('Admin/Builder/SystemTrials')
                ->where('trials.data.0.user.email', $visitor->email)
                ->where('trials.data.0.status', 'live')
                ->where('counts.live', 1));
        $this->post('/admin/builder/system-trials/'.$trial->uuid.'/end')->assertRedirect();

        $this->assertSame(SystemTrial::ENDED, $trial->refresh()->status);
        $this->getJson('/api/builder/worker/system-trials', $this->worker())->assertJsonCount(0, 'keep');
    }

    public function test_a_start_reported_after_the_owner_ended_it_is_refused(): void
    {
        $this->signInWithGoogle();
        $trial = $this->startTrial();
        $trial->update(['status' => SystemTrial::ENDED]);

        $this->postJson('/api/builder/worker/system-trials/'.$trial->uuid.'/started', ['url' => 'https://demo-x.musoftwares.com', 'password' => 'abcdefgh23', 'minutes' => 1440], $this->worker())
            ->assertJsonPath('ok', false);
        $this->assertNull($trial->refresh()->url);
    }
}
