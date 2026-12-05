<?php

namespace Tests\Feature;

use App\Models\SerialDevice;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use App\Models\User;
use App\Services\MobileSignIn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Tests\Feature\Concerns\SeedsUsdEgpRates;
use Tests\TestCase;

/** The offline phone apps sign in with the website account; the license belongs to the account. */
class PhoneAppAccountLicenseTest extends TestCase
{
    use RefreshDatabase;
    use SeedsUsdEgpRates;

    private const PROGRAM = 'Kashkol';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        SoftwareProduct::where('slug', 'debt-book-app')->update(['is_active' => true]);
        // the paid path, kept for when the owner sells app subscriptions; the apps start free
        SerialSoftware::where('name', self::PROGRAM)->update(['requires_payment' => true, 'price' => 300, 'trial_enabled' => true, 'trial_days' => 3]);
        SoftwareProduct::where('slug', 'debt-book-app')->update(['serial_software_id' => SerialSoftware::where('name', self::PROGRAM)->value('id')]);
    }

    public function test_a_free_app_works_for_any_signed_in_account_on_any_number_of_phones(): void
    {
        SerialSoftware::where('name', self::PROGRAM)->update(['requires_payment' => false]);
        Sanctum::actingAs(User::factory()->create());

        foreach (['MOB-PHONE-0001', 'MOB-PHONE-0002', 'MOB-PHONE-0003'] as $phone) {
            $this->check($phone)->assertOk()->assertJson(['status' => 'active', 'reason' => null, 'purchase_url' => null, 'can_claim_trial' => false]);
        }
    }

    public function test_each_check_saves_which_account_uses_the_phone(): void
    {
        SerialSoftware::where('name', self::PROGRAM)->update(['requires_payment' => false]);
        $first = User::factory()->create();
        $second = User::factory()->create();

        Sanctum::actingAs($first);
        $this->check('MOB-PHONE-0001')->assertOk();
        $this->assertSame($first->id, $this->phone('MOB-PHONE-0001')->user_id);

        Sanctum::actingAs($second);
        $this->check('MOB-PHONE-0001')->assertOk();
        $this->assertSame($second->id, $this->phone('MOB-PHONE-0001')->user_id);
    }

    public function test_a_phone_the_admin_blocked_stays_off_on_a_free_app(): void
    {
        SerialSoftware::where('name', self::PROGRAM)->update(['requires_payment' => false]);
        Sanctum::actingAs(User::factory()->create());
        $this->check('MOB-PHONE-0001')->assertOk();
        $this->phone('MOB-PHONE-0001')->update(['status' => SerialDevice::STATUS_BLOCKED]);

        $this->check('MOB-PHONE-0001')->assertOk()->assertJson(['status' => 'inactive', 'reason' => 'blocked', 'purchase_url' => null, 'can_claim_trial' => false]);
        $this->assertSame(SerialDevice::STATUS_BLOCKED, $this->phone('MOB-PHONE-0001')->status);
        $this->check('MOB-PHONE-0002')->assertJson(['status' => 'active']);
    }

    public function test_a_blocked_phone_stays_off_even_with_a_paid_license(): void
    {
        $user = User::factory()->create();
        $this->buy($user);
        Sanctum::actingAs($user);
        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'active']);
        $this->phone('MOB-PHONE-0001')->update(['status' => SerialDevice::STATUS_BLOCKED]);

        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'inactive', 'reason' => 'blocked']);
    }

    public function test_a_paid_app_stays_free_for_everyone_until_the_free_period_ends(): void
    {
        $until = now()->addDays(10)->endOfDay();
        SerialSoftware::where('name', self::PROGRAM)->update(['free_until' => $until, 'trial_enabled' => false]);
        SoftwareProduct::where('slug', 'debt-book-app')->update(['serial_software_id' => null]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'active', 'expires_at' => $until->toIso8601String()]);

        $this->travelTo($until->copy()->addMinute());
        $answer = $this->check('MOB-PHONE-0001')->assertJson(['status' => 'inactive'])->json();
        // with a price and a period, the app pays online (PhoneAppPaidPartTest covers the payment)
        $this->assertStringContainsString('/phone-apps/pay/', $answer['purchase_url']);
    }

    public function test_a_paid_app_with_no_price_asks_on_whatsapp(): void
    {
        SerialSoftware::where('name', self::PROGRAM)->update(['price' => null, 'trial_enabled' => false]);
        SoftwareProduct::where('slug', 'debt-book-app')->update(['serial_software_id' => null]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $answer = $this->check('MOB-PHONE-0001')->assertJson(['status' => 'inactive'])->json();
        $this->assertStringStartsWith('https://wa.me/', $answer['purchase_url']);
        $this->assertStringContainsString(rawurlencode($user->email), $answer['purchase_url']);
    }

    public function test_a_subscription_longer_than_the_free_period_is_the_end_the_phone_sees(): void
    {
        SerialSoftware::where('name', self::PROGRAM)->update(['free_until' => now()->addDays(10)]);
        $user = User::factory()->create();
        $this->buy($user);
        Sanctum::actingAs($user);

        $answer = $this->check('MOB-PHONE-0001')->assertJson(['status' => 'active'])->json();
        $this->assertTrue(now()->addMonths(11)->lessThan($answer['expires_at']));
    }

    private function phone(string $device): SerialDevice
    {
        return SerialDevice::where('device_id', $device)->where('serial_software_id', SerialSoftware::where('name', self::PROGRAM)->value('id'))->firstOrFail();
    }

    private function check(string $device, array $extra = []): TestResponse
    {
        return $this->postJson('/api/mobile/phone-apps/license', ['program_name' => self::PROGRAM, 'device_id' => $device, 'machine_name' => 'samsung SM-A155F', 'os_version' => 'Android 14', ...$extra]);
    }

    private function buy(User $user, int $phones = 1): void
    {
        SerialSoftwareLicense::create([
            'user_id' => $user->id, 'serial_software_id' => SerialSoftware::where('name', self::PROGRAM)->value('id'),
            'status' => SerialSoftwareLicense::STATUS_ACTIVE, 'expires_at' => now()->addYear(), 'max_devices' => $phones,
        ]);
    }

    public function test_an_account_without_a_license_gets_the_buy_link_and_the_trial(): void
    {
        Sanctum::actingAs($user = User::factory()->create());

        $this->check('MOB-PHONE-0001')->assertOk()->assertJson([
            'status' => 'inactive', 'user_email' => $user->email, 'can_claim_trial' => true, 'trial_days' => 3,
            'purchase_url' => SoftwareProduct::where('slug', 'debt-book-app')->first()->purchaseUrl('MOB-PHONE-0001'),
        ]);
    }

    public function test_a_bought_license_works_on_one_phone_and_moves_only_when_asked(): void
    {
        Sanctum::actingAs($user = User::factory()->create());
        $this->buy($user);

        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'active', 'reason' => null, 'purchase_url' => null]);
        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'active']);
        $this->check('MOB-PHONE-0002')->assertJson(['status' => 'inactive', 'reason' => 'device_limit']);

        $this->check('MOB-PHONE-0002', ['take_over' => true])->assertJson(['status' => 'active']);
        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'inactive', 'reason' => 'device_limit']);
    }

    public function test_the_admin_can_allow_more_phones(): void
    {
        Sanctum::actingAs($user = User::factory()->create());
        $this->buy($user, phones: 2);

        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'active']);
        $this->check('MOB-PHONE-0002')->assertJson(['status' => 'active']);
        $this->check('MOB-PHONE-0003')->assertJson(['status' => 'inactive', 'reason' => 'device_limit']);
    }

    public function test_an_ended_license_stops_the_app(): void
    {
        Sanctum::actingAs($user = User::factory()->create());
        $this->buy($user);
        SerialSoftwareLicense::query()->update(['expires_at' => now()->subDay()]);

        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'inactive']);
    }

    public function test_a_trial_claimed_on_the_phone_counts_until_it_ends(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/serial/device/claim-trial', ['program_name' => self::PROGRAM, 'device_id' => 'MOB-PHONE-0001'])->assertOk();

        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'active', 'can_claim_trial' => false]);
        $this->travel(4)->days();
        $this->check('MOB-PHONE-0001')->assertJson(['status' => 'inactive', 'can_claim_trial' => false]);
    }

    public function test_only_signed_in_accounts_and_only_our_phone_apps(): void
    {
        $this->check('MOB-PHONE-0001')->assertUnauthorized();

        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/mobile/phone-apps/license', ['program_name' => 'GridReader', 'device_id' => 'MOB-PHONE-0001'])->assertNotFound();
    }

    public function test_the_website_hands_the_sign_in_code_back_to_the_app_that_asked(): void
    {
        $user = User::factory()->create();
        $verifier = str_repeat('a', 64);
        $challenge = MobileSignIn::challengeOf($verifier);

        $this->actingAs($user)->get("/mobile/connect?app=Kashkol&challenge={$challenge}")->assertOk()->assertSee('name="app" value="Kashkol"', false);
        $location = $this->actingAs($user)->post('/mobile/connect', ['challenge' => $challenge, 'app' => 'Kashkol'])->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith('musoftwares-kashkol://auth?code=', $location);

        $this->actingAs($user)->post('/mobile/connect', ['challenge' => $challenge, 'app' => 'SomeOtherApp'])->assertSessionHasErrors('app');
    }
}
