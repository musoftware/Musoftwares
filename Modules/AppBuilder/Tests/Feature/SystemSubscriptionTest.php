<?php

namespace Modules\AppBuilder\Tests\Feature;

use App\Models\ClientSystem;
use App\Models\Currency;
use App\Models\Invoice;
use App\Services\ClientSystems\SystemStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Modules\AppBuilder\Models\SystemSubscription;
use Modules\AppBuilder\Notifications\SystemSubscriptionReady;
use Modules\AppBuilder\Tests\SignsInWithGoogle;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\TestCase;

/** A customer rents a ready system by the month: pays the first month, the host makes the copy, bills follow. */
class SystemSubscriptionTest extends TestCase
{
    use RefreshDatabase, SignsInWithGoogle;

    private const TOKEN = 'host-secret-token';

    private Currency $egp;

    protected function setUp(): void
    {
        parent::setUp();
        config(['saas_hosting.host_token' => self::TOKEN]);
        Notification::fake();
        $this->egp = Currency::firstOrCreate(['currency' => 'EGP'], ['symbol' => 'EGP', 'string_format' => '%.2f EGP']);
        SoftwareProduct::create([
            'slug' => 'clinic-system', 'name_en' => 'Clinic System', 'name_ar' => 'نظام العيادة', 'price' => 5000, 'currency' => 'EGP', 'is_active' => true,
            'plans' => [['key' => 'source', 'name' => 'Source code', 'price' => 5000], ['key' => 'custom', 'name' => 'Custom', 'price' => 15000]],
        ]);
    }

    private function host(): array
    {
        return ['Authorization' => 'Bearer '.self::TOKEN, 'Accept' => 'application/json'];
    }

    private function hostCalls(): void
    {
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertOk();
    }

    private function subscribe(string $subdomain = 'shifa-clinic', string $plan = 'basic'): SystemSubscription
    {
        $this->hostCalls();
        $this->signInWithGoogle()->forceFill(['currency_id' => $this->egp->id])->save();
        $this->post('/services/clinic-system/subscribe', ['business_name' => 'Shifa Clinic', 'subdomain' => $subdomain, 'plan' => $plan])->assertRedirect();

        return SystemSubscription::latest('id')->firstOrFail();
    }

    private function payFirstMonth(SystemSubscription $subscription): void
    {
        $subscription->clientSystem->bills()->first()->invoice->forceFill(['status' => 'paid', 'paid' => 500, 'unpaid' => 0])->save();
    }

    public function test_the_button_shows_only_while_the_host_is_online_and_the_plans_are_a_tenth_of_the_price(): void
    {
        $this->get('/services/clinic-system')->assertOk()->assertDontSee('/services/clinic-system/subscribe');

        $this->hostCalls();
        $this->get('/services/clinic-system')->assertOk()->assertSee('/services/clinic-system/subscribe')->assertSee(__('software.subscribe_system_trial', ['days' => 7]));
        config(['saas_hosting.trial_days' => 0]);
        $this->get('/services/clinic-system')->assertSee('500 EGP');
        config(['saas_hosting.trial_days' => 7]);
        $this->signInWithGoogle();
        $this->get('/services/clinic-system/subscribe')->assertOk()->assertSee('500 EGP')->assertSee('600 EGP')->assertSee('750 EGP');
        auth()->logout();

        $this->travel(6)->minutes();
        $this->get('/services/clinic-system')->assertDontSee('/services/clinic-system/subscribe');
    }

    public function test_the_host_api_is_closed_without_the_token(): void
    {
        $this->getJson('/api/saas-host/subscriptions')->assertUnauthorized();
        $this->getJson('/api/saas-host/subscriptions', ['Authorization' => 'Bearer wrong'])->assertUnauthorized();
        config(['saas_hosting.host_token' => '']);
        $this->getJson('/api/saas-host/subscriptions', ['Authorization' => 'Bearer '])->assertUnauthorized();
    }

