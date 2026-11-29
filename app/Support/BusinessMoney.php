<?php

namespace App\Support;

use App\Exceptions\MissingExchangeRateException;
use App\Models\AdminSettings;
use App\Models\CurrenciesExchange;
use App\Models\Currency;

/** The admin reads every amount in the business currency, at today's rate. For display only. */
class BusinessMoney
{
    private ?int $business = null;

    /** @var array<int, string|null> currency codes, read once: long lists ask for the same few */
    private array $codes = [];

    public function id(): int
    {
        return $this->business ??= (int) AdminSettings::business_currency();
    }

    public function code(int|string|null $currencyId = null): ?string
    {
        $id = (int) ($currencyId ?? $this->id());
        if (! array_key_exists($id, $this->codes)) {
            $this->codes[$id] = Currency::resolve($id)?->currency;
        }

        return $this->codes[$id];
    }

    /** Null when there is no currency or no exchange rate. */
    public function convert(float $amount, int|string|null $from, int|string|null $to): ?float
    {
        if (! $from || ! $to) {
            return null;
        }
        if ((int) $from === (int) $to) {
            return round($amount, 2);
        }

        try {
            return round((float) CurrenciesExchange::RateToday($amount, $from, $to), 2);
        } catch (MissingExchangeRateException) {
            return null;
        }
    }

    /**
     * The amount in the business currency, or as it is when it cannot be converted.
     *
     * @return array{amount: float, currency: string|null}
     */
    public function show(float $amount, int|string|null $from): array
    {
        $converted = $this->convert($amount, $from, $this->id());

        return $converted === null
            ? ['amount' => round($amount, 2), 'currency' => $from ? $this->code($from) : null]
            : ['amount' => $converted, 'currency' => $this->code()];
    }
}
