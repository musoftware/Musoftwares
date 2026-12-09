<?php

namespace Tests\Feature\Admin;

use App\Models\Currency;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;
use App\Notifications\TaskRatingRequestNotification;
use App\Services\ServicePricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ServicePricingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $client;

    private Currency $usd;

    private InvoiceItem $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->usd = Currency::firstOrCreate(['currency' => 'USD'], ['symbol' => '$', 'string_format' => '$:value', 'exchange_rate' => 1.0]);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'client']);

        $this->admin = User::factory()->create(['onboarding_completed' => true]);
        $this->admin->assignRole('admin');

        // The client's own rate: 100 USD an hour.
        $this->client = User::factory()->create([
            'currency_id' => $this->usd->id,
            'hour_rate' => 100,
            'hour_rate_currency_id' => $this->usd->id,
            'enable_custom_hour_rate' => true,
            'onboarding_completed' => true,
        ]);
        $this->client->assignRole('client');

        $this->item = $this->newTask();
    }

    private function newTask(): InvoiceItem
    {
        $invoice = Invoice::create(['user_id' => $this->client->id, 'currency_id' => $this->usd->id, 'status' => 'unpaid']);

        return InvoiceItem::create(['invoice_id' => $invoice->id, 'item_title' => 'Add backoffice', 'item_type' => 'timer', 'amount' => 0]);
    }

    /** Saves one 6-minute session worth 10 USD of real time. */
    private function saveSixMinutes(): void
    {
        $this->actingAs($this->admin)->post(route('admin.invoices.timer-details.store', $this->item->id), [
            'reason' => 'Add backoffice',
            'sessions' => [['start_date' => '2026-11-21 13:29:00', 'end_date' => '2026-11-21 13:35:00', 'amount' => 10]],
        ])->assertRedirect();
    }

    private function approve(float $price): void
    {
        $this->actingAs($this->admin)->post(route('admin.invoices.timer-details.approve-price', $this->item->id), [
            'price' => $price,
            'market_minutes' => 120,
        ])->assertRedirect();
    }

    private function billed(): float
    {
        return (float) $this->item->timers()->sum('amount');
    }

    public function test_saving_stores_only_the_real_sessions(): void
    {
        $this->saveSixMinutes();

        $this->assertEqualsWithDelta(10.0, $this->billed(), 0.001);
        $this->assertSame(0, $this->item->timers()->where('is_service_adjustment', true)->count());
    }

    public function test_approving_a_higher_price_adds_one_price_line(): void
    {
        $this->saveSixMinutes();

        $this->approve(200);

        $this->assertEqualsWithDelta(200.0, $this->billed(), 0.001);
        $this->assertEqualsWithDelta(190.0, (float) $this->item->timers()->where('is_service_adjustment', true)->value('amount'), 0.001);
        $this->assertSame(120, $this->item->refresh()->market_minutes);
    }

    public function test_approving_a_lower_price_adds_a_discount_line(): void
    {
        $this->saveSixMinutes();

        $this->approve(6);

        $this->assertEqualsWithDelta(6.0, $this->billed(), 0.001);
    }

    public function test_approving_again_replaces_the_price_line(): void
    {
        $this->saveSixMinutes();

        $this->approve(200);
        $this->approve(50);

        $this->assertEqualsWithDelta(50.0, $this->billed(), 0.001);
        $this->assertSame(1, $this->item->timers()->where('is_service_adjustment', true)->count());
    }

    public function test_the_ai_facts_describe_the_task(): void
    {
        $this->newTask()->forceFill(['client_rating' => 5])->save();
        $this->saveSixMinutes();

        $facts = ServicePricing::facts($this->item->fresh());

        $this->assertSame('Add backoffice', $facts['task_title']);
        $this->assertSame(6, $facts['worked_minutes']);
        $this->assertSame(15, $facts['setup_minutes']);
        $this->assertEqualsWithDelta(10.0, $facts['sessions_total'], 0.001);
        $this->assertEqualsWithDelta(100.0, $facts['hour_rate'], 0.001);
        $this->assertEquals(5, $facts['client_average_rating']);
    }

    public function test_the_page_shows_the_approved_price_line(): void
    {
        $this->saveSixMinutes();
        $this->approve(200);

        $this->actingAs($this->admin)->get(route('admin.invoices.timer-details', $this->item->id))
            ->assertInertia(fn ($page) => $page
                ->has('timers', 1)
                ->where('approved_adjustment', 190));
    }

    public function test_the_ai_price_says_so_when_no_key_is_set(): void
    {
        config(['services.anthropic.key' => null]);

        $this->actingAs($this->admin)->postJson(route('admin.invoices.timer-details.ai-price', $this->item->id))
            ->assertStatus(503);
    }

    public function test_the_page_sends_session_times_in_utc_so_saved_drafts_are_recognised(): void
    {
        // The browser sends UTC ISO times; a Cairo browser would show 15:29 for this one.
        $this->actingAs($this->admin)->post(route('admin.invoices.timer-details.store', $this->item->id), [
            'reason' => 'Add backoffice',
            'sessions' => [['start_date' => '2026-11-21T13:29:00.000Z', 'end_date' => '2026-11-21T13:35:00.000Z', 'amount' => 10]],
        ])->assertRedirect();

        $this->actingAs($this->admin)->get(route('admin.invoices.timer-details', $this->item->id))
            ->assertInertia(fn ($page) => $page
                ->where('timers.0.start_date', '2026-11-21T13:29:00Z')
                ->where('timers.0.end_date', '2026-11-21T13:35:00Z'));
    }

    public function test_the_admin_emails_the_client_a_rating_link(): void
    {
        Notification::fake();

        $this->actingAs($this->admin)->post(route('admin.invoices.timer-details.ask-rating', $this->item->id))->assertRedirect();

        $this->item->refresh();
        $this->assertSame(32, strlen($this->item->rating_token));
        $this->assertNotNull($this->item->rating_requested_at);
        Notification::assertSentTo($this->client, TaskRatingRequestNotification::class);
    }

    public function test_the_client_rates_the_task_from_the_link(): void
    {
        $this->item->forceFill(['rating_token' => str_repeat('a', 32)])->save();

        $this->get(route('task-rating.show', str_repeat('a', 32)))->assertOk()
            ->assertInertia(fn ($page) => $page->component('Guest/TaskRating')->where('task.title', 'Add backoffice'));
        $this->post(route('task-rating.store', str_repeat('a', 32)), ['rating' => 5, 'note' => 'Fast and clean'])->assertRedirect();

        $this->item->refresh();
        $this->assertSame(5, $this->item->client_rating);
        $this->assertSame('Fast and clean', $this->item->client_rating_note);
    }

    public function test_a_wrong_rating_link_is_not_found(): void
    {
        $this->get(route('task-rating.show', str_repeat('b', 32)))->assertNotFound();
        $this->post(route('task-rating.store', str_repeat('b', 32)), ['rating' => 5])->assertNotFound();
    }
}
