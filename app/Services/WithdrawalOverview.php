<?php

namespace App\Services;

use App\Models\User;

/** What the withdraw screens show: the wallet, the approved payout methods and the past requests. */
final class WithdrawalOverview
{
    public function __construct(private readonly BalanceService $balances) {}

    /** @return array{wallet: array, payoutMethods: \Illuminate\Support\Collection, withdrawals: \Illuminate\Contracts\Pagination\LengthAwarePaginator} */
    public function for(User $user): array
    {
        return [
            'wallet' => [
                'id' => null,
                'balance' => (float) $user->user_balance,
                'locked_balance' => (float) $user->locked_balance(),
                // what can be withdrawn: earned money minus pending withdrawal requests
                'earned_balance' => $this->balances->availableEarnedBalance($user),
                'currency' => $user->currency_name(),
            ],
            'payoutMethods' => $user->payoutMethods()->where('status', 'approved')->get(),
            'withdrawals' => $user->withdraw()->with('payoutMethod')->latest()->paginate(15),
        ];
    }
}
