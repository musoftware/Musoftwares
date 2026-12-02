<?php

namespace Modules\SoftwareStore\Tests\Feature;

use App\Models\SerialSoftware;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\SoftwareStore\Database\Seeders\PhoneAppsCatalog;
use Modules\SoftwareStore\Database\Seeders\SoftwareProductSeeder;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Spatie\Permission\Models\Role;
use Tests\Feature\Concerns\SeedsUsdEgpRates;
use Tests\TestCase;

/** The offline phone apps: their own group, a closed yearly license per phone, the browser trial and honest limits. */
class PhoneAppsCatalogTest extends TestCase
{
    use RefreshDatabase;
    use SeedsUsdEgpRates;

    public function test_every_app_has_a_price_a_license_name_pictures_and_complete_pages(): void
    {
        $programs = PhoneAppsCatalog::programs();

        $this->assertNotEmpty($programs);
        foreach ($programs as $program) {
            $slug = $program['slug'];
            $this->assertStringEndsWith('-app', $slug);
            $this->assertArrayHasKey($slug, PhoneAppsCatalog::SERIAL_NAMES);
            $this->assertGreaterThan(0, PhoneAppsCatalog::PRICES[$slug]);
            $this->assertFileExists(public_path($program['image_path']));
            foreach ($program['gallery'] as $picture) {
                $this->assertFileExists(public_path($picture));
            }
            foreach (['ar', 'en'] as $lang) {
                $page = $program['landing'][$lang];
                $this->assertCount(3, $page['problems']['items'], "$slug $lang problems");
                $this->assertCount(4, $page['pillars']['items'], "$slug $lang pillars");
                $this->assertCount(3, $page['overview']['items'], "$slug $lang overview");
                $text = json_encode($page, JSON_UNESCAPED_UNICODE);
                $this->assertSame(0, preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $text), "$slug $lang has an emoji");
            }
        }
    }

    public function test_the_pages_state_the_limits_and_the_source_code_price(): void
    {
        $program = PhoneAppsCatalog::programs()[0];
        $english = json_encode($program['landing']['en'], JSON_UNESCAPED_UNICODE);
        $price = PhoneAppsCatalog::PRICES[$program['slug']];

        foreach (['no sync between phones', 'no iPhone version', 'Android 7 or newer', number_format($price * 10).' EGP'] as $fact) {
            $this->assertStringContainsString($fact, $english, $fact);
        }
        $this->assertStringNotContainsString('fully offline', $english);
    }

    public function test_the_seeder_makes_closed_license_records_and_puts_the_apps_in_their_own_group(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);

        foreach (PhoneAppsCatalog::SERIAL_NAMES as $slug => $name) {
            $product = SoftwareProduct::where('slug', $slug)->firstOrFail();
            $license = SerialSoftware::where('name', $name)->firstOrFail();

            $this->assertSame('apps', $product->group());
            $this->assertFalse($product->is_active, 'a new product starts hidden');
            $this->assertSame($license->id, $product->serial_software_id);
            $this->assertSame(SerialSoftware::DEFAULT_STATUS_INACTIVE, $license->default_status, 'a new phone is not active until it pays');
            $this->assertTrue($license->requires_payment);
            $this->assertSame(SerialSoftware::CYCLE_ANNUAL, $license->billing_cycle);
            $this->assertSame(365, $product->licenseDays());
            $this->assertEquals(PhoneAppsCatalog::PRICES[$slug], $license->price);
        }
    }

    /** The same request the app's LicenseService sends at start. */
    public function test_a_new_phone_is_not_active_and_gets_a_buy_link_with_its_code(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        SoftwareProduct::where('slug', 'debt-book-app')->update(['is_active' => true]);

        $response = $this->postJson('/api/serial/device', [
            'program_name' => PhoneAppsCatalog::SERIAL_NAMES['debt-book-app'],
            'process_name' => PhoneAppsCatalog::SERIAL_NAMES['debt-book-app'],
            'device_id' => 'MOB-1A2B3C4D-5E6F',
            'machine_name' => 'samsung SM-A155F',
            'os_version' => 'Android 14',
        ]);

        $response->assertOk()->assertJson(['status' => 'inactive', 'requires_payment' => true, 'trial_enabled' => true, 'can_claim_trial' => true]);
        $this->assertSame(PhoneAppsCatalog::IN_APP_TRIAL_DAYS, $response->json('trial_days'));
        $this->assertStringEndsWith('/services/debt-book-app?device=MOB-1A2B3C4D-5E6F', $response->json('purchase_url'));
    }

    /** A phone that checks in before the seeder runs makes the serial system create the program as active. */
    public function test_a_record_made_by_an_early_check_in_is_closed_by_the_seeder(): void
    {
        $name = PhoneAppsCatalog::SERIAL_NAMES['debt-book-app'];
        $this->postJson('/api/serial/device', ['program_name' => $name, 'device_id' => 'MOB-EARLY-0001'])->assertOk();
        $this->assertSame(SerialSoftware::DEFAULT_STATUS_ACTIVE, SerialSoftware::where('name', $name)->value('default_status'));

        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);

        $license = SerialSoftware::where('name', $name)->firstOrFail();
        $this->assertSame(SerialSoftware::DEFAULT_STATUS_INACTIVE, $license->default_status);
        $this->assertTrue($license->requires_payment);
        $this->postJson('/api/serial/device', ['program_name' => $name, 'device_id' => 'MOB-LATER-0002'])->assertJson(['status' => 'inactive']);
    }

    public function test_an_admin_change_to_a_license_record_is_kept(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        $name = PhoneAppsCatalog::SERIAL_NAMES['debt-book-app'];
        SerialSoftware::where('name', $name)->update(['price' => 450, 'trial_days' => 7]);

        $this->seed(SoftwareProductSeeder::class);

        $license = SerialSoftware::where('name', $name)->firstOrFail();
        $this->assertEquals(450, $license->price);
        $this->assertSame(7, (int) $license->trial_days);
    }

    public function test_the_admin_publishes_an_apk_as_a_phone_app_release_and_a_setup_exe_is_refused(): void
    {
        Storage::fake('local');
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        $product = SoftwareProduct::where('slug', 'debt-book-app')->firstOrFail();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::factory()->create(['onboarding_completed' => true]);
        $admin->assignRole('admin');
        $url = "/admin/software-products/{$product->id}/releases";

        $this->actingAs($admin)->post($url, ['files' => [UploadedFile::fake()->create('kashkol-setup-1.0.0.exe', 100)]])->assertSessionHasErrors('files');
        $this->actingAs($admin)->post($url, ['files' => [UploadedFile::fake()->create('debt-book-app-1.0.0.apk', 100)]])->assertSessionHasNoErrors();

        $release = $product->latestRelease();
        $this->assertSame('1.0.0', $release->version);
        $this->assertSame('debt-book-app-1.0.0.apk', $release->file_name);
        Storage::disk('local')->assertExists($release->file_path);
    }

    public function test_the_trial_button_shows_only_when_the_browser_build_is_there(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        $product = SoftwareProduct::where('slug', 'debt-book-app')->firstOrFail();
        $product->update(['is_active' => true]);
        $index = public_path('apps/debt-book-app/index.html');
        $hadBuild = is_file($index);

        if (! $hadBuild) {
            $this->assertNull($product->browserTrialUrl());
            @mkdir(dirname($index), 0777, true);
            file_put_contents($index, '<!doctype html>');
        }

        try {
            $this->assertSame(url('apps/debt-book-app').'/', $product->browserTrialUrl());
            $this->get('/services/debt-book-app')->assertOk()->assertSee(url('apps/debt-book-app').'/', false)->assertSee(__('software.try_app'));
            $this->get('/services')->assertOk()->assertSee(__('software.groups.apps'));
        } finally {
            if (! $hadBuild) {
                unlink($index);
                @rmdir(dirname($index));
            }
        }
    }
}
