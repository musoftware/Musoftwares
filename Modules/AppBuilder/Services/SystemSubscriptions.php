<?php

namespace Modules\AppBuilder\Services;

use App\Models\ClientSystem;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\User;
use App\Services\ClientSystems\SystemBilling;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Modules\AppBuilder\Models\SystemSubscription;
use Modules\SoftwareStore\Models\SoftwareProduct;

/**
 * The customer's side of renting a ready system by the month. Each subscription is a client system: its monthly
 * bills, grace days and lock are the client systems' own, and the copy on the host checks its license through
 * the musoftware/saas-guard package. The first month is billed at once and the copy is made only after it is paid.
 */
class SystemSubscriptions
{
    /** Names our own services use, never given to a customer's copy. */
    private const RESERVED = [
        'www', 'api', 'admin', 'app', 'mail', 'webmail', 'smtp', 'imap', 'pop', 'ftp', 'cpanel', 'ns1', 'ns2', 'muhub',
        'demo', 'blog', 'shop', 'store', 'help', 'support', 'status', 'cdn', 'static', 'dev', 'test', 'staging', 'builder',
    ];

    /** Prefixes the build PC uses for trials (demo-xxxx) and its tunnels (cb-...). */
    private const RESERVED_PREFIXES = ['demo-', 'cb-'];

    public function __construct(
        private readonly WorkerHeartbeat $heartbeat,
        private readonly SystemBilling $billing,
    ) {}

    /** Node.js systems: the license package is Laravel only, so they are not rented yet. */
    private const NOT_RENTED = ['teachers-video-platform', 'ai-chatbot-system'];

    /** Laravel systems the host knows how to run (the same ready programs as the trials) that have a price. */
    public function offers(SoftwareProduct $product): bool
    {
        return isset(SystemTrials::CATALOG[$product->slug])
            && ! in_array($product->slug, self::NOT_RENTED, true)
            && $this->monthlyPrice($product) > 0;
    }

    /** @return array<string, array{price_factor: float, users: int, storage_mb: int, memory_mb: int, cpus: float}> */
    public function plans(): array
    {
        return (array) config('saas_hosting.plans', []);
    }

    public function defaultPlan(): string
    {
        return (string) array_key_first($this->plans());
    }

    public function isPlan(?string $plan): bool
    {
        return $plan !== null && isset($this->plans()[$plan]);
    }

    /** The plan's monthly price: the source code price over ten months times the plan's factor, a whole number. */
    public function monthlyPrice(SoftwareProduct $product, ?string $plan = null): float
    {
        $base = $product->salePrice('source') / max(1, (int) config('saas_hosting.price_months', 10));
        $factor = (float) ($this->plans()[$plan ?? $this->defaultPlan()]['price_factor'] ?? 1);

        return round($base * $factor);
    }

    /**
     * Moves the subscription to another plan. The new limits reach the copy on the host's next call; the new
     * price is used from the next monthly bill.
     */
    public function changePlan(SystemSubscription $subscription, SoftwareProduct $product, string $plan): void
    {
        DB::transaction(function () use ($subscription, $product, $plan) {
            $subscription->forceFill(['plan' => $plan])->save();
            $subscription->clientSystem?->forceFill(['monthly_price' => $this->monthlyPrice($product, $plan)])->save();
        });
    }

    public function hostOnline(): bool
    {
        return (string) config('saas_hosting.host_token') !== ''
            && $this->heartbeat->seenWithin(SubscriptionHosting::HEARTBEAT, (int) config('saas_hosting.host_fresh_seconds', 300));
    }

    /** The button shows only when the host can make the copy now. */
    public function shownFor(SoftwareProduct $product): bool
    {
        return $this->offers($product) && $this->hostOnline();
    }

    /** The account's subscription to this system that still counts, or its latest one. */
    public function latest(User $user, string $productSlug): ?SystemSubscription
    {
        return SystemSubscription::where('user_id', $user->id)->where('product_slug', $productSlug)->latest('id')->first();
    }

