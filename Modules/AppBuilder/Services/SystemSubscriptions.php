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

    /** Systems the host knows how to run (the same ready programs as the trials) and that have a price. */
    public function offers(SoftwareProduct $product): bool
    {
        return isset(SystemTrials::CATALOG[$product->slug]) && $this->monthlyPrice($product) > 0;
    }

    /** The source code price over ten months, rounded to a whole number (5000 -> 500). */
    public function monthlyPrice(SoftwareProduct $product): float
    {
        return round($product->salePrice('source') / max(1, (int) config('saas_hosting.price_months', 10)));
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
    public function start(User $user, SoftwareProduct $product, string $businessName, string $subdomain, string $locale): SystemSubscription
    {
        return DB::transaction(function () use ($user, $product, $businessName, $subdomain, $locale) {
            $system = ClientSystem::create([
                'user_id' => $user->id,
                'name' => $product->localized('name', 'en').' - '.$businessName,
                'site_url' => 'https://'.$subdomain.'.'.config('saas_hosting.domain'),
                'currency_id' => Currency::where('currency', $product->saleCurrency())->value('id') ?? $user->currency_id,
                'monthly_price' => $this->monthlyPrice($product),
                'sales_percent' => 0,
                'grace_days' => (int) config('saas_hosting.grace_days', 3),
                'next_bill_at' => now(),
            ]);

            $subscription = SystemSubscription::create([
                'user_id' => $user->id,
                'client_system_id' => $system->id,
                'product_slug' => $product->slug,
                'starter' => SystemTrials::CATALOG[$product->slug]['starter'],
                'business_name' => $businessName,
                'subdomain' => $subdomain,
                'status' => SystemSubscription::WAITING_PAYMENT,
                'locale' => $locale,
            ]);
            $this->billing->billDue($system, now());

            return $subscription;
        });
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
