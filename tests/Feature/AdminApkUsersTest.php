<?php

namespace Tests\Feature;

use App\Models\AndroidApk;
use App\Models\SerialDevice;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Inertia\Testing\AssertableInertia;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** The admin sees who uses each phone app of the APK gallery and can stop it on one phone. */
class AdminApkUsersTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private AndroidApk $apk;

    private SerialSoftware $software;

    protected function setUp(): void
    {
        parent::setUp();
        Bus::fake();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $this->admin = User::factory()->create(['email_verified_at' => now(), 'onboarding_completed' => true]);
        $this->admin->assignRole('admin');
        $this->software = SerialSoftware::create(['name' => 'Kashkol', 'is_active' => true, 'requires_payment' => false]);
        $this->apk = $this->galleryApp('com.musoftwares.kashkol');
    }

    private function galleryApp(string $package): AndroidApk
    {
        return AndroidApk::create([
            'name' => 'كشكول', 'slug' => str_replace('.', '-', $package), 'package_name' => $package,
            'version_name' => '1.2.0', 'version_code' => 3, 'apk_path' => 'apk-gallery/files/x.apk',
            'apk_filename' => 'x.apk', 'apk_size' => 10, 'is_published' => true,
        ]);
    }

    private function phone(?User $user, string $deviceId, string $status = SerialDevice::STATUS_ACTIVE, ?SerialSoftware $software = null): SerialDevice
    {
        return SerialDevice::create([
            'serial_software_id' => ($software ?? $this->software)->id, 'user_id' => $user?->id, 'device_id' => $deviceId,
            'machine_name' => 'samsung SM-A155F', 'os_version' => 'Android 14', 'status' => $status, 'last_check_date' => now(),
        ]);
    }

    public function test_the_admin_sees_each_phone_with_its_account(): void
    {
        $mona = User::factory()->create(['name' => 'Mona Adel']);
        $this->phone($mona, 'PHONE-1');
        $this->phone($mona, 'PHONE-2', SerialDevice::STATUS_BLOCKED);
        $this->phone(null, 'PHONE-OLD');

        $this->actingAs($this->admin)->get(route('admin.apk-gallery.users', $this->apk))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/ApkGallery/Users')
                ->where('linked', true)
                ->where('stats', ['phones' => 3, 'accounts' => 1, 'recent' => 3, 'blocked' => 1])
                ->has('devices.data', 3));

        $this->actingAs($this->admin)->get(route('admin.apk-gallery.users', [$this->apk, 'q' => 'Mona', 'status' => 'blocked']))
            ->assertInertia(fn (AssertableInertia $page) => $page->has('devices.data', 1)->where('devices.data.0.device_id', 'PHONE-2'));
    }

    public function test_the_gallery_list_counts_the_phones_of_each_app(): void
    {
        $this->phone(User::factory()->create(), 'PHONE-1');
        $other = $this->galleryApp('com.example.other');

        $this->actingAs($this->admin)->get(route('admin.apk-gallery.index'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('apks.data', fn ($rows) => collect($rows)->firstWhere('id', $this->apk->id)['phones_count'] === 1
                    && collect($rows)->firstWhere('id', $other->id)['phones_count'] === null));
    }

    public function test_the_admin_blocks_and_unblocks_one_phone(): void
    {
        $device = $this->phone(User::factory()->create(), 'PHONE-1');

        $this->actingAs($this->admin)->patch(route('admin.apk-gallery.users.status', [$this->apk, $device]), ['status' => 'blocked'])->assertRedirect();
        $this->assertSame(SerialDevice::STATUS_BLOCKED, $device->fresh()->status);

        $this->actingAs($this->admin)->patch(route('admin.apk-gallery.users.status', [$this->apk, $device]), ['status' => 'active'])->assertRedirect();
        $this->assertSame(SerialDevice::STATUS_ACTIVE, $device->fresh()->status);
    }

    public function test_a_phone_of_another_app_cannot_be_changed_from_this_page(): void
    {
        $otherSoftware = SerialSoftware::create(['name' => 'Dorg', 'is_active' => true]);
        $device = $this->phone(User::factory()->create(), 'PHONE-1', software: $otherSoftware);

        $this->actingAs($this->admin)->patch(route('admin.apk-gallery.users.status', [$this->apk, $device]), ['status' => 'blocked'])->assertNotFound();
        $this->assertSame(SerialDevice::STATUS_ACTIVE, $device->fresh()->status);
    }

    public function test_an_app_that_is_not_ours_says_it_has_no_user_list(): void
    {
        $other = $this->galleryApp('com.example.other');

        $this->actingAs($this->admin)->get(route('admin.apk-gallery.users', $other))
            ->assertInertia(fn (AssertableInertia $page) => $page->where('linked', false)->where('devices', null));
    }

    public function test_the_admin_makes_the_app_free_until_a_date_then_paid(): void
    {
        $day = now()->addDays(20)->toDateString();
        $this->actingAs($this->admin)->put(route('admin.apk-gallery.access', $this->apk), [
            'mode' => 'free_until', 'free_until' => $day, 'price' => 50, 'currency' => 'EGP', 'billing_cycle' => 'monthly', 'trial_days' => 3,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $software = $this->software->fresh();
        $this->assertTrue($software->requires_payment);
        $this->assertSame($day, $software->free_until->toDateString());
        $this->assertTrue($software->trial_enabled);
        $this->assertSame(3, (int) $software->trial_days);
        $this->actingAs($this->admin)->get(route('admin.apk-gallery.users', $this->apk))
            ->assertInertia(fn (AssertableInertia $page) => $page->where('access.mode', 'free_until')->where('access.free_until', $day)->where('access.price', 50));
    }

    public function test_the_admin_switches_the_app_back_to_free(): void
    {
        $this->software->update(['requires_payment' => true, 'free_until' => now()->addDays(3), 'price' => 50]);

        $this->actingAs($this->admin)->put(route('admin.apk-gallery.access', $this->apk), ['mode' => 'free', 'billing_cycle' => 'monthly', 'trial_days' => 0])->assertSessionHasNoErrors();

        $this->assertFalse($this->software->fresh()->requires_payment);
        $this->assertNull($this->software->fresh()->free_until);
    }

    public function test_a_free_period_must_end_in_the_future_and_a_paid_app_needs_a_price(): void
    {
        $this->actingAs($this->admin)->put(route('admin.apk-gallery.access', $this->apk), [
            'mode' => 'free_until', 'free_until' => now()->subDay()->toDateString(), 'billing_cycle' => 'monthly', 'trial_days' => 0,
        ])->assertSessionHasErrors(['free_until', 'price']);
        $this->assertFalse($this->software->fresh()->requires_payment);
    }

    public function test_the_admin_gives_extends_and_stops_an_account_subscription(): void
    {
        $user = User::factory()->create();
        $until = now()->addMonth()->toDateString();

        $this->actingAs($this->admin)->post(route('admin.apk-gallery.subscriptions.grant', [$this->apk, $user]), ['until' => $until, 'phones' => 2])->assertSessionHasNoErrors();
        $license = SerialSoftwareLicense::where('user_id', $user->id)->where('serial_software_id', $this->software->id)->sole();
        $this->assertTrue($license->isActive());
        $this->assertSame($until, $license->expires_at->toDateString());
        $this->assertSame(2, $license->max_devices);

        $this->actingAs($this->admin)->post(route('admin.apk-gallery.subscriptions.grant', [$this->apk, $user]), ['until' => null, 'phones' => 1])->assertSessionHasNoErrors();
        $this->assertNull($license->fresh()->expires_at);

        $this->actingAs($this->admin)->delete(route('admin.apk-gallery.subscriptions.stop', [$this->apk, $user]))->assertRedirect();
        $this->assertFalse($license->fresh()->isActive());
    }

    public function test_the_page_shows_each_account_subscription(): void
    {
        $user = User::factory()->create();
        $this->phone($user, 'PHONE-1');
        SerialSoftwareLicense::create(['user_id' => $user->id, 'serial_software_id' => $this->software->id, 'status' => 'active', 'expires_at' => now()->addMonth(), 'max_devices' => 2]);

        $this->actingAs($this->admin)->get(route('admin.apk-gallery.users', $this->apk))
            ->assertInertia(fn (AssertableInertia $page) => $page->where('devices.data.0.subscription.active', true)->where('devices.data.0.subscription.phones', 2));
    }

    public function test_a_normal_account_cannot_open_the_page(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'onboarding_completed' => true]);

        $this->actingAs($user)->get(route('admin.apk-gallery.users', $this->apk))->assertForbidden();
        $this->actingAs($user)->put(route('admin.apk-gallery.access', $this->apk), ['mode' => 'free', 'billing_cycle' => 'monthly', 'trial_days' => 0])->assertForbidden();
        $this->actingAs($user)->post(route('admin.apk-gallery.subscriptions.grant', [$this->apk, $user]), ['phones' => 1])->assertForbidden();
    }
}
