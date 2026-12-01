<?php

namespace Tests\Feature;

use App\Models\AndroidApk;
use App\Models\AppCheckin;
use App\Models\User;
use App\Notifications\AppPushNotification;
use App\Services\GiftReminders;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\Feature\Concerns\SeedsUsdEgpRates;
use Tests\TestCase;

/** Pushes to the people who use the app: the daily gift reminder, a new app, and money reaching the balance. */
class AppPushTest extends TestCase
{
    use RefreshDatabase, SeedsUsdEgpRates;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedUsdEgpRates();
        Notification::fake();
    }

    private function appUser(array $attributes = []): User
    {
        $user = User::factory()->create($attributes + ['lang' => 'ar', 'currency_id' => self::EGP]);
        $user->deviceTokens()->create(['token' => 'token-'.$user->id]);

        return $user;
    }

    private function admin(): User
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = $this->appUser();
        $admin->assignRole('admin');

        return $admin;
    }

    private function cairo(string $time): Carbon
    {
        return Carbon::parse('2026-12-01 '.$time, 'Africa/Cairo');
    }

    public function test_each_app_user_gets_one_gift_reminder_a_day_at_their_own_minute(): void
    {
        $user = $this->appUser();
        $reminders = app(GiftReminders::class);
        $minute = $reminders->minuteFor($user, '2026-12-01');

        $this->assertSame(0, $reminders->sendDue($this->cairo('10:59')));
        $this->assertSame(0, $reminders->sendDue($this->cairo('11:00')->addMinutes($minute - 11 * 60 - 1)));
        $this->assertSame(1, $reminders->sendDue($this->cairo('21:00')));
        $this->assertSame(0, $reminders->sendDue($this->cairo('21:00')));

        Notification::assertSentTo($user, AppPushNotification::class, fn ($push) => $push->title === __('app_push.daily_gift.title', [], 'ar')
            && $push->data['screen'] === 'daily_gift');
        Notification::assertSentToTimes($user, AppPushNotification::class, 1);
    }

    public function test_nobody_is_reminded_after_opening_the_gift_and_a_streak_is_named(): void
    {
        $opened = $this->appUser();
        AppCheckin::create(['user_id' => $opened->id, 'day' => '2026-12-01', 'streak' => 1]);
        $onAStreak = $this->appUser();
        AppCheckin::create(['user_id' => $onAStreak->id, 'day' => '2026-11-30', 'streak' => 4]);
        $this->admin();
        User::factory()->create();

        $this->assertSame(1, app(GiftReminders::class)->sendDue($this->cairo('21:00')));

        Notification::assertNotSentTo($opened, AppPushNotification::class);
        Notification::assertSentTo($onAStreak, AppPushNotification::class, fn ($push) => $push->title === __('app_push.daily_gift_streak.title', [], 'ar')
            && str_contains($push->body, '4'));
    }

    public function test_money_reaching_the_balance_is_pushed_once_whatever_added_it(): void
    {
        $client = $this->appUser();

        $client->add_balance(250, 'Online top-up', 'received');
        $client->add_balance(-100, 'Invoice #9', 'used');

        Notification::assertSentToTimes($client, AppPushNotification::class, 1);
        Notification::assertSentTo($client, AppPushNotification::class, fn ($push) => str_contains($push->title, '250.00 EGP')
            && $push->body === 'Online top-up' && $push->data['screen'] === 'wallet');

        $admin = $this->admin();
        $admin->add_balance(500, 'Owner money', 'received');
        Notification::assertNotSentTo($admin, AppPushNotification::class);
    }

    public function test_a_new_published_app_is_told_to_everyone_with_the_app_once(): void
    {
        $first = $this->appUser();
        $second = $this->appUser(['lang' => 'en']);
        $admin = $this->admin();

        $apk = AndroidApk::create([
            'name' => 'القرآن الكريم', 'slug' => 'quran', 'version_name' => '1.0.0', 'version_code' => 1,
            'summary' => 'المصحف كامل والأذكار والتسبيح', 'apk_path' => 'apk-gallery/files/quran.apk',
            'apk_filename' => 'quran.apk', 'apk_size' => 10, 'is_published' => true,
        ]);
        $apk->update(['summary' => 'Changed']);

        Notification::assertSentToTimes($first, AppPushNotification::class, 1);
        Notification::assertSentTo($second, AppPushNotification::class, fn ($push) => $push->title === 'New app: القرآن الكريم'
            && $push->data['slug'] === 'quran');
        Notification::assertNotSentTo($admin, AppPushNotification::class);
        $this->assertNotNull($apk->fresh()->announced_at);
    }

    public function test_a_draft_app_is_told_only_when_it_is_published(): void
    {
        $user = $this->appUser();
        $apk = AndroidApk::create([
            'name' => 'Draft', 'slug' => 'draft', 'version_name' => '0.1', 'version_code' => 1,
            'apk_path' => 'apk-gallery/files/draft.apk', 'apk_filename' => 'draft.apk', 'apk_size' => 10, 'is_published' => false,
        ]);
        Notification::assertNothingSent();

        $apk->update(['is_published' => true]);
        Notification::assertSentToTimes($user, AppPushNotification::class, 1);
    }
}
