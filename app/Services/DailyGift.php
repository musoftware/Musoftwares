<?php

namespace App\Services;

use App\Models\AppCheckin;
use App\Models\DailyGiftLine;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * The app's daily gift: one check-in a day, a streak of days in a row, and a small surprise (a tip or a joke).
 * Loyalty points are added only when the owner made an active loyalty rule for EVENT.
 */
class DailyGift
{
    public const EVENT = 'app_daily_checkin';

    private const TIMEZONE = 'Africa/Cairo';

    private const WEEK = 7;

    public function __construct(private readonly LoyaltyService $loyalty) {}

    public static function day(int $daysAgo = 0): string
    {
        return Carbon::now(self::TIMEZONE)->subDays($daysAgo)->toDateString();
    }

    /** @return array<string, mixed> */
    public function state(User $user, ?int $pointsNow = null): array
    {
        $recent = AppCheckin::where('user_id', $user->id)->where('day', '>=', self::day(self::WEEK - 1))->pluck('streak', 'day');
        $today = $recent->get(self::day());

        return [
            'checked_today' => $today !== null,
            // a streak is still alive until today ends
            'streak' => (int) ($today ?? $recent->get(self::day(1)) ?? 0),
            // the last seven days, oldest first
            'week' => array_map(fn (int $ago) => $recent->has(self::day($ago)), range(self::WEEK - 1, 0)),
            'points_balance' => (int) $user->loyalty_points_balance,
            'points_now' => $pointsNow,
            // the surprise stays closed until the gift is opened
            'surprise' => $today === null ? null : $this->surprise($user),
        ];
    }

    /** Opening it twice on one day changes nothing. @return array<string, mixed> */
    public function open(User $user): array
    {
        $yesterday = AppCheckin::where('user_id', $user->id)->where('day', self::day(1))->value('streak');
        $checkin = AppCheckin::createOrFirst(
            ['user_id' => $user->id, 'day' => self::day()],
            ['streak' => (int) $yesterday + 1],
        );
        $points = null;
        if ($checkin->wasRecentlyCreated) {
            $points = $this->loyalty->awardPointsForEvent($user, self::EVENT, $checkin, [
                'channel' => 'mobile_app',
                'idempotency_key' => self::EVENT.':'.$user->id.':'.$checkin->day,
            ])?->points;
        }

        return $this->state($user->refresh(), $points);
    }

    /**
     * The same all day for one person, different the next day: a joke one day in three, a tip otherwise.
     * The lines come from the admin (daily_gift_lines); when a kind has none switched on, the other kind is used.
     *
     * @return array{kind: string, text: string}|null
     */
    private function surprise(User $user): ?array
    {
        $seed = Carbon::now(self::TIMEZONE)->dayOfYear + $user->id;
        $wanted = $seed % 3 === 0 ? 'joke' : 'tip';
        $lines = DailyGiftLine::active()->orderBy('id')->get()->groupBy('kind');
        $kind = $lines->has($wanted) ? $wanted : $lines->keys()->first();
        if ($kind === null) {
            return null;
        }
        $line = $lines[$kind][$seed % $lines[$kind]->count()];

        return ['kind' => $kind, 'text' => $line->textFor(app()->getLocale())];
    }
}
