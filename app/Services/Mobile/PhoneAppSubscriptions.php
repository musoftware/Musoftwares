<?php

namespace App\Services\Mobile;

use App\Events\InvoiceCreated;
use App\Models\CurrenciesExchange;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PhoneAppPayment;
use App\Models\SerialSoftware;
use App\Models\SerialSoftwareLicense;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Online payment for a paid phone app, or a paid part of one (like downloads in the IPTV app), with no sales page:
 * the app opens a signed link, the link makes one invoice for one period, and paying the invoice extends the
 * account's license by that period (from its end when it still runs, else from now). Renewing is paying again.
 */
final class PhoneAppSubscriptions
{
    /** How long a link the app opens stays valid. */
    private const LINK_DAYS = 2;

    /** A paid record with a price and a period can be paid online. */
    public function sellsOnline(SerialSoftware $software): bool
    {
        return $software->requires_payment && (float) $software->price > 0
            && in_array($software->billing_cycle, [SerialSoftware::CYCLE_MONTHLY, SerialSoftware::CYCLE_ANNUAL, SerialSoftware::CYCLE_LIFETIME], true);
    }

    /** The link the app opens in the browser to pay; it works without signing in again. */
    public function payLink(User $user, SerialSoftware $software): string
    {
        return URL::temporarySignedRoute('phone-apps.pay', now()->addDays(self::LINK_DAYS), ['software' => $software->id, 'user' => $user->id]);
    }

    /** The unpaid invoice of this account for this app, or a new one. Throws MissingExchangeRateException when the rate is missing. */
    public function invoiceFor(User $user, SerialSoftware $software): Invoice
    {
        $open = PhoneAppPayment::where('user_id', $user->id)->where('serial_software_id', $software->id)->whereNull('paid_at')
            ->whereHas('invoice', fn ($query) => $query->where('status', 'unpaid'))->latest('id')->first();
        if ($open) {
            return $open->invoice;
        }
        $invoice = DB::transaction(fn () => $this->newInvoice($user, $software));
        $this->announce($invoice);

        return $invoice->fresh();
    }

    public function payUrl(Invoice $invoice): string
    {
        return URL::signedRoute('guest.invoices.show', ['invoice' => $invoice->id]);
    }

    /** Called for every paid invoice: extends the license once when the invoice is a phone app period. */
    public function applyPaid(Invoice $invoice): void
    {
        DB::transaction(function () use ($invoice) {
            $payment = PhoneAppPayment::where('invoice_id', $invoice->id)->whereNull('paid_at')->lockForUpdate()->first();
            if ($payment === null) {
                return;
            }
            $this->extend($payment);
            $payment->forceFill(['paid_at' => now()])->save();
        });
    }

    private function newInvoice(User $user, SerialSoftware $software): Invoice
    {
        $amount = (float) CurrenciesExchange::RateToday((float) $software->price, $software->currency ?: 'EGP', $user->currency_id);
        $invoice = Invoice::create([
            'uuid' => (string) Str::uuid(),
            'user_id' => $user->id,
            'currency_id' => $user->currency_id,
            'status' => 'unpaid',
            'job_status' => 'pending',
            'paid' => 0,
            'is_suspended' => false,
            'due_date' => now()->toDateString(),
        ]);
        InvoiceItem::create(['invoice_id' => $invoice->id, 'item_title' => $this->title($software), 'item_type' => 'simple', 'qty' => 1, 'amount' => $amount]);
        $invoice->forceFill(['unpaid' => $invoice->total(true)])->save();
        PhoneAppPayment::create(['user_id' => $user->id, 'serial_software_id' => $software->id, 'invoice_id' => $invoice->id, 'billing_cycle' => $software->billing_cycle]);

        return $invoice;
    }

    private function title(SerialSoftware $software): string
    {
        return __('apk_gallery.pay_invoice_'.$software->billing_cycle, ['app' => $software->name]);
    }

    private function extend(PhoneAppPayment $payment): void
    {
        $license = SerialSoftwareLicense::firstOrNew(['user_id' => $payment->user_id, 'serial_software_id' => $payment->serial_software_id]);
        $stillRuns = $license->exists && $license->status === SerialSoftwareLicense::STATUS_ACTIVE;
        if ($stillRuns && $license->expires_at === null) {
            return;
        }
        $from = $stillRuns && $license->expires_at->isFuture() ? $license->expires_at : now();
        $license->fill(['status' => SerialSoftwareLicense::STATUS_ACTIVE, 'expires_at' => $this->periodEnd($from, $payment->billing_cycle)]);
        $license->max_devices ??= 1;
        $license->save();
    }

    private function periodEnd(CarbonInterface $from, string $cycle): ?CarbonInterface
    {
        return match ($cycle) {
            SerialSoftware::CYCLE_ANNUAL => $from->copy()->addYearNoOverflow(),
            SerialSoftware::CYCLE_LIFETIME => null,
            default => $from->copy()->addMonthNoOverflow(),
        };
    }

    /** Pays from the wallet when it can, then tells the customer. Failures here never undo the invoice. */
    private function announce(Invoice $invoice): void
    {
        try {
            $invoice->user->try_pay_unpaid_invoices();
            event(new InvoiceCreated($invoice->fresh()));
        } catch (\Throwable $e) {
            Log::warning('PhoneApps: invoice created but auto-pay or notice failed', ['invoice_id' => $invoice->id, 'error' => $e->getMessage()]);
        }
    }
}
