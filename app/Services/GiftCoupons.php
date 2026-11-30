<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\User;
use App\Support\BusinessMoney;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * The weekly discount a client gets by opening the app. One use, on one of three things: an open invoice,
 * a wallet top-up, or a program from the store (by its code). The system makes and ends them by itself.
 */
class GiftCoupons
{
    public function __construct(private readonly BusinessMoney $money) {}

    /** This week's coupon, used or not. A new one is made once the last one ended. */
    public function current(User $user): Coupon
    {
        return DB::transaction(function () use ($user) {
            // two taps at once must not make two coupons
            User::query()->whereKey($user->id)->lockForUpdate()->first();

            return $this->latest($user) ?? $this->issue($user);
        });
    }

    /** This week's coupon when it can still be used. */
    public function usable(User $user): ?Coupon
    {
        $coupon = $this->latest($user);

        return $coupon?->isActive() ? $coupon : null;
    }

    /** @return array<string, mixed> */
    public function state(User $user): array
    {
        $coupon = $this->current($user);
        $used = CouponRedemption::where('coupon_id', $coupon->id)->latest('id')->first();

        return [
            'code' => $coupon->code,
            'percent' => (float) $coupon->discount_percentage,
            'max_discount' => (float) $coupon->max_discount_amount,
            'min_top_up' => (float) config('gifts.min_top_up_egp'),
            'currency' => $this->money->code($coupon->currency_id),
            'expires_at' => $coupon->expires_at->toIso8601String(),
            'usable' => $coupon->isActive(),
            'saved' => $used ? ['amount' => round((float) $used->discount_amount, 2), 'currency' => $this->money->code($used->currency_id)] : null,
        ];
    }

    /** What this coupon would take off the invoice now; zero when it cannot be used on it. */
    public function discountFor(User $user, Invoice $invoice): float
    {
        $coupon = $this->usable($user);
        if (! $coupon || ! $this->isOpen($user, $invoice)) {
            return 0.0;
        }

        return $coupon->calculateDiscount((float) $invoice->unpaid_total(), (int) $invoice->currency_id);
    }

    /** Lowers the invoice. It stays low only if the invoice is paid before the coupon ends. */
    public function applyToInvoice(User $user, Invoice $invoice): float
    {
        return DB::transaction(function () use ($user, $invoice) {
            $coupon = $this->lockUsable($user);
            $discount = $coupon ? $this->discountFor($user, $invoice) : 0.0;
            if ($discount <= 0) {
                return 0.0;
            }
            $invoice->update(['second_discount' => (float) $invoice->second_discount + $discount]);
            $this->redeem($coupon, $discount, (int) $invoice->currency_id, ['invoice_id' => $invoice->id]);

            return $discount;
        });
    }

    /** Extra wallet money on a big enough top-up, in the same transaction that credits the deposit. */
    public function rewardTopUp(User $user, float $amount, int $currencyId): void
    {
        $egp = $this->egp();
        $paid = $this->money->convert($amount, $currencyId, $egp);
        if ($paid === null || $paid < (float) config('gifts.min_top_up_egp')) {
            return;
        }
        $coupon = $this->lockUsable($user);
        $bonus = $coupon?->calculateDiscount($paid, $egp) ?? 0.0;
        if ($bonus <= 0) {
            return;
        }
        $transaction = $user->add_balance($bonus, __('gifts.top_up_reason', ['code' => $coupon->code]), 'earned', $egp);
        $this->redeem($coupon, $bonus, $egp, ['transaction_id' => $transaction]);
    }

    /** Takes the discount back from invoices that were not paid in time. Returns how many. */
    public function releaseUnpaid(): int
    {
        $late = CouponRedemption::whereNotNull('invoice_id')
            ->whereHas('coupon', fn ($q) => $q->whereNotNull('user_id')->whereBetween('expires_at', [now()->subDays(30), now()]))
            ->get();

        return $late->filter(fn (CouponRedemption $redemption) => $this->release($redemption))->count();
    }

    private function release(CouponRedemption $redemption): bool
    {
        return DB::transaction(function () use ($redemption) {
            $invoice = Invoice::withoutLegalWindow()->whereKey($redemption->invoice_id)->lockForUpdate()->first();
            if (! $invoice || $invoice->status === 'paid') {
                return false;
            }
            $invoice->update(['second_discount' => max(0, (float) $invoice->second_discount - (float) $redemption->discount_amount)]);
            $redemption->delete();

            return true;
        });
    }

    private function latest(User $user): ?Coupon
    {
        return Coupon::where('user_id', $user->id)->where('expires_at', '>', now())->latest('id')->first();
    }

    private function isOpen(User $user, Invoice $invoice): bool
    {
        return (int) $invoice->user_id === (int) $user->id && ! $invoice->is_suspended
            && in_array($invoice->status, ['unpaid', 'partially_paid'], true) && (float) $invoice->unpaid_total() > 0;
    }

    private function lockUsable(User $user): ?Coupon
    {
        $coupon = $this->usable($user);
        if (! $coupon) {
            return null;
        }
        $locked = Coupon::whereKey($coupon->id)->lockForUpdate()->first();

        return $locked?->isActive() ? $locked : null;
    }

    /** @param  array<string, int|null>  $on */
    private function redeem(Coupon $coupon, float $amount, int $currencyId, array $on): void
    {
        $coupon->increment('current_uses');
        CouponRedemption::create($on + [
            'coupon_id' => $coupon->id, 'user_id' => $coupon->user_id, 'discount_amount' => $amount, 'currency_id' => $currencyId,
        ]);
    }

    private function issue(User $user): Coupon
    {
        return Coupon::create([
            'code' => 'GIFT-'.Str::upper(Str::random(8)),
            'name' => 'Weekly app gift',
            'type' => 'percentage',
            'discount_percentage' => config('gifts.percent'),
            'max_discount_amount' => config('gifts.max_discount_egp'),
            'currency_id' => $this->egp(),
            'user_id' => $user->id,
            'max_uses_per_user' => 1,
            'max_total_uses' => 1,
            'current_uses' => 0,
            'starts_at' => now(),
            'expires_at' => now()->addDays((int) config('gifts.valid_days')),
            'is_active' => true,
        ]);
    }

    private function egp(): int
    {
        return (int) (Currency::where('currency', 'EGP')->value('id') ?? $this->money->id());
    }
}
