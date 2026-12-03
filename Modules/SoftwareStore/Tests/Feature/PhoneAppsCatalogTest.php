<?php

namespace Modules\SoftwareStore\Tests\Feature;

use App\Models\AndroidApk;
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

/** The offline phone apps: their own group, a closed yearly license per phone, the free APK download and honest limits. */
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

    public function test_the_pages_sell_the_code_say_the_app_is_free_and_state_the_limits(): void
    {
        $program = PhoneAppsCatalog::programs()[0];
        $english = json_encode($program['landing']['en'], JSON_UNESCAPED_UNICODE);

        foreach (['free to use from the apps gallery', 'full source code', 'no sync between phones', 'tested on Android only', 'no sign-in and no license'] as $fact) {
            $this->assertStringContainsString($fact, $english, $fact);
        }
        $this->assertStringNotContainsString('yearly license', strtolower($english));
        $this->assertSame(PhoneAppsCatalog::PRICES[$program['slug']], $program['price']);
    }

    public function test_the_seeder_makes_free_license_records_and_sells_the_code_with_no_license_link(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);

        foreach (PhoneAppsCatalog::SERIAL_NAMES as $slug => $name) {
            $product = SoftwareProduct::where('slug', $slug)->firstOrFail();
            $license = SerialSoftware::where('name', $name)->firstOrFail();

            $this->assertSame('apps', $product->group());
            $this->assertFalse($product->is_active, 'a new product starts hidden');
            $this->assertNull($product->serial_software_id, 'buying the code makes no app license');
            $this->assertEquals(PhoneAppsCatalog::PRICES[$slug], $product->price);
            $this->assertFalse($license->requires_payment, 'the app is free to use');
            $this->assertSame(SerialSoftware::DEFAULT_STATUS_ACTIVE, $license->default_status);
        }
    }

    public function test_the_code_price_reads_as_one_payment_not_per_year(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        SoftwareProduct::where('slug', 'debt-book-app')->update(['is_active' => true]);

        $this->get('/services/debt-book-app?lang=en')->assertOk()->assertSee('one payment')->assertDontSee(trans('software.per_year', [], 'en'));
        $this->get('/services?lang=ar')->assertOk()->assertSee('دفعة واحدة');
    }

    public function test_a_phone_checking_in_is_active_because_the_app_is_free(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);

        $this->postJson('/api/serial/device', ['program_name' => PhoneAppsCatalog::SERIAL_NAMES['debt-book-app'], 'device_id' => 'MOB-1A2B3C4D-5E6F'])
            ->assertOk()->assertJson(['status' => 'active']);
    }

    public function test_an_admin_change_to_a_license_record_is_kept(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        $name = PhoneAppsCatalog::SERIAL_NAMES['debt-book-app'];
        SerialSoftware::where('name', $name)->update(['requires_payment' => true, 'price' => 450]);

        $this->seed(SoftwareProductSeeder::class);

        $license = SerialSoftware::where('name', $name)->firstOrFail();
        $this->assertTrue($license->requires_payment);
        $this->assertEquals(450, $license->price);
    }

    public function test_the_admin_publishes_a_source_zip_as_a_phone_app_release_and_a_setup_exe_is_refused(): void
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
        $this->actingAs($admin)->post($url, ['files' => [UploadedFile::fake()->create('debt-book-app-source-1.0.0.zip', 100)]])->assertSessionHasNoErrors();

        $release = $product->latestRelease();
        $this->assertSame('1.0.0', $release->version);
        $this->assertSame('debt-book-app-source-1.0.0.zip', $release->file_name);
        Storage::disk('local')->assertExists($release->file_path);
    }

    public function test_the_app_page_offers_the_free_apk_and_no_browser_trial(): void
    {
        $this->seedUsdEgpRates();
        $this->seed(SoftwareProductSeeder::class);
        SoftwareProduct::where('slug', 'debt-book-app')->update(['is_active' => true]);
        Storage::fake('public');
        Storage::disk('public')->put('apk-gallery/files/kashkol.apk', "PK\x03\x04kashkol-bytes");
        $apk = AndroidApk::create(['name' => 'Kashkol', 'slug' => 'kashkol-app', 'package_name' => 'com.musoftwares.kashkol', 'version_name' => '1.1.0',
            'version_code' => 2, 'apk_path' => 'apk-gallery/files/kashkol.apk', 'apk_filename' => 'kashkol.apk', 'apk_size' => 17, 'is_published' => true]);

        $this->get('/services/debt-book-app?lang=ar')->assertOk()
            ->assertSee(route('free-apk.download', 'kashkol-app'), false)
            ->assertSee(__('software.free', [], 'ar'))
            ->assertDontSee('apps/debt-book-app/', false);

        $this->get(route('free-apk.download', 'kashkol-app'))->assertOk()->assertDownload('kashkol.apk');
        $this->assertSame(1, $apk->fresh()->downloads_count);

        $apk->update(['is_published' => false]);
        $this->get(route('free-apk.download', 'kashkol-app'))->assertNotFound();
        $this->get('/services/debt-book-app')->assertOk()->assertDontSee(route('free-apk.download', 'kashkol-app'), false);
    }
}
