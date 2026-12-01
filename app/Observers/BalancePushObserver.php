<?php

namespace App\Observers;

use App\Models\Currency;
use App\Models\Transaction;
use App\Services\AppPush;

/**
 * Money that reaches a client's balance (a payment, a top-up, a transfer, a commission, a refund to the wallet...)
 * is told to their phone, from this one place whatever added it. Admins run the business and are not told.
 */
class BalancePushObserver
{
    private const TYPES = ['received', 'earned'];

    public function created(Transaction $transaction): void
    {
        if (! in_array($transaction->type, self::TYPES, true) || (float) $transaction->amount <= 0 || ! $transaction->user) {
            return;
        }
        $user = $transaction->user;
        if ($user->isAdmin()) {
            return;
        }

        $code = Currency::find($transaction->currency_id)?->currency ?? '';
        app(AppPush::class)->toUser($user, 'balance', [
            'amount' => trim(number_format(round((float) $transaction->amount, 2), 2).' '.$code),
            'reason' => mb_substr((string) ($transaction->reason ?: __('app_push.balance.title', ['amount' => ''], $user->lang)), 0, 150),
        ], ['screen' => 'wallet', 'id' => $transaction->id]);
    }
}
