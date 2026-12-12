<?php

namespace Modules\SoftwareStore\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Modules\SoftwareStore\Models\SoftwareProduct;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Today's discount on the ready code systems and the PRO systems (config/store_discounts.php).
 * Every day has the base discount. An occasion, else a random sale day, adds an extra discount
 * taken off the price after the base one. The random days come from a seed per month, so every
 * visitor and every order on one day sees the same price.
 */
final class StoreDiscount
{
    /**
     * percent is the whole discount off the full price (base 90 + extra 50 = 95).
     *
     * @return array{percent: int, base: int, extra: int, occasion: string|null, ends_at: CarbonImmutable|null}
     */
    public function today(?CarbonInterface $at = null): array
    {
        $day = CarbonImmutable::instance($at ?? now())->setTimezone(config('store_discounts.timezone', 'Africa/Cairo'));
        $base = (int) config('store_discounts.base_percent', 0);
        $deal = $this->occasionOn($day) ?? $this->randomDayOn($day) ?? ['percent' => 0, 'occasion' => null, 'ends_at' => null];
        $left = (100 - $base) * (100 - $deal['percent']) / 100;

        return ['percent' => (int) round(100 - $left), 'base' => $base, 'extra' => $deal['percent'], 'occasion' => $deal['occasion'], 'ends_at' => $deal['ends_at']];
    }

    /** The plans that are never discounted: the code with changes is work for the customer, priced as it is. */
    public const FULL_PRICE_PLANS = ['custom'];

    /** Only the ready code systems are discounted in the store, and not their plan with changes; the PRO pages show it on their own. */
    public function appliesTo(SoftwareProduct $product, ?string $planKey = null): bool
    {
        return $product->group() === 'systems' && ! in_array($planKey, self::FULL_PRICE_PLANS, true);
    }

    /** The price a customer pays today for this product and plan. */
    public function priceFor(SoftwareProduct $product, ?string $planKey = null, ?CarbonInterface $at = null): float
    {
        $full = $product->salePrice($planKey);

        return $this->appliesTo($product, $planKey) ? $this->discounted($full, $at) : $full;
    }

    /** The usual price of a day without an occasion: the full price less the base discount. It is the price, not a sale. */
    public function regular(float $full): float
    {
        return round($full * (100 - (int) config('store_discounts.base_percent', 0)) / 100);
    }

    public function discounted(float $full, ?CarbonInterface $at = null): float
    {
        $deal = $this->today($at);

        return round($full * (100 - $deal['base']) / 100 * (100 - $deal['extra']) / 100);
    }

    /** "50% off · Eid al-Fitr": only what the occasion takes off the usual price, never the base discount. */
    public function label(array $deal): string
    {
        $off = __('software.deal.off', ['percent' => $deal['extra']]);
        $occasion = $deal['occasion'] ? __('software.deal.occasions.'.$deal['occasion']) : null;

        return $occasion ? $off.' · '.$occasion : $off;
    }

    /** The occasion with the biggest discount whose days include this day. */
    private function occasionOn(CarbonImmutable $day): ?array
    {
        $found = null;
        foreach (config('store_discounts.occasions', []) as $key => $occasion) {
            $start = $this->startCovering($occasion, $day);
            if ($start === null || ($found !== null && $found['percent'] >= (int) $occasion['percent'])) {
                continue;
            }
            $found = ['percent' => (int) $occasion['percent'], 'occasion' => $key, 'ends_at' => $start->addDays((int) $occasion['days'])];
        }

        return $found;
    }

    private function startCovering(array $occasion, CarbonImmutable $day): ?CarbonImmutable
    {
        foreach ($this->firstDays($occasion, $day) as $start) {
            if ($day->greaterThanOrEqualTo($start) && $day->lessThan($start->addDays((int) $occasion['days']))) {
                return $start;
            }
        }

        return null;
    }

    /** The first days of an occasion near this day (this year and last year, for spans over New Year). */
    private function firstDays(array $occasion, CarbonImmutable $day): array
    {
        $at = fn (string $date) => CarbonImmutable::parse($date, $day->getTimezone())->startOfDay();
        $years = [$day->year - 1, $day->year];

        return match (true) {
            isset($occasion['dates']) => array_map($at, $occasion['dates']),
            isset($occasion['every_year']) => array_map(fn (int $year) => $at($year.'-'.$occasion['every_year']), $years),
            ($occasion['rule'] ?? null) === 'last_friday_of_november' => array_map(fn (int $year) => $at("last friday of november {$year}"), $years),
            default => [],
        };
    }

    private function randomDayOn(CarbonImmutable $day): ?array
    {
        $month = new Randomizer(new Mt19937(crc32('store-discount-'.$day->format('Y-m'))));
        $count = min((int) config('store_discounts.random_days_per_month', 0), $day->daysInMonth);
        $days = array_slice($month->shuffleArray(range(1, $day->daysInMonth)), 0, $count);
        $percents = (array) config('store_discounts.random_percents', []);

        if (! in_array($day->day, $days, true) || $percents === []) {
            return null;
        }

        $percent = (int) $percents[crc32($day->toDateString()) % count($percents)];

        return ['percent' => $percent, 'occasion' => 'random', 'ends_at' => $day->startOfDay()->addDay()];
    }
}
