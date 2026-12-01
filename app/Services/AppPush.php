<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\AppPushNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Pushes to the phones of people who use the app, each in their own language. The texts live in lang/<ar|en>/app_push.php
 * under one key with a title and a body. A failed push is logged and never stops the work that caused it.
 */
class AppPush
{
    private const CHUNK = 200;

    /** @param  array<string, string|int|float>  $params  @param  array<string, string|int>  $data */
    public function toUser(User $user, string $key, array $params = [], array $data = []): bool
    {
        try {
            $locale = $this->localeOf($user);
            $user->notify(new AppPushNotification(
                __('app_push.'.$key.'.title', $params, $locale),
                __('app_push.'.$key.'.body', $params, $locale),
                $data + ['type' => $key],
            ));

            return true;
        } catch (Throwable $error) {
            Log::warning('App push failed', ['user_id' => $user->id, 'key' => $key, 'error' => $error->getMessage()]);

            return false;
        }
    }

    /**
     * Everyone signed in to the app on at least one phone or browser, admins left out.
     *
     * @param  array<string, string|int|float>  $params  @param  array<string, string|int>  $data
     * @return int how many people it was sent to
     */
    public function toEveryAppUser(string $key, array $params = [], array $data = []): int
    {
        $sent = 0;
        $this->appUsers()->chunkById(self::CHUNK, function ($users) use ($key, $params, $data, &$sent) {
            foreach ($users as $user) {
                $sent += (int) $this->toUser($user, $key, $params, $data);
            }
        });

        return $sent;
    }

    /** @return Builder<User> */
    public function appUsers(): Builder
    {
        return User::query()
            ->whereHas('deviceTokens')
            ->whereDoesntHave('roles', fn ($roles) => $roles->where('name', 'admin'));
    }

    private function localeOf(User $user): string
    {
        return in_array($user->lang, ['ar', 'en'], true) ? $user->lang : 'ar';
    }
}
