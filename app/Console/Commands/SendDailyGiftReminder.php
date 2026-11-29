<?php

namespace App\Console\Commands;

use App\Helpers\FcmHelper;
use App\Models\AppCheckin;
use App\Models\DeviceToken;
use App\Models\User;
use App\Services\DailyGift;
use Illuminate\Console\Command;

/**
 * One gentle evening reminder, only to people who opened yesterday's gift and not today's, and who allowed
 * notifications. Someone who stops opening it is not reminded again.
 */
class SendDailyGiftReminder extends Command
{
    private const MIN_STREAK = 2;

    protected $signature = 'mobile:daily-reminder';

    protected $description = 'Remind app users whose daily streak ends tonight';

    public function handle(): int
    {
        $opened = AppCheckin::where('day', DailyGift::day())->select('user_id');
        $atRisk = AppCheckin::where('day', DailyGift::day(1))->where('streak', '>=', self::MIN_STREAK)
            ->whereNotIn('user_id', $opened)->pluck('streak', 'user_id');
        $tokens = DeviceToken::whereIn('user_id', $atRisk->keys())->get(['user_id', 'token'])->groupBy('user_id');
        $users = User::whereIn('id', $tokens->keys())->get()->keyBy('id');

        foreach ($tokens as $userId => $devices) {
            $locale = $users->get($userId)?->lang === 'en' ? 'en' : 'ar';
            FcmHelper::send_push_notif_to_device($devices->pluck('token')->all(), [
                'title' => __('daily_gift.reminder.title', [], $locale),
                'description' => __('daily_gift.reminder.body', ['streak' => $atRisk[$userId]], $locale),
                'type' => 'daily_gift',
            ]);
        }
        $this->info('Reminded '.$tokens->count());

        return self::SUCCESS;
    }
}