    public function test_subscribing_bills_the_first_month_and_sends_the_customer_to_pay_it(): void
    {
        $subscription = $this->subscribe();

        $system = $subscription->clientSystem;
        $this->assertSame(SystemSubscription::WAITING_PAYMENT, $subscription->status);
        $this->assertSame('500.00', (string) $system->monthly_price);
        $this->assertSame(3, $system->grace_days);
        $this->assertSame('https://shifa-clinic.musoftwares.com', $system->site_url);
        $this->assertSame(SystemStatus::LOCKED, SystemStatus::of($system, now())->state);
        $invoice = Invoice::findOrFail($system->bills()->first()->invoice_id);
        $this->assertSame(500.0, (float) $invoice->unpaid);

        // nothing is made on the host before the payment
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonCount(0, 'start')->assertJsonCount(0, 'keep');
        $this->get('/services/clinic-system/subscribe')->assertOk()->assertSee(__('builder.subscription.pay'));
    }

    public function test_after_the_payment_the_host_makes_the_copy_and_the_customer_gets_the_link(): void
    {
        $subscription = $this->subscribe();
        $this->payFirstMonth($subscription);
        $system = $subscription->clientSystem;

        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertOk()
            ->assertJsonPath('start.0.uuid', $subscription->uuid)
            ->assertJsonPath('start.0.starter', 'clinic-book')
            ->assertJsonPath('start.0.host', 'shifa-clinic.musoftwares.com')
            ->assertJsonPath('start.0.owner.email', $this->customer->email)
            ->assertJsonPath('start.0.env.SAAS_GUARD_KEY', $system->api_key)
            ->assertJsonPath('start.0.env.SAAS_GUARD_SECRET', $system->api_secret)
            ->assertJsonPath('start.0.env.SAAS_GUARD_PUBLIC_KEY', base64_encode($system->signing_public_key))
            ->assertJsonPath('keep.0', $subscription->uuid);
        $this->get('/services/clinic-system/subscribe')->assertSee(__('builder.subscription.preparing'));

        $this->postJson("/api/saas-host/subscriptions/{$subscription->uuid}/starting", [], $this->host())->assertJsonPath('ok', true);
        $this->postJson("/api/saas-host/subscriptions/{$subscription->uuid}/started", ['url' => 'https://shifa-clinic.musoftwares.com', 'login' => $this->customer->email, 'password' => 'p4ss-w0rd-x'], $this->host())
            ->assertJsonPath('ok', true);

        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonCount(0, 'start')->assertJsonPath('keep.0', $subscription->uuid);
        $this->get('/services/clinic-system/subscribe')->assertSee('p4ss-w0rd-x')->assertSee('https://shifa-clinic.musoftwares.com');
        Notification::assertSentTo($this->customer, SystemSubscriptionReady::class);
    }

    public function test_a_late_monthly_bill_keeps_the_copy_on_the_host_and_locks_it_after_the_grace_days(): void
    {
        $subscription = $this->subscribe();
        $this->payFirstMonth($subscription);
        $subscription->forceFill(['status' => SystemSubscription::LIVE])->save();

        $this->travel(1)->months();
        $this->assertSame(0, Artisan::call('client-systems:bill'));
        $system = $subscription->clientSystem->fresh();
        $this->assertSame(SystemStatus::DUE, SystemStatus::of($system, now())->state);

        $this->travel(4)->days();
        $this->assertSame(SystemStatus::LOCKED, SystemStatus::of($system, now())->state);
        // the copy stays (it shows the pay screen and keeps the data)
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonPath('keep.0', $subscription->uuid);
    }

    public function test_with_no_exchange_rate_for_the_wallet_nothing_is_kept_and_nothing_is_made(): void
    {
        $this->hostCalls();
        $usd = Currency::firstOrCreate(['currency' => 'USD'], ['symbol' => '$', 'string_format' => '$%.2f']);
        $this->signInWithGoogle()->forceFill(['currency_id' => $usd->id])->save();

        $this->post('/services/clinic-system/subscribe', ['business_name' => 'Shifa Clinic', 'subdomain' => 'shifa-clinic', 'plan' => 'basic'])
            ->assertSessionHas('subscription_error', __('builder.subscription.refused.billing'));

        $this->assertSame(0, SystemSubscription::count());
        $this->assertSame(0, ClientSystem::count());
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonCount(0, 'start');
    }

    public function test_a_subscription_with_no_bill_is_never_made_on_the_host(): void
    {
        $subscription = $this->subscribe();
        $subscription->clientSystem->bills()->delete();

        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonCount(0, 'start')->assertJsonCount(0, 'keep');
    }

