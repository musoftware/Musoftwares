<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DeviceTokenController;
use App\Models\DeviceToken;
use App\Models\User;
use App\Services\BadgeCardService;
use App\Services\MobileSignIn;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\AppBuilder\Http\Middleware\SignedInWithGoogle;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function __construct(private readonly MobileSignIn $signIn) {}

    public function login(Request $request): JsonResponse
    {
        $input = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ]);
        $key = 'mobile-login:'.Str::lower($input['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages(['email' => __('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)])]);
        }

        $user = User::findForLogin($input['email']);
        if (! $user || ! Hash::check($input['password'], (string) $user->getAuthPassword()) || $user->account_status === 'blocked') {
            RateLimiter::hit($key);
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }
        RateLimiter::clear($key);

        return $this->signedIn($user, $input['device_name']);
    }

    /** The second half of "continue on the website": the one-time code and the app's secret. */
    public function exchange(Request $request): JsonResponse
    {
        $input = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'verifier' => ['required', 'string', 'min:43', 'max:128'],
            'device_name' => ['required', 'string', 'max:100'],
        ]);
        $user = $this->signIn->redeem($input['code'], $input['verifier']);
        if (! $user || $user->account_status === 'blocked') {
            throw ValidationException::withMessages(['code' => __('auth.failed')]);
        }

        return $this->signedIn($user, $input['device_name']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $this->profile($request->user())]);
    }

    /** The phone's notification token. A phone that changes account stops getting the old account's notices. */
    public function device(Request $request, DeviceTokenController $web): JsonResponse
    {
        $input = $request->validate(['token' => ['required', 'string', 'max:500']]);
        $this->forgetDevice($input['token'], keep: $request->user()->id);

        return $web->store($request);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->input('device_token');
        if (is_string($token) && $token !== '') {
            $this->forgetDevice($token, only: $request->user()->id);
        }
        $request->user()->currentAccessToken()->delete();

        return response()->json(['ok' => true]);
    }

    private function forgetDevice(string $token, ?int $keep = null, ?int $only = null): void
    {
        DeviceToken::where('token', $token)
            ->when($keep, fn ($query) => $query->where('user_id', '!=', $keep))
            ->when($only, fn ($query) => $query->where('user_id', $only))
            ->delete();
        User::where('fcm_token', $token)
            ->when($keep, fn ($query) => $query->whereKeyNot($keep))
            ->when($only, fn ($query) => $query->whereKey($only))
            ->update(['fcm_token' => null]);
    }

    private function signedIn(User $user, string $device): JsonResponse
    {
        return response()->json(['token' => $this->signIn->token($user, $device), 'user' => $this->profile($user)]);
    }

    /** @return array<string, mixed> */
    private function profile(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'whatsapp' => $user->whatsapp_number,
            'avatar_url' => $user->avatar_url,
            'currency' => $user->currency_id ? $user->currency_name() : null,
            // the same rule as the website's "verified" pages, which ask only accounts that must verify
            'email_verified' => ! $user instanceof MustVerifyEmail || $user->hasVerifiedEmail(),
            'is_admin' => $user->isAdmin(),
            'can_use_ai' => SignedInWithGoogle::allows($user),
            'badge' => app(BadgeCardService::class)->badgeOf($user),
        ];
    }
}
