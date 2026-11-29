<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Signing the app in through the website (Google included): the browser gets a one-time code, and only the app
 * that holds the secret behind the challenge can trade it for a token.
 */
class MobileSignIn
{
    private const CODE_SECONDS = 120;

    private const TOKEN_DAYS = 90;

    public function issueCode(User $user, string $challenge): string
    {
        $code = Str::random(64);
        $this->store()->put($this->key($code), ['user_id' => $user->id, 'challenge' => $challenge], self::CODE_SECONDS);

        return $code;
    }

    /** The code works once, even when the secret is wrong. */
    public function redeem(string $code, string $verifier): ?User
    {
        $pending = $this->store()->pull($this->key($code));
        if ($pending === null || ! hash_equals($pending['challenge'], self::challengeOf($verifier))) {
            return null;
        }

        return User::find($pending['user_id']);
    }

    public static function challengeOf(string $verifier): string
    {
        return rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
    }

    public function token(User $user, string $device): string
    {
        $user->forceFill(['last_login' => now()])->saveQuietly();

        return $user->createToken($device, ['*'], now()->addDays(self::TOKEN_DAYS))->plainTextToken;
    }

    // the live server's default cache forgets between requests, so the code lives in the file cache
    private function store(): Repository
    {
        return Cache::store(config('mobile_app.code_store'));
    }

    private function key(string $code): string
    {
        return 'mobile_sign_in:'.hash('sha256', $code);
    }
}
