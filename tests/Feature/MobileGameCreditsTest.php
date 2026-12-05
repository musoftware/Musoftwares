<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AdminSettings;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\GameCreditPurchase;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MobileSignIn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Phone games buy hint credit packs with the user's website wallet balance. */
class MobileGameCreditsTest extends TestCase
{
    use RefreshDatabase;

    private const REQUEST_ID = '6f1c2b3a-4d5e-4f60-8a7b-9c0d1e2f3a4b';

    private int $usd;

    private int $egp;

    protected function setUp(): void
    {
        parent::setUp();
        $this->usd = (int) Currency::firstOrCreate(['currency' => 'USD'], ['symbol' => '$', 'string_format' => '$%v'])->id;
        $this->egp = (int) Currency::firstOrCreate(['currency' => 'EGP'], ['symbol' => 'EGP', 'string_format' => 'E£%v'])->id;
        AdminSettings::updateOrCreate(['setting_key' => 'business_currency'], ['setting_value' => (string) $this->egp]);
        AdminSettings::updateOrCreate(['setting_key' => 'exchange_update_date'], ['setting_value' => now()->toDateString()]);
        foreach ([[$this->usd, $this->egp, 50], [$this->egp, $this->usd, 0.02]] as [$from, $to, $rate]) {
            CurrenciesExchange::create(['currency1' => $from, 'currency2' => $to, 'rate' => $rate, 'date_string' => now()->toDateString()]);
        }
    }

    private function player(float $balance, ?int $currencyId = null): User
    {
        $user = User::factory()->create(['currency_id' => $currencyId ?? $this->egp, 'email_verified_at' => now(), 'onboarding_completed' => true]);
        $user->add_balance($balance, 'Top up', 'received');

        return $user->refresh();
    }

    /** @return array<string, string> */
    private function bearer(User $user): array
    {
        $this->app['auth']->forgetGuards();

        return ['Authorization' => 'Bearer '.app(MobileSignIn::class)->token($user, 'test')];
    }

    private function buy(User $user, string $pack = 'small', string $requestId = self::REQUEST_ID): TestResponse
    {
        return $this->postJson("/api/mobile/games/fanar/credit-packs/{$pack}/buy", ['request_id' => $requestId], $this->bearer($user));
    }

    public function test_it_lists_the_packs_with_the_wallet_balance_in_the_pack_currency(): void
    {
        $this->getJson('/api/mobile/games/fanar/credit-packs', $this->bearer($this->player(123.5)))
            ->assertOk()
            ->assertExactJson([
                'game' => 'fanar',
                'currency' => 'EGP',
                'wallet_balance' => '123.50',
                'packs' => [['id' => 'small', 'credits' => 20, 'price' => '10.00'], ['id' => 'big', 'credits' => 60, 'price' => '25.00']],
            ]);
    }

    public function test_a_wallet_in_another_currency_is_shown_and_charged_at_todays_rate(): void
    {
        $user = $this->player(2, $this->usd);

        $this->getJson('/api/mobile/games/fanar/credit-packs', $this->bearer($user))->assertOk()->assertJsonPath('wallet_balance', '100.00');
        $this->buy($user)->assertOk()->assertJsonPath('wallet_balance', '90.00');
        $this->assertEquals(1.8, (float) $user->refresh()->user_balance);
    }

    public function test_buying_charges_the_wallet_and_records_the_purchase(): void
    {
        $user = $this->player(123.5);

        $response = $this->buy($user)->assertOk();

        $purchase = GameCreditPurchase::sole();
        $response->assertExactJson(['purchase_id' => $purchase->id, 'credits' => 20, 'wallet_balance' => '113.50']);
        $this->assertEquals(113.5, (float) $user->refresh()->user_balance);
        $this->assertSame(['fanar', 'small', 20, '10.00', 'EGP', self::REQUEST_ID], [$purchase->game, $purchase->pack, $purchase->credits, $purchase->amount, $purchase->currency, $purchase->request_id]);
        $charge = Transaction::findOrFail($purchase->transaction_id);
        $this->assertSame('فنار: 20 حل', $charge->reason);
        $this->assertEquals(-10, (float) $charge->amount);
    }

