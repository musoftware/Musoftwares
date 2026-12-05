<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\PhoneAppPayment;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Tests\Feature\Concerns\SeedsUsdEgpRates;
use Tests\TestCase;

/** A paid part of a free app (downloads in the IPTV app): paid online by the month, through a signed link and an invoice. */
class PhoneAppPaidPartTest extends TestCase
{
    use RefreshDatabase;
    use SeedsUsdEgpRates;

    private const PART = 'ForgaDownloads';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
    }

    public function test_the_seeder_makes_the_paid_part_at_25_pounds_a_month(): void
    {
        $part = SerialSoftware::where('name', self::PART)->firstOrFail();

        $this->assertTrue($part->requires_payment);
        $this->assertSame(25.0, (float) $part->price);
        $this->assertSame(SerialSoftware::CYCLE_MONTHLY, $part->billing_cycle);
    }

    public function test_without_a_subscription_the_app_gets_a_pay_link_not_whatsapp(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $answer = $this->check()->assertOk()->assertJson(['status' => 'inactive', 'price' => 25]);

        $this->assertStringContainsString('/phone-apps/pay/', $answer->json('purchase_url'));
        $this->assertStringContainsString('signature=', $answer->json('purchase_url'));
    }

    public function test_the_pay_link_makes_one_invoice_and_opens_its_pay_page(): void
    {
        $user = $this->egpUser();
        $link = $this->linkFor($user);

        $this->get($link)->assertRedirectContains('/guest/invoices/');
        $this->get($link)->assertRedirectContains('/guest/invoices/');

        $this->assertSame(1, PhoneAppPayment::where('user_id', $user->id)->count());
        $this->assertSame(25.0, (float) Invoice::where('user_id', $user->id)->sole()->total());
    }

    public function test_a_changed_link_is_refused(): void
    {
        $this->get($this->linkFor($this->egpUser()).'x')->assertForbidden();
    }

    public function test_paying_turns_downloads_on_for_a_month_and_paying_again_adds_a_month(): void
    {
        $user = $this->egpUser();
        Sanctum::actingAs($user);

        $this->payOnce($user);
        $this->check()->assertJson(['status' => 'active']);
        $first = $this->license($user)->expires_at;
        $this->assertTrue($first->between(now()->addMonth()->subMinute(), now()->addMonth()->addMinute()));

        $this->payOnce($user);
        $this->assertTrue($this->license($user)->expires_at->equalTo($first->copy()->addMonthNoOverflow()));

        $this->travel(3)->months();
        $this->check()->assertJson(['status' => 'inactive']);
    }

    public function test_a_paid_invoice_extends_the_license_only_once(): void
    {
        $user = $this->egpUser();
        $invoice = $this->payOnce($user);
        $end = $this->license($user)->expires_at;

        app(\App\Services\Mobile\PhoneAppSubscriptions::class)->applyPaid($invoice);

        $this->assertTrue($this->license($user)->expires_at->equalTo($end));
    }

    private function payOnce(User $user): Invoice
    {
        $this->get($this->linkFor($user));
        $invoice = Invoice::where('user_id', $user->id)->where('status', 'unpaid')->sole();
        $invoice->mark_as_paid();

        return $invoice->fresh();
    }

    private function linkFor(User $user): string
    {
        return app(\App\Services\Mobile\PhoneAppSubscriptions::class)->payLink($user, SerialSoftware::where('name', self::PART)->firstOrFail());
    }

    private function egpUser(): User
    {
        return User::factory()->create(['currency_id' => \App\Models\Currency::resolve('EGP')->id]);
    }

    private function license(User $user): SerialSoftwareLicense
    {
        return SerialSoftwareLicense::where('user_id', $user->id)->where('serial_software_id', SerialSoftware::where('name', self::PART)->value('id'))->sole();
    }

    private function check(): TestResponse
    {
        return $this->postJson('/api/mobile/phone-apps/license', ['program_name' => self::PART, 'device_id' => 'MOB-PHONE-0001']);
    }
}
