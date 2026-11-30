<?php

namespace App\Console\Commands;

use App\Helpers\FcmHelper;
use App\Models\Coupon;
use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Daily, to people who allowed notifications: an unused coupon ends within a day, or one ended yesterday
 * and a new one is waiting in the app.
 */
class SendGiftCouponReminder extends Command
{
    protected $signature = 'mobile:coupon-reminder';

    protected $description = 'Tell app users that their weekly coupon is ending, or that a new one is waiting';

    public function handle(): int
    {
        $ending = $this->owners(Coupon::query()->where('current_uses', 0)->whereBetween('expires_at', [now(), now()->addDay()]));
        $ended = $this->owners(Coupon::query()->whereBetween('expires_at', [now()->subDay(), now()]))->diff($ending);
        $this->info('Reminded '.($this->send($ending, 'ending') + $this->send($ended, 'new')));

        return self::SUCCESS;
    }

    /** @return Collection<int, int> */
    private function owners(Builder $coupons): Collection
    {
        return $coupons->whereNotNull('user_id')->pluck('user_id')->unique()->values();
    }

    private function send(Collection $userIds, string $kind): int
    {
        $tokens = DeviceToken::whereIn('user_id', $userIds)->get(['user_id', 'token'])->groupBy('user_id');
        $users = User::whereIn('id', $tokens->keys())->get()->keyBy('id');
        foreach ($tokens as $userId => $devices) {
            $locale = $users->get($userId)?->lang === 'en' ? 'en' : 'ar';
            FcmHelper::send_push_notif_to_device($devices->pluck('token')->all(), [
                'title' => __("gifts.push.{$kind}.title", [], $locale),
                'description' => __("gifts.push.{$kind}.body", [], $locale),
                'type' => 'gift_coupon',
            ]);
        }

        return $tokens->count();
    }
}
