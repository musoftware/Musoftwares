<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\User;
use App\Support\BusinessMoney;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * What a client really owes: the unpaid invoices minus the client's balance, never below zero. A negative
 * balance is a debt, so it adds to the due. Suspended and archived invoices are not owed, as on the website.
 * Invoices in other currencies are exchanged at today's rate; the result is netted in the client's currency
 * and read in the business currency. Invoices are summed in the database, never loaded one by one.
 *
 * @phpstan-type Line array{currency: string|null, amount: float}
 * @phpstan-type Owed array{currency: string|null, invoices: float|null, balance: float|null, due: float|null, due_client: float|null, lines: list<Line>}
 */
class ClientDues
{
    public function __construct(private readonly BusinessMoney $money) {}

    /** @return Builder<Invoice> */
    public static function openInvoices(): Builder
    {
        return Invoice::query()->where('unpaid', '>', 0)->whereIn('status', ['unpaid', 'partially_paid'])
            ->where('is_suspended', false)->where('archive', '0');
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
            ->toBase()->select(['id', 'currency_id', 'user_balance'])->get()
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
     * The sum of many clients' dues, one line per currency (one line unless a rate is missing).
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
        $inClient = $sums->map(fn (object $sum) => $this->money->convert((float) $sum->amount, $sum->currency_id, $currencyId));
        $dueClient = ! $currencyId || $inClient->containsStrict(null) ? null : max(0.0, round((float) $inClient->sum() - $balance, 2));
        $due = $dueClient === null ? null : $this->money->convert($dueClient, $currencyId, $this->money->id());
        if ($due === null) {
            // without a currency or a rate nothing can be netted: show what the invoices say, per currency
            return ['currency' => $this->money->code(), 'invoices' => null, 'balance' => null, 'due' => null, 'due_client' => $dueClient,
                'lines' => $sums->map(fn (object $sum) => $this->money->show((float) $sum->amount, $sum->currency_id))->values()->all()];
        }

        return [
            'currency' => $this->money->code(),
            'invoices' => $this->money->convert((float) $inClient->sum(), $currencyId, $this->money->id()),
            'balance' => $this->money->convert($balance, $currencyId, $this->money->id()),
            'due' => $due,
            'due_client' => $dueClient,
            'lines' => $due > 0 ? [['currency' => $this->money->code(), 'amount' => $due]] : [],
        ];
    }
}