    public function test_the_customer_can_end_it_and_the_host_removes_the_copy(): void
    {
        $subscription = $this->subscribe();
        $this->payFirstMonth($subscription);

        $this->post('/services/clinic-system/subscribe/end')->assertRedirect('/services/clinic-system/subscribe');

        $this->assertSame(SystemSubscription::ENDED, $subscription->refresh()->status);
        $system = ClientSystem::findOrFail($subscription->client_system_id);
        $this->assertNull($system->next_bill_at);
        $this->assertTrue($system->manually_locked);
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonCount(0, 'keep');
        $this->postJson("/api/saas-host/subscriptions/{$subscription->uuid}/started", ['url' => 'https://shifa-clinic.musoftwares.com', 'login' => 'a@b.test', 'password' => 'p4ss-w0rd-x'], $this->host())
            ->assertJsonPath('ok', false);
    }

    public function test_ending_before_paying_cancels_the_first_invoice(): void
    {
        $subscription = $this->subscribe();

        $this->post('/services/clinic-system/subscribe/end');

        $this->assertSame('cancelled', $subscription->clientSystem->bills()->first()->invoice->fresh()->status);
    }

    public function test_one_open_subscription_per_system_and_reserved_or_taken_addresses_are_refused(): void
    {
        $this->subscribe('shifa-clinic');

        $this->post('/services/clinic-system/subscribe', ['business_name' => 'Again', 'subdomain' => 'other-one', 'plan' => 'basic'])->assertSessionHas('subscription_error');
        $this->signInWithGoogle();
        $this->post('/services/clinic-system/subscribe', ['plan' => 'basic', 'business_name' => 'Xy Co', 'subdomain' => 'shifa-clinic'])->assertSessionHasErrors('subdomain');
        $this->post('/services/clinic-system/subscribe', ['plan' => 'basic', 'business_name' => 'Xy Co', 'subdomain' => 'www'])->assertSessionHasErrors('subdomain');
        $this->post('/services/clinic-system/subscribe', ['plan' => 'basic', 'business_name' => 'Xy Co', 'subdomain' => 'demo-ab12'])->assertSessionHasErrors('subdomain');
        $this->post('/services/clinic-system/subscribe', ['plan' => 'basic', 'business_name' => 'Xy Co', 'subdomain' => 'Bad_Name'])->assertSessionHasErrors('subdomain');
        $this->assertSame(1, SystemSubscription::count());
    }

    public function test_a_failed_copy_alerts_and_the_owner_can_retry_it(): void
    {
        $subscription = $this->subscribe();
        $this->payFirstMonth($subscription);

        $this->postJson("/api/saas-host/subscriptions/{$subscription->uuid}/failed", ['reason' => 'docker: no space left'], $this->host())->assertJsonPath('ok', true);
        $this->assertSame(SystemSubscription::FAILED, $subscription->refresh()->status);
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonCount(0, 'keep');

        $this->actingAs($this->admin())->post("/admin/builder/subscriptions/{$subscription->uuid}/retry")->assertRedirect();
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonPath('start.0.uuid', $subscription->uuid);
    }

    public function test_the_admin_page_lists_subscriptions(): void
    {
        $subscription = $this->subscribe();

        $this->actingAs($this->admin())->get('/admin/builder/subscriptions')->assertOk()
            ->assertInertia(fn ($page) => $page->component('Admin/Builder/SystemSubscriptions')
                ->where('subscriptions.data.0.uuid', $subscription->uuid)
                ->where('subscriptions.data.0.billing', SystemStatus::LOCKED)
                ->where('hostOnline', true));
    }

    public function test_each_plan_bills_its_price_and_tells_the_host_its_limits(): void
    {
        $subscription = $this->subscribe('shifa-clinic', 'business');
        $this->assertSame('750.00', (string) $subscription->clientSystem->monthly_price);
        $this->payFirstMonth($subscription);

        $this->getJson('/api/saas-host/subscriptions', $this->host())
            ->assertJsonPath('start.0.limits.plan', 'business')
            ->assertJsonPath('start.0.limits.users', 25)
            ->assertJsonPath('start.0.limits.memory_mb', 1024)
            ->assertJsonPath("limits.{$subscription->uuid}.storage_mb", 15360);
    }

