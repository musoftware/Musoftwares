<?php

namespace App\Services;

use App\Exceptions\MissingExchangeRateException;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * What a client really owes: the unpaid invoices (the same ones as the admin dues board) minus the client's
 * balance, in the client's currency, never below zero. A negative balance is a debt, so it adds to the due.
 * Invoices are summed in the database, so thousands of them are never loaded into PHP.
 *
 * @phpstan-type Line array{currency: string|null, amount: float}
 * @phpstan-type Owed array{currency: string|null, invoices: float|null, balance: float, due: float|null, lines: list<Line>}
 */
class ClientDues
{
    private const CHUNK = 1000;

    /** @return Builder<Invoice> */
    public static function openInvoices(): Builder
    {
        return Invoice::query()->where('unpaid', '>', 0)->whereIn('status', ['unpaid', 'partially_paid'])->where('archive', '0');
    }

    /**
     * Every client who has open invoices or a negative balance, or only the given ones among them.
     *
     * @param  list<int>|null  $userIds
     * @return Collection<int, Owed> keyed by user id
     */
    public function of(?array $userIds = null): Collection
    {
        $invoices = $this->invoiceSums($userIds);

        return User::query()
            ->when($userIds !== null, fn (Builder $q) => $q->whereIn('id', $userIds))
            ->where(fn (Builder $q) => $q->whereIn('id', self::openInvoices()->select('user_id'))->orWhere('user_balance', '<', 0))
            ->toBase()->select(['id', 'currency_id', 'user_balance'])
            ->lazyById(self::CHUNK)
            ->collect()
            ->mapWithKeys(fn (object $user) => [
                $user->id => $this->owed($user->currency_id, (float) $user->user_balance, $invoices->get($user->id, collect())),
            ]);
    }

    /**
     * One client, also when nothing is owed.
     *
     * @return Owed
     */
    public function ofClient(User $user): array
    {
        return $this->of([$user->id])->get($user->id) ?? $this->owed($user->currency_id, (float) $user->user_balance, collect());
    }

    /**
     * The sum of many clients' dues, one line per currency.
     *
     * @param  Collection<int, Owed>  $owed
     * @return list<Line>
     */
    public function totals(Collection $owed): array
    {
        return $owed->flatMap(fn (array $client) => $client['lines'])
            ->groupBy('currency')
            ->map(fn (Collection $lines, $currency) => ['currency' => $currency, 'amount' => round((float) $lines->sum('amount'), 2)])
            ->values()->all();
    }

    /**
     * @param  list<int>|null  $userIds
     * @return Collection<int, Collection<int, object>> keyed by user id
     */
    private function invoiceSums(?array $userIds): Collection
    {
        // toBase() keeps the model's scopes and leaves out its attribute logic
        return self::openInvoices()
            ->when($userIds !== null, fn (Builder $q) => $q->whereIn('user_id', $userIds))
            ->toBase()->select(['user_id', 'currency_id'])
            ->selectRaw('SUM(unpaid) as amount')
            ->groupBy(['user_id', 'currency_id'])->orderBy('currency_id')->get()
            ->groupBy('user_id');
    }

    /**
     * @param  Collection<int, object>  $sums
     * @return Owed
     */
    private function owed(int|string|null $currencyId, float $balance, Collection $sums): array
    {
        $currency = Currency::resolve($currencyId)?->currency;
        $invoices = $this->inCurrency($sums, $currencyId);
        $due = $invoices === null ? null : max(0.0, round($invoices - $balance, 2));
        // without a currency or a rate nothing can be netted: show what the invoices say, per currency
        $lines = $due === null
            ? $sums->map(fn (object $sum) => ['currency' => Currency::resolve($sum->currency_id)?->currency, 'amount' => round((float) $sum->amount, 2)])->values()->all()
            : ($due > 0 ? [['currency' => $currency, 'amount' => $due]] : []);

        return ['currency' => $currency, 'invoices' => $invoices, 'balance' => round($balance, 2), 'due' => $due, 'lines' => $lines];
    }

    /** @param Collection<int, object> $sums */
    private function inCurrency(Collection $sums, int|string|null $currencyId): ?float
    {
        if (! $currencyId) {
            return null;
        }

        try {
            return round((float) $sums->sum(fn (object $sum) => (float) CurrenciesExchange::RateToday($sum->amount, $sum->currency_id, $currencyId)), 2);
        } catch (MissingExchangeRateException) {
            return null;
        }
    }
}
