<?php

declare(strict_types=1);

namespace App\Services\Mobile;

use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\GameCreditPurchase;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Hint credit packs that phone games sell for the user's website wallet balance (config/game_credits.php).
 * The phone keeps the credits; the site charges the wallet and records each purchase once per request_id.
 */
final class GameCredits
{
    /** @return array{name: string, currency: string, packs: array<string, array{credits: int, price: string}>}|null */
    public function game(string $game): ?array
    {
        // read the list as a whole: a dot in the name must not reach into nested config keys
        return config('game_credits.games', [])[$game] ?? null;
    }

    /** @return array{credits: int, price: string}|null */
    public function pack(string $game, string $pack): ?array
    {
        return $this->game($game)['packs'][$pack] ?? null;
    }

    /** @return list<array{id: string, credits: int, price: string}> */
    public function packList(string $game): array
    {
        $packs = $this->game($game)['packs'] ?? [];

        return array_map(
            fn (string $id, array $pack) => ['id' => $id, 'credits' => (int) $pack['credits'], 'price' => $this->money((float) $pack['price'])],
            array_keys($packs),
            array_values($packs),
        );
    }

    /** What the user can spend from the wallet, shown in the game's pack currency (unpaid invoices already taken off). */
    public function walletBalance(User $user, string $game): string
    {
        return $this->money((float) $user->available_balance($this->currencyId($game)));
    }

    /**
     * Charges the wallet for one pack and records it. The same request_id again returns the earlier purchase
     * without a second charge. Null when the balance does not cover the pack.
     */
    public function buy(User $user, string $game, string $pack, string $requestId): ?GameCreditPurchase
    {
        return DB::transaction(function () use ($user, $game, $pack, $requestId) {
            // the lock makes a retry that arrives at the same moment wait and then find the first purchase
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $earlier = GameCreditPurchase::withTrashed()->where('user_id', $locked->id)->where('request_id', $requestId)->first();
            if ($earlier !== null) {
                Log::info('game_credits.repeat', ['user_id' => $locked->id, 'purchase_id' => $earlier->id, 'request_id' => $requestId]);

                return $earlier;
            }

            return $this->charge($locked, $game, $pack, $requestId);
        });
    }

    private function charge(User $user, string $game, string $packId, string $requestId): ?GameCreditPurchase
    {
        $pack = $this->pack($game, $packId) ?? throw new RuntimeException("Unknown game credit pack {$game}/{$packId}");
        $currencyId = $this->currencyId($game);
        $price = (float) $pack['price'];
        $due = (float) CurrenciesExchange::RateToday($price, $currencyId, $user->currency_id);
        $context = ['user_id' => $user->id, 'game' => $game, 'pack' => $packId, 'request_id' => $requestId];
        if ((float) $user->available_balance() < $due) {
            Log::warning('game_credits.not_enough', $context + ['due' => $due]);

            return null;
        }

        $transactionId = $user->add_balance(-1 * $price, $this->reason($game, $pack['credits']), 'used', $currencyId);
        $purchase = GameCreditPurchase::create([
            'user_id' => $user->id, 'game' => $game, 'pack' => $packId, 'credits' => (int) $pack['credits'],
            'amount' => $price, 'currency' => $this->game($game)['currency'], 'request_id' => $requestId, 'transaction_id' => $transactionId,
        ]);
        Log::info('game_credits.bought', $context + ['purchase_id' => $purchase->id, 'transaction_id' => $transactionId, 'amount' => $price]);

        return $purchase;
    }

    /** The wallet history line, like "فنار: 20 حل". */
    private function reason(string $game, int $credits): string
    {
        return __('game_credits.reason', ['game' => $this->game($game)['name'] ?? $game, 'credits' => $credits], 'ar');
    }

    private function currencyId(string $game): int
    {
        $code = $this->game($game)['currency'] ?? '';

        return Currency::resolve($code)?->id ?? throw new RuntimeException("Game credit currency {$code} is not in the currencies table");
    }

    private function money(float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }
}
