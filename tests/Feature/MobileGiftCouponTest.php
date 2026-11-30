<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;
use App\Services\GiftCoupons;
use App\Services\MobileSignIn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MobileGiftCouponTest extends TestCase
{
    use RefreshDatabase;

    private int $egp;

    protected function setUp(): void
    {
        parent::setUp();
        $usd = (int) Currency::firstOrCreate(['currency' => 'USD'], ['symbol' => '$'])->id;
        $this->egp = (int) Currency::firstOrCreate(['currency' => 'EGP'], ['symbol' => 'EGP'])->id;
        foreach ([[$usd, $this->egp, 50], [$this->egp, $usd, 0.02]] as [$from, $to, $rate]) {
            CurrenciesExchange::create(['currency1' => $from, 'currency2' => $to, 'rate' => $rate, 'date_string' => now()->toDateString()]);
        }
    }

    private function client(): User
    {
        return User::factory()->create(['currency_id' => $this->egp, 'email_verified_at' => now(), 'onboarding_completed' => true]);
    }

    /** @return array<string, string> */
    private function bearer(User $user): array
    {
        $this->app['auth']->forgetGuards();

        return ['Authorization' => 'Bearer '.app(MobileSignIn::class)->token($user, 'test'), 'Accept-Language' => 'en'];
    }

    private function invoice(User $owner, float $amount): Invoice
    {
        $invoice = Invoice::create(['uuid' => (string) Str::uuid(), 'user_id' => $owner->id, 'currency_id' => $this->egp, 'status' => 'unpaid']);
        InvoiceItem::create(['invoice_id' => $invoice->id, 'item_title' => 'Website', 'qty' => 1, 'amount' => $amount]);
        $invoice->refresh()->save();

        return $invoice->refresh();
    }

    public function test_opening_the_app_gives_one_coupon_a_week_and_a_new_one_after_it_ends(): void
    {
        $headers = $this->bearer($this->client());

        $first = $this->getJson('/api/mobile/coupon', $headers)->assertOk()->assertJsonPath('coupon.percent', 5)
            ->assertJsonPath('coupon.usable', true)->json('coupon.code');
        $this->assertSame($first, $this->getJson('/api/mobile/coupon', $headers)->json('coupon.code'));

        $this->travel(8)->days();
        $this->assertNotSame($first, $this->getJson('/api/mobile/coupon', $headers)->assertJsonPath('coupon.usable', true)->json('coupon.code'));
        $this->assertSame(2, Coupon::count());
    }

    public function test_the_admin_gets_no_coupon(): void
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = $this->client();
        $admin->assignRole('admin');

        $this->getJson('/api/mobile/coupon', $this->bearer($admin))->assertOk()->assertJsonPath('coupon', null);
        $this->assertSame(0, Coupon::count());
    }

    public function test_the_coupon_lowers_one_invoice_once_and_only_for_its_owner(): void
    {
        $client = $this->client();
        $first = $this->invoice($client, 1000);
        $second = $this->invoice($client, 1000);
        $stranger = $this->bearer($this->client());
        $this->postJson("/api/mobile/invoices/{$first->uuid}/coupon", [], $stranger)->assertNotFound();

        $headers = $this->bearer($client);
        $this->getJson('/api/mobile/coupon', $headers);
        $this->getJson("/api/mobile/invoices/{$first->uuid}", $headers)->assertJsonPath('gift_discount', 50);
        $this->postJson("/api/mobile/invoices/{$first->uuid}/coupon", [], $headers)->assertOk()->assertJsonPath('saved', 50);
        $this->assertEquals(950, (float) $first->refresh()->unpaid_total());
        $this->postJson("/api/mobile/invoices/{$second->uuid}/coupon", [], $headers)->assertStatus(422);
        $this->assertEquals(1000, (float) $second->refresh()->unpaid_total());
    }

    public function test_the_discount_stops_at_the_maximum(): void
    {
        $client = $this->client();
        $invoice = $this->invoice($client, 100000);
        app(GiftCoupons::class)->current($client);

        $this->assertEquals(500, app(GiftCoupons::class)->applyToInvoice($client, $invoice));
    }

    public function test_an_unpaid_invoice_loses_the_discount_when_the_coupon_ends(): void
    {
        $client = $this->client();
        $unpaid = $this->invoice($client, 1000);
        $gifts = app(GiftCoupons::class);
        $gifts->current($client);
        $gifts->applyToInvoice($client, $unpaid);

        $this->assertSame(0, $gifts->releaseUnpaid());
        $this->travel(8)->days();
        $this->assertSame(0, Artisan::call('gifts:release'));
        $this->assertEquals(1000, (float) $unpaid->refresh()->unpaid_total());
        $this->assertSame(0, $gifts->releaseUnpaid());
    }

    public function test_a_paid_invoice_keeps_the_discount(): void
    {
        $client = $this->client();
        $invoice = $this->invoice($client, 1000);
        $gifts = app(GiftCoupons::class);
        $gifts->current($client);
        $gifts->applyToInvoice($client, $invoice);
        $client->forceFill(['user_balance' => 950])->saveQuietly();
        $invoice->refresh()->bill_invoice();

        $this->travel(8)->days();
        $this->assertSame(0, $gifts->releaseUnpaid());
        $this->assertSame('paid', $invoice->refresh()->status);
        $this->assertEquals(0, (float) $client->refresh()->user_balance);
    }

    public function test_a_big_top_up_earns_extra_money_once(): void
    {
        $client = $this->client();
        $gifts = app(GiftCoupons::class);
        $gifts->current($client);

        $gifts->rewardTopUp($client, 100, $this->egp);
        $this->assertEquals(0, (float) $client->refresh()->user_balance);
        $gifts->rewardTopUp($client, 2000, $this->egp);
        $gifts->rewardTopUp($client, 2000, $this->egp);
        $this->assertEquals(100, (float) $client->refresh()->user_balance);
        $this->assertEquals(0, (float) $client->total_paid);
    }

    public function test_another_client_cannot_use_the_code(): void
    {
        $owner = $this->client();
        $coupon = app(GiftCoupons::class)->current($owner);

        $this->assertTrue($coupon->belongsToOther($this->client()));
        $this->assertFalse($coupon->belongsToOther($owner));
    }
}
