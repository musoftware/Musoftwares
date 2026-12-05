<?php

namespace Modules\AppBuilder\Services;

use App\Services\ClientSystems\SystemStatus;
use Illuminate\Support\Facades\Log;
use Modules\AppBuilder\Models\SystemSubscription;

/**
 * The hosting server's side of subscriptions. Its agent asks what to make and what to keep; a copy that is not in
 * the keep list (ended, or failed and not retried) is removed there. A locked copy is kept: it shows the pay screen
 * and keeps its data. The agent makes the copy's owner account and reports its address and password.
 */
class SubscriptionHosting
{
    public const HEARTBEAT = 'saas-host';

    public function __construct(private readonly WorkerHeartbeat $heartbeat) {}

    public function noteCall(): void
    {
        $this->heartbeat->beat(self::HEARTBEAT);
    }

    /**
     * start: copies to make; keep: every copy that stays; limits: each kept copy's plan limits now (a plan change
     * reaches a running copy this way).
     *
     * @return array{start: list<array<string, mixed>>, keep: list<string>, limits: array<string, array<string, int|float|string>>}
     */
    public function forHost(): array
    {
        $open = SystemSubscription::with(['user:id,name,email', 'clientSystem'])
            ->whereIn('status', [SystemSubscription::WAITING_PAYMENT, SystemSubscription::SETTING_UP, SystemSubscription::LIVE])
            ->get();
        $paid = $open->filter(fn (SystemSubscription $subscription) => $this->paidOnce($subscription));

        return [
            'start' => $paid->where('status', '!=', SystemSubscription::LIVE)->map(fn ($subscription) => $this->card($subscription))->values()->all(),
            'keep' => $paid->pluck('uuid')->values()->all(),
            'limits' => $paid->mapWithKeys(fn ($subscription) => [$subscription->uuid => $this->limits($subscription)])->all(),
        ];
    }

    public function starting(SystemSubscription $subscription): bool
    {
        if (! $this->isWanted($subscription)) {
            return false;
        }
        $subscription->forceFill(['status' => SystemSubscription::SETTING_UP, 'failure' => null])->save();

        return true;
    }

    /** false: the subscription ended meanwhile, and the agent removes the copy. */
    public function started(SystemSubscription $subscription, string $url, string $login, string $password): bool
    {
        if (! $this->isWanted($subscription)) {
            return false;
        }
        $firstTime = $subscription->status !== SystemSubscription::LIVE;
        $subscription->forceFill([
            'status' => SystemSubscription::LIVE, 'url' => $url, 'login_email' => $login, 'password' => $password,
            'failure' => null, 'started_at' => $subscription->started_at ?? now(),
        ])->save();
        $subscription->clientSystem?->forceFill(['site_url' => $url])->save();
        if ($firstTime) {
            app(SystemSubscriptionAlerts::class)->live($subscription);
        }

        return true;
    }

    public function failed(SystemSubscription $subscription, string $reason): bool
    {
        if (! $this->isWanted($subscription)) {
            return false;
        }
        $subscription->forceFill(['status' => SystemSubscription::FAILED, 'failure' => mb_substr($reason, 0, 500)])->save();
        Log::warning('System subscription: the host could not make the copy', ['subscription' => $subscription->uuid, 'reason' => $reason]);
        app(SystemSubscriptionAlerts::class)->failed($subscription);

        return true;
    }

    /** The owner asks the host to try a failed copy again. */
    public function retry(SystemSubscription $subscription): void
    {
        if ($subscription->status === SystemSubscription::FAILED) {
            $subscription->forceFill(['status' => SystemSubscription::SETTING_UP, 'failure' => null])->save();
        }
    }

    private function isWanted(SystemSubscription $subscription): bool
    {
        return $subscription->status !== SystemSubscription::ENDED && $subscription->trashed() === false;
    }

    /**
     * The first month is paid when it has a bill and the license is no longer locked by it (paid, or opened by the
     * owner). With no bill at all nothing was charged yet, so nothing is made.
     */
    private function paidOnce(SystemSubscription $subscription): bool
    {
        $system = $subscription->clientSystem;
        if ($system === null) {
            return false;
        }

        return $subscription->status !== SystemSubscription::WAITING_PAYMENT
            || $subscription->onTrial()
            || ($system->bills()->exists() && SystemStatus::of($system, now())->state !== SystemStatus::LOCKED);
    }

    /**
     * The plan's caps: users and storage_mb are enforced by the copy (saas-guard), memory_mb and cpus by Docker.
     * A plan removed from the settings falls back to the first plan, never to no limits.
     *
     * @return array{plan: string, users: int, storage_mb: int, memory_mb: int, cpus: float}
     */
    private function limits(SystemSubscription $subscription): array
    {
        $plans = (array) config('saas_hosting.plans', []);
        $key = isset($plans[$subscription->plan]) ? $subscription->plan : (string) array_key_first($plans);
        $plan = $plans[$key];

        return ['plan' => $key, 'users' => (int) $plan['users'], 'storage_mb' => (int) $plan['storage_mb'], 'memory_mb' => (int) $plan['memory_mb'], 'cpus' => (float) $plan['cpus']];
    }

    /** What the agent needs to make the copy, with the license settings for the saas-guard package. */
    private function card(SystemSubscription $subscription): array
    {
        $system = $subscription->clientSystem;

        return [
            'uuid' => $subscription->uuid,
            'starter' => $subscription->starter,
            'subdomain' => $subscription->subdomain,
            'host' => $subscription->subdomain.'.'.config('saas_hosting.domain'),
            'business_name' => $subscription->business_name,
            'locale' => $subscription->locale,
            'owner' => ['name' => $subscription->user?->name, 'email' => $subscription->user?->email],
            'limits' => $this->limits($subscription),
            'env' => [
                'SAAS_GUARD_ENABLED' => 'true',
                'SAAS_GUARD_API_BASE' => url('/api/client-systems'),
                'SAAS_GUARD_KEY' => $system->api_key,
                'SAAS_GUARD_SECRET' => $system->api_secret,
                'SAAS_GUARD_PUBLIC_KEY' => base64_encode((string) $system->signing_public_key),
                // where the customer changes the plan; the agent writes the limits from `limits` on every change
                'SAAS_GUARD_MANAGE_URL' => route('system-subscriptions.show', $subscription->product_slug),
            ],
        ];
    }
}