    public function test_an_unknown_plan_is_refused(): void
    {
        $this->hostCalls();
        $this->signInWithGoogle();
        $this->post('/services/clinic-system/subscribe', ['business_name' => 'Shifa', 'subdomain' => 'shifa-clinic', 'plan' => 'free-forever'])->assertSessionHasErrors('plan');
        $this->assertSame(0, SystemSubscription::count());
    }

    public function test_changing_the_plan_changes_the_limits_now_and_the_price_from_the_next_bill(): void
    {
        $subscription = $this->subscribe();
        $this->payFirstMonth($subscription);
        $subscription->forceFill(['status' => SystemSubscription::LIVE])->save();

        $this->post('/services/clinic-system/subscribe/plan', ['plan' => 'pro'])->assertSessionHas('subscription_notice');

        $this->assertSame('pro', $subscription->refresh()->plan);
        $this->assertSame('600.00', (string) $subscription->clientSystem->monthly_price);
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonPath("limits.{$subscription->uuid}.users", 10);
        $this->travel(1)->months();
        Artisan::call('client-systems:bill');
        $this->assertSame(600.0, (float) $subscription->clientSystem->bills()->latest('id')->first()->invoice->unpaid);
    }

    public function test_node_systems_are_not_rented_yet(): void
    {
        SoftwareProduct::create(['slug' => 'ai-chatbot-system', 'name_en' => 'Chatbot', 'name_ar' => 'شات', 'price' => 5000, 'currency' => 'EGP', 'is_active' => true]);
        $this->hostCalls();
        $this->get('/services/ai-chatbot-system')->assertOk()->assertDontSee('/services/ai-chatbot-system/subscribe');
    }

    public function test_a_free_week_makes_the_copy_with_no_invoice_and_bills_when_it_ends(): void
    {
        $this->hostCalls();
        $this->signInWithGoogle()->forceFill(['currency_id' => $this->egp->id])->save();
        $this->get('/services/clinic-system/subscribe')->assertSee(__('builder.subscription.try', ['days' => 7]));

        $this->post('/services/clinic-system/subscribe', ['business_name' => 'Shifa Clinic', 'subdomain' => 'shifa-clinic', 'plan' => 'pro', 'trial' => '1'])
            ->assertRedirect('/services/clinic-system/subscribe');
        $subscription = SystemSubscription::latest('id')->firstOrFail();

        $this->assertTrue($subscription->onTrial());
        $this->assertSame(0, Invoice::count());
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonPath('start.0.uuid', $subscription->uuid)->assertJsonPath("limits.{$subscription->uuid}.plan", 'pro');

        $subscription->forceFill(['status' => SystemSubscription::LIVE])->save();
        $this->travel(7 * 24 * 60 + 1)->minutes();
        Artisan::call('client-systems:bill');
        $system = $subscription->clientSystem->fresh();
        $this->assertSame(600.0, (float) $system->bills()->sole()->invoice->total());
        // unpaid after the free week: the copy stays and shows the pay screen, the data is kept
        $this->assertSame(SystemStatus::LOCKED, SystemStatus::of($system, now())->state);
        $this->getJson('/api/saas-host/subscriptions', $this->host())->assertJsonPath('keep.0', $subscription->uuid);
    }

    public function test_the_free_week_is_given_once_per_account_and_system(): void
    {
        $this->hostCalls();
        $this->signInWithGoogle()->forceFill(['currency_id' => $this->egp->id])->save();
        $this->post('/services/clinic-system/subscribe', ['business_name' => 'Shifa Clinic', 'subdomain' => 'shifa-clinic', 'plan' => 'basic', 'trial' => '1']);
        $this->post('/services/clinic-system/subscribe/end');

        $this->post('/services/clinic-system/subscribe', ['business_name' => 'Shifa Again', 'subdomain' => 'shifa-again', 'plan' => 'basic', 'trial' => '1'])
            ->assertSessionHas('subscription_error', __('builder.subscription.trial_used'));
        $this->assertSame(1, SystemSubscription::count());
        $this->get('/services/clinic-system/subscribe')->assertDontSee(__('builder.subscription.try', ['days' => 7]));
    }

    private function admin(): \App\Models\User
    {
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $admin = \App\Models\User::factory()->create(['onboarding_completed' => true, 'email_verified_at' => now()]);
        $admin->assignRole('admin');

        return $admin;
    }
}
