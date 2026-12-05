<?php

namespace Tests\Feature;

use App\Models\AndroidApk;
use App\Models\User;
use App\Services\MobileSignIn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApkGalleryTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(bool $admin = false): User
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'onboarding_completed' => true,
        ]);

        if ($admin) {
            Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
            $user->assignRole('admin');
        }

        return $user;
    }

    /** @return array<string, string> */
    private function bearer(User $user): array
    {
        $this->app['auth']->forgetGuards();

        return [
            'Authorization' => 'Bearer '.app(MobileSignIn::class)->token($user, 'test'),
            'Accept-Language' => 'en',
        ];
    }

    private function fakeApkUpload(string $name = 'demo.apk'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "PK\x03\x04fake-apk-archive-bytes");
    }

    public function test_admin_can_create_update_and_soft_delete_apk(): void
    {
        Storage::fake('public');
        $admin = $this->makeUser(admin: true);

        $response = $this->actingAs($admin)->post(route('admin.apk-gallery.store'), [
            'name' => 'Musoftwares POS',
            'package_name' => 'com.musoftwares.pos',
            'version_name' => '1.2.0',
            'version_code' => 12,
            'category' => 'POS',
            'summary' => 'Fast point of sale for shops',
            'description' => 'Full POS description',
            'changelog' => 'Added thermal printer support',
            'is_published' => true,
            'is_featured' => true,
            'apk_file' => $this->fakeApkUpload('pos.apk'),
        ]);

        $response->assertRedirect(route('admin.apk-gallery.index'));

        $apk = AndroidApk::firstOrFail();
        $this->assertSame('Musoftwares POS', $apk->name);
        $this->assertSame('com.musoftwares.pos', $apk->package_name);
        $this->assertSame(12, $apk->version_code);
        $this->assertNotEmpty($apk->apk_sha256);
        Storage::disk('public')->assertExists($apk->apk_path);

        $this->actingAs($admin)->put(route('admin.apk-gallery.update', $apk), [
            'name' => 'Musoftwares POS Pro',
            'package_name' => 'com.musoftwares.pos',
            'version_name' => '1.3.0',
            'version_code' => 13,
            'is_published' => true,
        ])->assertRedirect(route('admin.apk-gallery.index'));

        $this->assertSame('Musoftwares POS Pro', $apk->refresh()->name);
        $this->assertSame(13, $apk->version_code);

        $this->actingAs($admin)->delete(route('admin.apk-gallery.destroy', $apk))
            ->assertRedirect(route('admin.apk-gallery.index'));

        $this->assertSoftDeleted('android_apks', ['id' => $apk->id]);
    }

    public function test_admin_upload_rejects_non_apk_files(): void
    {
        Storage::fake('public');
        $admin = $this->makeUser(admin: true);

        $badFile = UploadedFile::fake()->createWithContent('evil.apk', 'not-a-zip-file');

        $this->actingAs($admin)->post(route('admin.apk-gallery.store'), [
            'name' => 'Bad App',
            'version_name' => '1.0.0',
            'version_code' => 1,
            'apk_file' => $badFile,
        ])->assertSessionHasErrors('apk_file');
    }

    public function test_mobile_api_lists_and_downloads_published_apks(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('apk-gallery/files/live.apk', "PK\x03\x04live-bytes");
        Storage::disk('public')->put('apk-gallery/files/draft.apk', "PK\x03\x04draft-bytes");

        $live = AndroidApk::create([
            'name' => 'Cashier App',
            'slug' => 'cashier-app',
            'package_name' => 'com.musoftwares.cashier',
            'version_name' => '2.0.0',
            'version_code' => 20,
            'category' => 'Business',
            'summary' => 'Mobile cashier',
            'apk_path' => 'apk-gallery/files/live.apk',
            'apk_filename' => 'cashier-app-v2.0.0.apk',
            'apk_size' => 14,
            'is_published' => true,
        ]);

        $draft = AndroidApk::create([
            'name' => 'Internal Beta',
            'slug' => 'internal-beta',
            'version_name' => '0.1.0',
            'version_code' => 1,
            'apk_path' => 'apk-gallery/files/draft.apk',
            'apk_filename' => 'internal-beta-v0.1.0.apk',
            'apk_size' => 15,
            'is_published' => false,
        ]);

        $client = $this->makeUser(admin: false);
        $headers = $this->bearer($client);

        $list = $this->withHeaders($headers)->getJson('/api/mobile/apks');
        $list->assertOk()
            ->assertJsonCount(1, 'apks')
            ->assertJsonPath('apks.0.name', 'Cashier App')
            ->assertJsonPath('apks.0.package_name', 'com.musoftwares.cashier')
            ->assertJsonPath('categories.0', 'Business');

        $download = $this->withHeaders($headers)->get("/api/mobile/apks/{$live->id}/download");
        $download->assertOk();
        $download->assertHeader('content-type', 'application/vnd.android.package-archive');
        $this->assertSame(1, $live->refresh()->downloads_count);

        $this->withHeaders($headers)->get("/api/mobile/apks/{$draft->id}/download")->assertNotFound();

        // a cut download continues from where it stopped, and is not counted twice
        $rest = $this->withHeaders($headers + ['Range' => 'bytes=4-'])->get("/api/mobile/apks/{$live->id}/download");
        $rest->assertStatus(206);
        $rest->assertHeader('content-range', 'bytes 4-13/14');
        $this->assertSame('live-bytes', $rest->streamedContent());
        $this->assertSame(1, $live->refresh()->downloads_count);
    }

    /** The gallery shows the pictures of the app's /services page; an APK that is not one of our phone apps has none. */
    public function test_the_gallery_lists_the_services_pictures_of_a_phone_app(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('apk-gallery/files/k.apk', 'apk-bytes');
        $base = ['version_name' => '1.0.0', 'version_code' => 1, 'apk_path' => 'apk-gallery/files/k.apk', 'apk_filename' => 'k.apk', 'apk_size' => 9, 'is_published' => true];
        AndroidApk::create($base + ['name' => 'Kashkol', 'slug' => 'kashkol', 'package_name' => 'com.musoftwares.kashkol', 'sort_order' => 1]);
        AndroidApk::create($base + ['name' => 'Other', 'slug' => 'other', 'package_name' => 'com.example.other', 'sort_order' => 2]);

        $list = $this->withHeaders($this->bearer($this->makeUser()))->getJson('/api/mobile/apks')->assertOk();

        $expected = collect([1, 2, 3])
            ->filter(fn (int $n) => is_file(public_path("images/software/debt-book-app/{$n}.webp")))
            ->map(fn (int $n) => asset("images/software/debt-book-app/{$n}.webp"))
            ->values()
            ->all();
        $this->assertNotEmpty($expected);
        $list->assertJsonPath('apks.0.screenshots', $expected);
        $list->assertJsonPath('apks.1.screenshots', []);
    }

    /** The server has no public storage link, so icons are kept in public/uploads where the phone can load them. */
    public function test_icons_are_served_from_uploads(): void
    {
        Storage::fake('public');
        Storage::fake('public_uploads');
        Storage::disk('public')->put('apk-gallery/files/a.apk', "PK\x03\x04bytes");
        Storage::disk('public_uploads')->put('apk-gallery/icons/a.png', 'png');
        $apk = AndroidApk::create(['name' => 'A', 'slug' => 'a', 'version_name' => '1.0.0', 'version_code' => 1, 'icon_path' => 'apk-gallery/icons/a.png',
            'apk_path' => 'apk-gallery/files/a.apk', 'apk_filename' => 'a.apk', 'apk_size' => 9, 'is_published' => true]);

        $this->assertSame(Storage::disk('public_uploads')->url('apk-gallery/icons/a.png'), $apk->iconUrl());
    }

    public function test_app_update_endpoint_prefers_latest_gallery_release_and_downloads(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('apk-gallery/files/musoftwares-v2.apk', "PK\x03\x04self-update-bytes");

        $release = AndroidApk::create([
            'name' => 'Musoftwares',
            'slug' => 'musoftwares-self',
            'package_name' => 'com.musoftwares.app',
            'version_name' => '1.4.0',
            'version_code' => 5,
            'changelog' => 'Added APK gallery and auto-update',
            'apk_path' => 'apk-gallery/files/musoftwares-v2.apk',
            'apk_filename' => 'musoftwares-v1.4.0.apk',
            'apk_size' => 21,
            'is_published' => true,
        ]);

        $this->getJson('/api/mobile/app-update')
            ->assertOk()
            ->assertJsonPath('available', true)
            ->assertJsonPath('version_name', '1.4.0')
            ->assertJsonPath('version_code', 5)
            ->assertJsonPath('download_path', 'app-update/download');

        $download = $this->get('/api/mobile/app-update/download');
        $download->assertOk();
        $download->assertHeader('content-type', 'application/vnd.android.package-archive');
        $this->assertSame(1, $release->refresh()->downloads_count);
    }

    /** The page and the app's update popup read the same release, so they never show two versions. */
    public function test_the_download_page_shows_the_version_the_update_popup_offers(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('apk-gallery/files/musoftwares-v16.apk', "PK\x03\x04newer");
        AndroidApk::create([
            'name' => 'Musoftwares', 'slug' => 'musoftwares-self', 'package_name' => 'com.musoftwares.app',
            'version_name' => '1.6.0', 'version_code' => 7, 'apk_path' => 'apk-gallery/files/musoftwares-v16.apk',
            'apk_filename' => 'musoftwares-v1.6.0.apk', 'apk_size' => 10, 'is_published' => true,
        ]);

        $this->getJson('/api/mobile/app-update')->assertJsonPath('version_name', '1.6.0')->assertJsonPath('version_code', 7);
        $this->get('/download-app?lang=en')->assertOk()
            ->assertSee('Version 1.6.0', false)
            ->assertSee(route('mobile.app-update.download', ['v' => 7]), false);
    }
}
