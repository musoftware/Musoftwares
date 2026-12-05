<?php

namespace App\Listeners;

use App\Events\InvoicePaid;
use App\Services\Mobile\PhoneAppSubscriptions;

/** A paid phone app invoice extends the account's license right away (not queued: the app checks again at once). */
final class ExtendPhoneAppOnInvoicePaid
{
    public function __construct(private readonly PhoneAppSubscriptions $subscriptions) {}

    public function handle(InvoicePaid $event): void
    {
        $this->subscriptions->applyPaid($event->invoice);
    }
}
