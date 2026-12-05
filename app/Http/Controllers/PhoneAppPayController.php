<?php

namespace App\Http\Controllers;

use App\Exceptions\MissingExchangeRateException;
use App\Models\SerialSoftware;
use App\Models\User;
use App\Services\Mobile\PhoneAppSubscriptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

/** The signed link a phone app opens to pay one period: it makes (or reuses) the invoice and opens its pay page. */
final class PhoneAppPayController extends Controller
{
    public function __invoke(SerialSoftware $software, User $user, PhoneAppSubscriptions $subscriptions): RedirectResponse
    {
        abort_unless($subscriptions->sellsOnline($software), 404);
        try {
            $invoice = $subscriptions->invoiceFor($user, $software);
        } catch (MissingExchangeRateException $e) {
            Log::warning('PhoneApps: no exchange rate for the app invoice', ['software' => $software->id, 'user' => $user->id]);
            abort(503, __('apk_gallery.pay_unavailable'));
        }

        return redirect()->away($subscriptions->payUrl($invoice));
    }
}
