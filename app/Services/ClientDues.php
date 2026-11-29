<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * What clients still owe, never mixing currencies. The same invoices as the admin dues board.
 * Every sum runs in the database, so thousands of open invoices are never loaded into PHP.
 */
class ClientDues
{
    /** @return Builder<Invoice> */
    public static function openInvoices(): Builder
    {
        return Invoice::query()->where('unpaid', '>', 0)->whereIn('status', ['unpaid', 'partially_paid'])->where('archive', '0');
    }

    /**
     * @param  Builder<Invoice>  $invoices
     * @return list<array{currency: string|null, amount: float, count: int}>
     */
    public function totals(Builder $invoices): array
    {
        return $this->rows($this->sums($invoices->clone(), ['currency_id']));
    }

    /**
     * @param  list<int>  $userIds
     * @return Collection<int, list<array{currency: string|null, amount: float, count: int}>> keyed by user id
     */
    public function byClient(array $userIds): Collection
    {
        return $this->sums(self::openInvoices()->whereIn('user_id', $userIds), ['user_id', 'currency_id'])
            ->groupBy('user_id')
            ->map(fn (Collection $sums) => $this->rows($sums));
    }

    /**
     * @param  Builder<Invoice>  $invoices
     * @param  list<string>  $columns
     * @return Collection<int, object>
     */
    private function sums(Builder $invoices, array $columns): Collection
    {
        // toBase() keeps the model's scopes and leaves out its attribute logic
        return $invoices->toBase()->select($columns)
            ->selectRaw('SUM(unpaid) as amount, COUNT(*) as invoices')
            ->groupBy($columns)->orderBy('currency_id')->get();
    }

    /**
     * @param  Collection<int, object>  $sums
     * @return list<array{currency: string|null, amount: float, count: int}>
     */
    private function rows(Collection $sums): array
    {
        return $sums->map(fn (object $sum) => [
            'currency' => Currency::resolve($sum->currency_id)?->currency,
            'amount' => round((float) $sum->amount, 2),
            'count' => (int) $sum->invoices,
        ])->values()->all();
    }
}
