<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\PaymentLink;
use App\Models\Transaction;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;

/** The rows of the app's admin lists. Each reads stored columns only, so a long list costs a fixed number of queries. */
class MobileAdminRows
{
    public const PER_PAGE = 30;

    /** @return Builder<Invoice> */
    public static function invoicesOf(User $user): Builder
    {
        return Invoice::query()->where('user_id', $user->id)->with('items:id,invoice_id,item_title')->latest('id');
    }

    /** @return Builder<Transaction> */
    public static function transactionsOf(User $user): Builder
    {
        return Transaction::query()->where('user_id', $user->id)->latest('id');
    }

    /** @return Builder<PaymentLink> */
    public static function paymentLinks(): Builder
    {
        return PaymentLink::query()->with(['currency', 'client:id,name'])->latest('id');
    }

    /**
     * One page after the cursor: the thousandth page costs the same as the first.
     *
     * @return array{rows: list<array<string, mixed>>, next: string|null}
     */
    public static function page(Builder $query, Closure $row): array
    {
        /** @var CursorPaginator $page */
        $page = $query->cursorPaginate(self::PER_PAGE);

        return [
            'rows' => collect($page->items())->map($row)->values()->all(),
            'next' => $page->nextCursor()?->encode(),
        ];
    }

    /** @return array<string, mixed> */
    public static function invoice(Invoice $invoice): array
    {
        // a suspended invoice is not owed, so it has nothing to share or collect
        $open = in_array($invoice->status, ['unpaid', 'partially_paid'], true) && ! $invoice->is_suspended;
        $money = app(BusinessMoney::class);
        $shown = (float) ($open ? $invoice->unpaid_total() : $invoice->total());
        $other = (int) $invoice->currency_id !== $money->id();

        return [
            'id' => $invoice->id,
            'title' => $invoice->items->first()?->item_title,
            'status' => $invoice->is_suspended ? 'suspended' : $invoice->status,
            // an invoice keeps its own currency, which is what gets shared and paid
            'total' => round((float) $invoice->total(), 2),
            'remaining' => $open ? round((float) $invoice->unpaid_total(), 2) : 0,
            'currency' => $money->code($invoice->currency_id),
            // the same amount in the business currency, when it differs
            'business' => $other ? $money->show($shown, $invoice->currency_id) : null,
            'date' => $invoice->created_at?->format('Y-m-d'),
        ];
    }

    /** @return array<string, mixed> */
    public static function transaction(Transaction $entry): array
    {
        return [
            'id' => $entry->id,
            'type' => $entry->type,
            ...app(BusinessMoney::class)->show((float) $entry->amount, $entry->currency_id),
            'reason' => $entry->reason,
            'date' => $entry->created_at?->format('Y-m-d'),
        ];
    }

    /** @return array<string, mixed> */
    public static function link(PaymentLink $link): array
    {
        return [
            'id' => $link->id,
            'title' => $link->title,
            'amount' => (float) $link->amount,
            'currency' => $link->currency?->currency,
            'status' => $link->status,
            'client_name' => $link->client?->name,
            'url' => route('guest.payment-links.show', $link->uuid),
            'date' => $link->created_at?->format('Y-m-d'),
        ];
    }
}
