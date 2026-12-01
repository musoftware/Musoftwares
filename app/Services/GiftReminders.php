<?php

namespace App\Services;

use App\Models\AppCheckin;
use App\Models\AppPushLog;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;

/**
 * One push a day, at a random minute between 11:00 and 21:00 Cairo time, to each app user who has not opened
 * today's gift yet. Each person's minute changes every day and is the same on every run of that day, so the
 * schedule can run as often as it likes.
 */
class GiftReminders
{
    public const KIND = 'daily_gift';

    private const TIMEZONE = 'Africa/Cairo';

    private const FIRST_MINUTE = 11 * 60;

    private const WINDOW_MINUTES = 10 * 60;

    public function __construct(private readonly AppPush $push) {}

    /** @return int how many reminders were sent on this run */
    public function sendDue(?Carbon $now = null): int
    {
        $now = ($now ?? Carbon::now())->copy()->timezone(self::TIMEZONE);
        $day = $now->toDateString();
        $minuteOfDay = $now->hour * 60 + $now->minute;
        if ($minuteOfDay < self::FIRST_MINUTE) {
            return 0;
        }

        $sent = 0;
        $this->push->appUsers()
            ->whereNotExists(fn ($checkins) => $checkins->from('app_checkins')->whereColumn('app_checkins.user_id', 'users.id')
                ->where('day', $day)->whereNull('deleted_at'))
            ->whereNotExists(fn ($logs) => $logs->from('app_push_logs')->whereColumn('app_push_logs.user_id', 'users.id')
                ->where('kind', self::KIND)->where('day', $day)->whereNull('deleted_at'))
            ->chunkById(200, function ($users) use ($day, $minuteOfDay, &$sent) {
                foreach ($users as $user) {
                    $sent += (int) ($this->minuteFor($user, $day) <= $minuteOfDay && $this->remind($user, $day));
                }
            });

        return $sent;
    }

    /** The person's random minute of the day, inside the window. */
    public function minuteFor(User $user, string $day): int
    {
        return self::FIRST_MINUTE + crc32($user->id.'|'.$day) % self::WINDOW_MINUTES;
    }

    /** The log row first: two runs at once can never both send. */
    private function remind(User $user, string $day): bool
    {
        try {
            AppPushLog::create(['user_id' => $user->id, 'kind' => self::KIND, 'day' => $day]);
        } catch (UniqueConstraintViolationException) {
            return false;
        }

        $streak = (int) AppCheckin::where('user_id', $user->id)->where('day', Carbon::parse($day)->subDay()->toDateString())->value('streak');

        return $streak >= 2
            ? $this->push->toUser($user, 'daily_gift_streak', ['days' => $streak], ['screen' => 'daily_gift'])
            : $this->push->toUser($user, 'daily_gift', [], ['screen' => 'daily_gift']);
    }
}
