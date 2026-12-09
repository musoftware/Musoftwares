<?php

namespace App\Services;

use App\Exceptions\MissingExchangeRateException;
use App\Helpers\FinanceHelper;
use App\Models\AdminSettings;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\InvoiceItem;
use App\Models\InvoiceItemTimer;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Prices a timed task as a service, not as minutes. Saving only stores the real sessions.
 * The final price comes from an AI evaluation that the admin approves; the gap between that
 * price and the real sessions is kept as one adjustment timer line, which can be negative.
 */
final class ServicePricing
{
    /** The hourly rates for the item's invoice currency. Rates are null when no exchange rate exists. */
    public static function rates(InvoiceItem $item): array
    {
        $invoice = $item->invoice;
        $system = self::convert(FinanceHelper::calculateOverheadHourlyRate(), AdminSettings::GetValue('business_currency', 2), $invoice->currency_id, $item->id);

        $user = $invoice->user;
        $client = 0.0;
        if ($user && (float) ($user->hour_rate ?? 0) > 0) {
            $from = $user->hour_rate_currency_id ?? $user->hour_rate_currency ?? $user->currency_id ?? 1;
            $client = self::convert($user->hour_rate, $from, $invoice->currency_id, $item->id) ?? 0.0;
        }

        $isCustom = (bool) ($user->enable_custom_hour_rate ?? false);
        $effective = ($isCustom && $client > 0) ? $client : $system;

        return ['system' => $system, 'client' => $client, 'is_custom' => $isCustom, 'effective' => $effective];
    }

    /** What the AI needs to judge a fair final price for the task. */
    public static function facts(InvoiceItem $item): array
    {
        $sessions = self::sessions($item);
        $rating = self::clientRating($item);
        $minimum = TimerMinimumCharge::inCurrency($item->invoice->currency_id, $item->id);

        return [
            'task_title' => (string) $item->item_title,
            'currency' => Currency::find($item->invoice->currency_id)?->currency,
            'hour_rate' => round((float) self::rates($item)['effective'], 2),
            'sessions_count' => $sessions->count(),
            'worked_minutes' => self::workedMinutes($sessions),
            'setup_minutes' => (int) array_sum(config('service_pricing.setup_minutes', [])),
            'sessions_total' => round((float) $sessions->sum('amount'), 2),
            'minimum_price' => $minimum ? round($minimum, 2) : null,
            'client_average_rating' => $rating['average'],
            'client_ratings_count' => $rating['count'],
            'client_rating_for_this_task' => $item->client_rating,
        ];
    }

    /** The approved price line, or null before the admin approved a price. */
    public static function adjustment(InvoiceItem $item): ?InvoiceItemTimer
    {
        return $item->timers()->where('is_service_adjustment', true)->first();
    }

    /** Makes the task cost exactly the approved price; never below the admin's minimum. */
    public static function approve(InvoiceItem $item, float $price): void
    {
        $minimum = TimerMinimumCharge::inCurrency($item->invoice->currency_id, $item->id) ?? 0.0;
        $sessions = self::sessions($item);
        $gap = round(max($price, $minimum) - (float) $sessions->sum('amount'), 3);
        $adjustment = self::adjustment($item);

        if ($gap == 0.0) {
            $adjustment?->delete();

            return;
        }

        $at = $sessions->max('date_end') ?? now()->toDateTimeString();
        $adjustment ??= new InvoiceItemTimer(['invoice_item_id' => $item->id, 'is_service_adjustment' => true]);
        $adjustment->fill([
            'date_start' => $at,
            'date_end' => $at,
            'amount' => $gap,
            'project_id' => $item->invoice->project_id,
            'user_id' => $item->invoice->user_id,
            'currency_id' => $item->invoice->currency_id,
        ])->save();
    }

    private static function sessions(InvoiceItem $item): Collection
    {
        return $item->timers()->where('is_service_adjustment', false)->get();
    }

    /** The real minutes of all sessions, rounded up. */
    private static function workedMinutes(Collection $sessions): int
    {
        $seconds = $sessions->sum(fn (InvoiceItemTimer $timer) => $timer->date_start && $timer->date_end
            ? abs(Carbon::parse($timer->date_end)->diffInSeconds(Carbon::parse($timer->date_start)))
            : 0);

        return (int) ceil($seconds / 60);
    }

    /** This client's average rating of their other tasks. */
    private static function clientRating(InvoiceItem $item): array
    {
        $rated = InvoiceItem::query()
            ->whereNotNull('client_rating')
            ->where('id', '!=', $item->id)
            ->whereHas('invoice', fn ($q) => $q->where('user_id', $item->invoice->user_id));

        $count = (clone $rated)->count();

        return ['average' => $count > 0 ? round((float) $rated->avg('client_rating'), 2) : null, 'count' => $count];
    }

    private static function convert(float|string $amount, mixed $from, mixed $to, int $itemId): ?float
    {
        try {
            return (float) CurrenciesExchange::RateToday($amount, $from, $to);
        } catch (MissingExchangeRateException $e) {
            Log::warning('Service pricing rate unavailable: missing exchange rate.', ['invoice_item_id' => $itemId, 'error' => $e->getMessage()]);

            return null;
        }
    }
}