    public function test_the_same_request_id_twice_charges_once(): void
    {
        $user = $this->player(50);

        $first = $this->buy($user, 'big')->assertOk()->json();
        $second = $this->buy($user, 'big')->assertOk()->json();

        $this->assertSame($first['purchase_id'], $second['purchase_id']);
        $this->assertSame('25.00', $second['wallet_balance']);
        $this->assertSame(1, GameCreditPurchase::count());
        $this->assertEquals(25, (float) $user->refresh()->user_balance);
        $this->buy($user, 'small')->assertStatus(422);
    }

    public function test_not_enough_balance_answers_402_in_arabic_and_charges_nothing(): void
    {
        $user = $this->player(5);

        $this->buy($user)->assertStatus(402)->assertJsonPath('message', __('game_credits.not_enough', [], 'ar'));

        $this->assertSame(0, GameCreditPurchase::count());
        $this->assertEquals(5, (float) $user->refresh()->user_balance);
    }

    public function test_unknown_game_or_pack_is_404_and_a_bad_request_id_is_422(): void
    {
        $user = $this->player(100);

        $this->getJson('/api/mobile/games/other/credit-packs', $this->bearer($user))->assertNotFound();
        $this->getJson('/api/mobile/games/fanar.packs/credit-packs', $this->bearer($user))->assertNotFound();
        $this->postJson('/api/mobile/games/other/credit-packs/small/buy', ['request_id' => self::REQUEST_ID], $this->bearer($user))->assertNotFound();
        $this->buy($user, 'huge')->assertNotFound();
        $this->buy($user, 'small', 'not-a-uuid')->assertStatus(422);
        $this->assertSame(0, GameCreditPurchase::count());
    }

    public function test_a_guest_gets_401(): void
    {
        $this->getJson('/api/mobile/games/fanar/credit-packs')->assertUnauthorized();
        $this->postJson('/api/mobile/games/fanar/credit-packs/small/buy', ['request_id' => self::REQUEST_ID])->assertUnauthorized();
    }

    public function test_the_website_hands_the_sign_in_code_back_to_fanar(): void
    {
        $user = User::factory()->create();
        $verifier = str_repeat('f', 64);
        $challenge = MobileSignIn::challengeOf($verifier);

        $this->actingAs($user)->get("/mobile/connect?app=Fanar&challenge={$challenge}")->assertOk();
        $location = (string) $this->actingAs($user)->post('/mobile/connect', ['challenge' => $challenge, 'app' => 'Fanar'])->headers->get('Location');
        $this->assertStringStartsWith('musoftwares-fanar://auth?code=', $location);

        $code = substr($location, strlen('musoftwares-fanar://auth?code='));
        $this->postJson('/api/mobile/token', ['code' => $code, 'verifier' => $verifier, 'device_name' => 'Fanar'])->assertOk()->assertJsonStructure(['token']);
    }

    public function test_dawwar_sells_its_own_packs_and_gets_its_sign_in_code(): void
    {
        $user = $this->player(30);
        $this->getJson('/api/mobile/games/dawwar/credit-packs', $this->bearer($user))->assertOk()->assertJsonPath('game', 'dawwar');
        $this->postJson('/api/mobile/games/dawwar/credit-packs/small/buy', ['request_id' => self::REQUEST_ID], $this->bearer($user))->assertOk()->assertJsonPath('credits', 20);
        $this->assertSame('dawwar', GameCreditPurchase::firstOrFail()->game);

        $challenge = MobileSignIn::challengeOf(str_repeat('d', 64));
        $location = (string) $this->actingAs($user)->post('/mobile/connect', ['challenge' => $challenge, 'app' => 'Dawwar'])->headers->get('Location');
        $this->assertStringStartsWith('musoftwares-dawwar://auth?code=', $location);
    }
}