    /** Why this account cannot subscribe now (a translation key), or null when it can. */
    public function refusal(User $user, SoftwareProduct $product): ?string
    {
        return match (true) {
            ! $this->offers($product) => 'not_offered',
            $this->latest($user, $product->slug)?->isOpen() === true => 'already',
            ! $this->hostOnline() => 'host_down',
            default => null,
        };
    }

    /** Why this address cannot be used (a translation key), or null when it is free. */
    public function addressProblem(string $subdomain): ?string
    {
        $reserved = in_array($subdomain, self::RESERVED, true)
            || collect(self::RESERVED_PREFIXES)->contains(fn (string $prefix) => str_starts_with($subdomain, $prefix));

        return match (true) {
            $reserved => 'address_reserved',
            SystemSubscription::withTrashed()->where('subdomain', $subdomain)->exists() => 'address_taken',
            default => null,
        };
    }

    /**
     * Makes the subscription and its client system, and bills the first month now (it locks until paid). All or
     * nothing: when the first bill cannot be made (no exchange rate today for the customer's wallet currency),
     * nothing is kept and MissingExchangeRateException reaches the caller.
     */
    public function start(User $user, SoftwareProduct $product, string $plan, string $businessName, string $subdomain, string $locale, bool $trial = false): SystemSubscription
    {
        $trialEnd = $trial ? now()->addDays($this->trialDays()) : null;

        return DB::transaction(function () use ($user, $product, $plan, $businessName, $subdomain, $locale, $trialEnd) {
            $system = ClientSystem::create([
                'user_id' => $user->id,
                'name' => $product->localized('name', 'en').' - '.$businessName,
                'site_url' => 'https://'.$subdomain.'.'.config('saas_hosting.domain'),
                'currency_id' => Currency::where('currency', $product->saleCurrency())->value('id') ?? $user->currency_id,
                'monthly_price' => $this->monthlyPrice($product, $plan),
                'sales_percent' => 0,
                'grace_days' => (int) config('saas_hosting.grace_days', 3),
                'next_bill_at' => $trialEnd ?? now(),
            ]);

            $subscription = SystemSubscription::create([
                'user_id' => $user->id,
                'client_system_id' => $system->id,
                'product_slug' => $product->slug,
                'starter' => SystemTrials::CATALOG[$product->slug]['starter'],
                'business_name' => $businessName,
                'subdomain' => $subdomain,
                'plan' => $plan,
                'status' => SystemSubscription::WAITING_PAYMENT,
                'locale' => $locale,
                'trial_ends_at' => $trialEnd,
            ]);
            $this->billing->billDue($system, now());

            return $subscription;
        });
    }

    public function trialDays(): int
    {
        return max(0, (int) config('saas_hosting.trial_days', 0));
    }

    /** One free week per account and system: a second one would let anyone keep a copy for free by starting again. */
    public function canTry(User $user, SoftwareProduct $product): bool
    {
        return $this->trialDays() > 0 && ! SystemSubscription::withTrashed()
            ->where('user_id', $user->id)->where('product_slug', $product->slug)->whereNotNull('trial_ends_at')->exists();
    }

    /** The first month's invoice while it waits to be paid. */
    public function unpaidInvoice(SystemSubscription $subscription): ?Invoice
    {
        $bill = $subscription->clientSystem?->bills()->with('invoice')->oldest('due_at')->first();

        return $bill?->invoice && $bill->invoice->status !== 'paid' ? $bill->invoice : null;
    }

    /** The invoice page that takes the payment online, without asking the customer to sign in again. */
    public function payUrl(Invoice $invoice): string
    {
        return URL::signedRoute('guest.invoices.show', ['invoice' => $invoice->id]);
    }

    /** No more bills; the host removes the copy on its next call. Called by the customer or the owner. */
    public function end(SystemSubscription $subscription): void
    {
        DB::transaction(function () use ($subscription) {
            $subscription->forceFill(['status' => SystemSubscription::ENDED, 'ended_at' => now()])->save();
            $subscription->clientSystem?->forceFill(['next_bill_at' => null, 'manually_locked' => true])->save();
            $subscription->clientSystem?->bills()->with('invoice')->get()
                ->each(fn ($bill) => $bill->invoice && $bill->invoice->status === 'unpaid' && $bill->invoice->forceFill(['status' => 'cancelled'])->save());
        });
    }
}
