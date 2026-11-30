<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\User;
use App\Support\BusinessMoney;
use App\Support\SiteNav;
use Closure;

/**
 * The ready message an admin sends a client about what they owe: the open invoices, the balance that is
 * already taken off, the amount left, and where to pay. Written in the client's own money.
 */
class DueReminder
{
    /** More invoices than this are summed up in one line, so the message stays readable. */
    private const LISTED = 5;

    public function __construct(private readonly ClientDues $dues, private readonly BusinessMoney $money) {}

    /**
     * @param  Closure(Invoice): string  $payLink  makes the link that pays one invoice
     * @return array{messages: array{ar: string, en: string}, language: string, due: float|null}
     */
    public function for(User $client, Closure $payLink): array
    {
        $owed = $this->dues->ofClient($client);
        $open = ClientDues::openInvoices()->where('user_id', $client->id)->with('items:id,invoice_id,item_title')->oldest('id');
        $count = $open->clone()->count();
        $invoices = $open->limit(self::LISTED)->get();
        // invoices are paid oldest first, so one link is enough
        $link = $invoices->isEmpty() ? route('billing.invoices.index') : $payLink($invoices->first());
        $appLink = route('download-app');
        $due = $owed['due_client'];

        $messages = collect(['ar', 'en'])->mapWithKeys(function (string $locale) use ($client, $invoices, $count, $due, $link, $appLink) {
            $lines = $invoices->map(fn (Invoice $invoice) => __('mobile_app.reminder.invoice', [
                'number' => $invoice->id,
                'title' => $invoice->items->first()?->item_title ?? '',
                'amount' => $this->amount($invoice->unpaid_total(), $invoice->currency_id),
            ], $locale));
            if ($count > $invoices->count()) {
                $lines->push(__('mobile_app.reminder.more', ['count' => $count - $invoices->count()], $locale));
            }

            return [$locale => implode("\n", array_filter([
                __('mobile_app.reminder.hello', ['name' => $client->name], $locale),
                '',
                $lines->isEmpty() ? null : __('mobile_app.reminder.invoices', [], $locale),
                $lines->isEmpty() ? null : $lines->implode("\n"),
                (float) $client->user_balance > 0 ? __('mobile_app.reminder.balance', ['amount' => $this->amount((float) $client->user_balance, $client->currency_id)], $locale) : null,
                $due === null ? null : __('mobile_app.reminder.due', ['amount' => $this->amount($due, $client->currency_id)], $locale),
                '',
                __('mobile_app.reminder.pay', ['url' => $link], $locale),
                '',
                __('mobile_app.reminder.app', ['url' => $appLink], $locale),
                '',
                __('mobile_app.reminder.thanks', ['brand' => SiteNav::BRAND], $locale),
            ], fn (?string $line) => $line !== null))];
        });

        return [
            'messages' => $messages->all(),
            'language' => $client->lang === 'en' ? 'en' : 'ar',
            'due' => $due,
        ];
    }

    private function amount(float $amount, int|string|null $currencyId): string
    {
        return number_format($amount, round($amount, 2) == (int) $amount ? 0 : 2).' '.$this->money->code($currencyId);
    }
}
