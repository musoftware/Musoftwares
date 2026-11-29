<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\Mobile\AdminClientController;
use App\Models\AdminSettings;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PaymentLink;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MobileSignIn;
use App\Support\SiteNav;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\AppBuilder\Models\BuilderProject;
use Modules\AppBuilder\Services\Chat\ChatModel;
use Modules\AppBuilder\Services\Chat\ChatTurn;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MobileAppApiTest extends TestCase
{
    use RefreshDatabase;

    private const USD = 1;

    protected function setUp(): void
    {
        parent::setUp();

        AdminSettings::updateOrCreate(['setting_key' => 'business_currency'], ['setting_value' => (string) self::USD]);
        AdminSettings::updateOrCreate(['setting_key' => 'exchange_update_date'], ['setting_value' => now()->toDateString()]);
        Currency::firstOrCreate(['id' => self::USD], ['currency' => 'USD', 'symbol' => '$', 'string_format' => '$%v']);
        Currency::firstOrCreate(['id' => 2], ['currency' => 'EGP', 'symbol' => 'E£', 'string_format' => 'E£%v']);
        foreach ([[self::USD, self::USD, 1], [self::USD, 2, 50], [2, self::USD, 0.02]] as [$from, $to, $rate]) {
            CurrenciesExchange::create(['currency1' => $from, 'currency2' => $to, 'rate' => $rate, 'date_string' => now()->toDateString()]);
        }
    }

    private function client(array $extra = []): User
    {
        return User::factory()->create($extra + ['currency_id' => self::USD, 'email_verified_at' => now(), 'onboarding_completed' => true]);
    }

    private function admin(): User
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = $this->client();
        $admin->assignRole('admin');

        return $admin;
    }

    /** @return array<string, string> */
    private function bearer(User $user): array
    {
        $this->app['auth']->forgetGuards();

        return ['Authorization' => 'Bearer '.app(MobileSignIn::class)->token($user, 'test'), 'Accept-Language' => 'en'];
    }

    private function invoice(User $owner, float $amount): Invoice
    {
        $invoice = Invoice::create(['uuid' => (string) Str::uuid(), 'user_id' => $owner->id, 'currency_id' => self::USD, 'status' => 'unpaid']);
        InvoiceItem::create(['invoice_id' => $invoice->id, 'item_title' => 'Website', 'qty' => 1, 'amount' => $amount]);
        $invoice->refresh()->save();

        return $invoice->refresh();
    }

    public function test_login_gives_a_token_that_works_until_logout(): void
    {
        $user = $this->client(['email' => 'client@example.com']);

        $token = $this->postJson('/api/mobile/login', ['email' => 'client@example.com', 'password' => 'password', 'device_name' => 'Pixel'])
            ->assertOk()->assertJsonPath('user.id', $user->id)->assertJsonPath('user.is_admin', false)->json('token');
        $headers = ['Authorization' => 'Bearer '.$token];

        $this->getJson('/api/mobile/me', $headers)->assertOk();
        $this->postJson('/api/mobile/logout', [], $headers)->assertOk();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/mobile/me', $headers)->assertUnauthorized();
    }

    public function test_wrong_password_and_blocked_accounts_are_refused(): void
    {
        $this->client(['email' => 'client@example.com']);
        $this->postJson('/api/mobile/login', ['email' => 'client@example.com', 'password' => 'nope', 'device_name' => 'x'])->assertStatus(422);

        $blocked = $this->client();
        $headers = $this->bearer($blocked);
        $blocked->forceFill(['account_status' => 'blocked'])->save();
        $this->getJson('/api/mobile/me', $headers)->assertUnauthorized();
        $this->assertSame(0, $blocked->tokens()->count());
    }

    public function test_website_sign_in_code_needs_the_secret_and_works_once(): void
    {
        $user = $this->client();
        $verifier = Str::random(64);
        $challenge = MobileSignIn::challengeOf($verifier);

        $this->actingAs($user)->get('/mobile/connect?challenge='.$challenge)->assertOk()->assertSee($user->email);
        $location = $this->actingAs($user)->post('/mobile/connect', ['challenge' => $challenge])->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith('musoftwares://auth?code=', $location);
        $code = Str::after($location, 'code=');

        $this->postJson('/api/mobile/token', ['code' => $code, 'verifier' => $verifier, 'device_name' => 'x'])
            ->assertOk()->assertJsonPath('user.id', $user->id);
        $this->postJson('/api/mobile/token', ['code' => $code, 'verifier' => $verifier, 'device_name' => 'x'])->assertStatus(422);

        $second = app(MobileSignIn::class)->issueCode($user, $challenge);
        $this->postJson('/api/mobile/token', ['code' => $second, 'verifier' => Str::random(64), 'device_name' => 'x'])->assertStatus(422);
    }

    public function test_a_client_sees_only_their_own_invoices_and_pays_from_the_wallet(): void
    {
        $user = $this->client();
        $user->add_balance(100, 'Top up', 'received');
        $mine = $this->invoice($user, 40);
        $theirs = $this->invoice($this->client(), 10);
        $headers = $this->bearer($user);

        $this->getJson('/api/mobile/invoices', $headers)->assertOk()
            ->assertJsonCount(1, 'unpaid_invoices')->assertJsonPath('unpaid_invoices.0.uuid', $mine->uuid);
        $this->getJson('/api/mobile/invoices/'.$theirs->uuid, $headers)->assertNotFound();
        $this->postJson("/api/mobile/invoices/{$theirs->uuid}/pay", [], $headers)->assertNotFound();
        $this->getJson('/api/mobile/invoices/'.$mine->uuid, $headers)->assertOk()->assertJsonPath('wallet.due', 40);

        $this->postJson("/api/mobile/invoices/{$mine->uuid}/pay", [], $headers)->assertOk()->assertJsonPath('fully_paid', true);
        $this->assertSame('paid', $mine->refresh()->status);
        $this->assertEquals(60, (float) $user->refresh()->user_balance);
    }

    public function test_the_admin_area_is_closed_to_clients(): void
    {
        $headers = $this->bearer($this->client());
        $target = $this->client();

        $this->getJson('/api/mobile/admin/clients', $headers)->assertForbidden();
        $this->postJson("/api/mobile/admin/clients/{$target->id}/payments", [
            'request_id' => (string) Str::uuid(), 'amount' => 500, 'reason' => 'x', 'pay_invoices' => false,
        ], $headers)->assertForbidden();
        $this->assertSame(0, Transaction::where('user_id', $target->id)->count());
    }

    public function test_admin_creates_an_invoice_and_sees_the_due(): void
    {
        $headers = $this->bearer($this->admin());
        $client = $this->client(['name' => 'Nile Trading']);
        $body = ['request_id' => (string) Str::uuid(), 'items' => [['title' => 'Hosting', 'amount' => 25, 'qty' => 2]]];

        $this->postJson("/api/mobile/admin/clients/{$client->id}/invoices", $body, $headers)->assertCreated()->assertJsonPath('total', 50);
        $this->postJson("/api/mobile/admin/clients/{$client->id}/invoices", $body, $headers)->assertStatus(409);
        $this->assertSame(1, Invoice::where('user_id', $client->id)->count());

        $this->getJson('/api/mobile/admin/clients?filter=due&search=Nile', $headers)->assertOk()
            ->assertJsonPath('total', 1)->assertJsonPath('rows.0.dues.0.amount', 50)->assertJsonPath('rows.0.dues.0.currency', 'USD');
        $this->getJson("/api/mobile/admin/clients/{$client->id}", $headers)->assertOk()->assertJsonPath('dues.0.amount', 50);
        $this->getJson('/api/mobile/admin/overview', $headers)->assertOk()->assertJsonPath('clients_with_dues', 1);
    }

    public function test_received_money_is_recorded_once_and_can_pay_the_open_invoice(): void
    {
        $headers = $this->bearer($this->admin());
        $client = $this->client();
        $invoice = $this->invoice($client, 30);
        $body = ['request_id' => (string) Str::uuid(), 'amount' => 100, 'reason' => 'Cash', 'pay_invoices' => true];

        $this->postJson("/api/mobile/admin/clients/{$client->id}/payments", $body, $headers)->assertCreated()->assertJsonPath('balance', 70);
        $this->postJson("/api/mobile/admin/clients/{$client->id}/payments", $body, $headers)->assertStatus(409);

        $this->assertSame('paid', $invoice->refresh()->status);
        $this->assertEquals(70, (float) $client->refresh()->user_balance);
    }

    public function test_the_due_is_the_unpaid_invoices_minus_the_balance_and_never_below_zero(): void
    {
        $partly = $this->client(['name' => 'Partly']);
        $partly->add_balance(30, 'Cash', 'received');
        $this->invoice($partly, 100);
        $covered = $this->client(['name' => 'Covered']);
        $covered->add_balance(500, 'Cash', 'received');
        $this->invoice($covered, 100);
        $indebt = $this->client(['name' => 'Indebt']);
        $indebt->add_balance(-40, 'Work', 'used');
        $headers = $this->bearer($this->admin());

        $this->getJson("/api/mobile/admin/clients/{$partly->id}", $headers)->assertOk()
            ->assertJsonPath('owed.invoices', 100)->assertJsonPath('owed.balance', 30)->assertJsonPath('owed.due', 70)
            ->assertJsonPath('dues.0.amount', 70);
        $this->getJson("/api/mobile/admin/clients/{$covered->id}", $headers)->assertOk()
            ->assertJsonPath('owed.due', 0)->assertJsonPath('dues', []);
        $this->getJson('/api/mobile/admin/overview', $headers)->assertOk()
            ->assertJsonPath('dues.0.amount', 110)->assertJsonPath('clients_with_dues', 2);
        $names = $this->getJson('/api/mobile/admin/clients?filter=due&sort=name', $headers)->assertOk()->json('rows.*.name');
        $this->assertSame(['Indebt', 'Partly'], $names);

        $this->getJson('/api/mobile/invoices', $this->bearer($partly))->assertOk()
            ->assertJsonPath('total_outstanding', 70)->assertJsonPath('total_invoices', 100);
        $this->getJson('/api/mobile/invoices', $this->bearer($covered))->assertOk()->assertJsonPath('total_outstanding', 0);
    }

    public function test_long_histories_come_in_pages_without_gaps_or_repeats(): void
    {
        $headers = $this->bearer($this->admin());
        $client = $this->client();
        foreach (range(1, 65) as $number) {
            $client->add_balance(1, 'Entry '.$number, 'received');
        }

        $this->getJson("/api/mobile/admin/clients/{$client->id}", $headers)->assertOk()
            ->assertJsonCount(5, 'transactions')->assertJsonPath('transactions_count', 65);
        $seen = [];
        $next = null;
        do {
            $page = $this->getJson("/api/mobile/admin/clients/{$client->id}/transactions".($next ? '?cursor='.$next : ''), $headers)->assertOk();
            $seen = [...$seen, ...array_column($page->json('rows'), 'id')];
            $next = $page->json('next');
        } while ($next !== null);

        $this->assertCount(65, array_unique($seen));
        $this->assertCount(65, $seen);
    }

    public function test_the_client_list_costs_the_same_queries_for_few_or_many_clients(): void
    {
        $headers = $this->bearer($this->admin());
        $count = function () use ($headers): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->getJson('/api/mobile/admin/clients', $headers)->assertOk();
            DB::disableQueryLog();

            return count(DB::getQueryLog());
        };
        $this->invoice($this->client(), 10);
        $count(); // the first request fills the caches
        $few = $count();
        foreach (range(1, 20) as $ignored) {
            $this->invoice($this->client(), 10);
        }

        $this->assertLessThanOrEqual($few, $count());
    }

    public function test_opening_a_client_from_the_app_is_written_to_the_privacy_log(): void
    {
        $client = $this->client();

        $this->getJson("/api/mobile/admin/clients/{$client->id}", $this->bearer($this->admin()))->assertOk();

        $this->assertDatabaseHas('admin_audit_logs', ['target_id' => $client->id]);
    }

    public function test_the_client_list_reads_real_columns_and_finds_a_phone_number(): void
    {
        // SQLite reads an unknown quoted column as plain text, so only this check catches what MySQL refuses
        $this->assertTrue(Schema::hasColumns('users', AdminClientController::COLUMNS));
        $client = $this->client();
        $client->forceFill(['mobile_1' => '01234567890'])->save();

        $this->getJson('/api/mobile/admin/clients?search=0123456', $this->bearer($this->admin()))->assertOk()
            ->assertJsonPath('total', 1)->assertJsonPath('rows.0.whatsapp', '01234567890');
    }

    public function test_admin_creates_and_cancels_a_payment_link(): void
    {
        $headers = $this->bearer($this->admin());

        $response = $this->postJson('/api/mobile/admin/payment-links', ['title' => 'Deposit', 'amount' => 20, 'currency_id' => self::USD], $headers)->assertCreated();
        $link = PaymentLink::findOrFail($response->json('id'));
        $this->assertStringEndsWith('/pay/'.$link->uuid, $response->json('url'));

        $this->postJson("/api/mobile/admin/payment-links/{$link->id}/cancel", [], $headers)->assertOk()->assertJsonPath('status', 'cancelled');
    }

    public function test_ai_chats_need_google_and_stay_private(): void
    {
        $this->getJson('/api/mobile/ai/projects', $this->bearer($this->client()))->assertForbidden()->assertJsonPath('code', 'google_required');

        $user = $this->client();
        $user->forceFill(['provider_id' => 'google-1'])->save();
        $other = $this->client();
        $mine = BuilderProject::create(['uuid' => (string) Str::uuid(), 'user_id' => $user->id, 'locale' => 'en']);
        $theirs = BuilderProject::create(['uuid' => (string) Str::uuid(), 'user_id' => $other->id, 'locale' => 'en']);
        $headers = $this->bearer($user);

        $this->getJson('/api/mobile/ai/projects', $headers)->assertOk()->assertJsonCount(1, 'projects');
        $this->getJson('/api/mobile/ai/projects/'.$mine->uuid, $headers)->assertOk()->assertJsonPath('uuid', $mine->uuid);
        $this->getJson('/api/mobile/ai/projects/'.$theirs->uuid, $headers)->assertNotFound();
    }

    public function test_an_ai_message_sent_from_the_app_opens_a_chat_on_the_account(): void
    {
        // Claude itself is the only part replaced
        $this->app->instance(ChatModel::class, new class implements ChatModel
        {
            public function reply(string $system, array $turns): ChatTurn
            {
                return ChatTurn::fromArray(['reply' => 'Tell me more about your shop.']);
            }
        });
        $user = $this->client();
        $user->forceFill(['provider_id' => 'google-2'])->save();

        $uuid = $this->postJson('/api/mobile/ai/projects', ['text' => 'I need a shop program'], $this->bearer($user))
            ->assertOk()->assertJsonPath('messages.1.text', 'Tell me more about your shop.')->json('uuid');

        $this->assertSame($user->id, BuilderProject::where('uuid', $uuid)->firstOrFail()->user_id);
    }

    public function test_google_sign_in_verifies_the_account_email(): void
    {
        config(['services.google.client_id' => 'client-id', 'services.google.client_secret' => 'secret']);
        $user = $this->client(['email' => 'sara@gmail.com', 'email_verified_at' => null]);
        Http::fake([
            'oauth2.googleapis.com/token' => Http::response(['access_token' => 'token']),
            'www.googleapis.com/oauth2/v3/userinfo' => Http::response(['sub' => '77', 'email' => 'Sara@gmail.com', 'email_verified' => true]),
        ]);

        $this->get('/auth/google/callback?code=abc')->assertRedirect();

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_an_unproven_google_email_does_not_verify_the_account(): void
    {
        config(['services.google.client_id' => 'client-id', 'services.google.client_secret' => 'secret']);
        $user = $this->client(['email' => 'omar@example.com', 'email_verified_at' => null]);
        Http::fake([
            'oauth2.googleapis.com/token' => Http::response(['access_token' => 'token']),
            'www.googleapis.com/oauth2/v3/userinfo' => Http::response(['sub' => '88', 'email' => 'omar@example.com', 'email_verified' => false]),
        ]);

        $this->get('/auth/google/callback?code=abc')->assertRedirect();

        $this->assertNull($user->refresh()->email_verified_at);
    }

    public function test_the_app_does_not_ask_for_more_verification_than_the_website(): void
    {
        $headers = $this->bearer($this->client(['email_verified_at' => null]));

        $this->getJson('/api/mobile/me', $headers)->assertOk()->assertJsonPath('user.email_verified', true);
        $this->getJson('/api/mobile/invoices', $headers)->assertOk();
    }

    public function test_the_invite_tab_gives_both_links_with_a_full_message(): void
    {
        $user = $this->client(['name' => 'Sara Ali']);
        $this->client(['name' => 'Invited Friend', 'email' => 'friend@example.com'])->forceFill(['ref_user_id' => $user->id])->save();

        $data = $this->getJson('/api/mobile/referral', $this->bearer($user))->assertOk()
            ->assertJsonPath('people_count', 1)->assertJsonPath('people.0.name', 'Invited Friend')->json();

        [$site, $ai] = $data['links'];
        $this->assertStringContainsString('/r/sara', $site['url']);
        $this->assertSame($site['url'].'/ai', $ai['url']);
        foreach ($data['links'] as $link) {
            foreach (['ar', 'en'] as $locale) {
                $this->assertStringContainsString($link['url'], $link['messages'][$locale]);
                $this->assertStringContainsString('
', $link['messages'][$locale]);
            }
            $this->assertMatchesRegularExpression('/\p{Arabic}/u', $link['messages']['ar']);
            $this->assertDoesNotMatchRegularExpression('/\p{Arabic}/u', $link['messages']['en']);
        }
        $this->assertStringNotContainsString('friend@example.com', json_encode($data));

        $arabic = $this->getJson('/api/mobile/referral', ['Accept-Language' => 'ar'] + $this->bearer($user))->assertOk()->json('links.0.title');
        $this->assertMatchesRegularExpression('/\p{Arabic}/u', $arabic);
        $this->assertDoesNotMatchRegularExpression('/\p{Arabic}/u', $data['links'][0]['title']);
    }

    public function test_the_web_app_sign_in_returns_to_this_site_only(): void
    {
        $user = $this->client();
        $challenge = MobileSignIn::challengeOf(Str::random(64));

        $this->actingAs($user)->get('/mobile/connect?web=1&challenge='.$challenge)->assertOk()->assertSee('name="web"', false);
        $location = $this->actingAs($user)->post('/mobile/connect', ['challenge' => $challenge, 'web' => '1'])->assertRedirect()->headers->get('Location');

        $this->assertStringStartsWith(url('webapp').'/?code=', $location);
    }

    public function test_the_iphone_card_offers_the_web_app_until_testflight_is_set(): void
    {
        $folder = 'webapp-test-'.Str::random(8);
        File::makeDirectory(public_path($folder));
        File::put(public_path($folder.'/index.html'), 'app');

        try {
            config(['mobile_app.web_app' => $folder, 'mobile_app.testflight_url' => null]);
            $this->get('/download-app?lang=en')->assertOk()->assertSee('Add to Home Screen')->assertSee(url($folder).'/', false);

            config(['mobile_app.testflight_url' => 'https://testflight.apple.com/join/abc123']);
            $this->get('/download-app?lang=en')->assertOk()->assertDontSee('Add to Home Screen')->assertSee('testflight.apple.com/join/abc123', false);
        } finally {
            File::deleteDirectory(public_path($folder));
        }
    }

    public function test_every_footer_offers_the_app(): void
    {
        $this->get('/download-app?lang=en')->assertOk()->assertSee('Download the app')
            ->assertSee('href="/download-app#ios"', false)->assertSee('href="/download-app#android"', false)
            ->assertSee('id="ios"', false)->assertSee('id="android"', false);

        $this->assertSame(['/download-app#ios', '/download-app#android'], array_column(SiteNav::footer()['app']['links'], 'url'));
    }

    public function test_the_download_page_offers_only_what_exists(): void
    {
        config(['mobile_app.testflight_url' => null, 'mobile_app.android_apk' => 'uploads/app/missing.apk', 'mobile_app.web_app' => 'no-web-app']);
        $this->get('/download-app')->assertOk()->assertDontSee('missing.apk')->assertDontSee('testflight.apple.com');

        config(['mobile_app.testflight_url' => 'https://testflight.apple.com/join/abc123']);
        $this->get('/download-app')->assertOk()->assertSee('https://testflight.apple.com/join/abc123', false);
    }
}
