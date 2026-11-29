<?php

namespace App\Http\Resources;

use App\Exceptions\MissingExchangeRateException;
use App\Helpers\FinanceHelper;
use App\Helpers\TextHelper;
use App\Models\AdminSettings;
use App\Models\CurrenciesExchange;
use App\Models\Currency;
use App\Models\Earning;
use App\Models\Invoice;
use App\Support\BusinessMoney;
use App\Traits\ConvertsCurrency;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Invoice
 *
 * @property Invoice $resource
 */
class InvoiceResource extends JsonResource
{
    use ConvertsCurrency;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $currencyId = $this->getCurrencyId();
        $unpaidTotal = (float) $this->unpaid_total();
        $isOverdue = in_array($this->status, ['unpaid', 'partially_paid']) && ! empty($this->due_date) && Carbon::parse($this->due_date)->isPast();
        $daysOverdue = $isOverdue ? (int) Carbon::parse($this->due_date)->diffInDays(now()) : 0;

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'project_id' => $this->project_id,
            'invoice_number' => $this->enc_id(),
            'public_url' => url('/invoices/'.$this->enc_id()),
            'user' => $this->whenLoaded('user', fn () => $this->userSummary($currencyId)),
            'project' => $this->whenLoaded('project', fn () => ['id' => $this->project->id, 'project_name' => $this->project->project_name]),
            'items' => InvoiceItemResource::collection($this->whenLoaded('items')),
            'amount' => $this->total(),
            'sub_total' => $this->sub_total(),
            'discount' => $this->discount,
            'tax' => $this->tax(),
            'paid_amount' => $this->paid,
            'unpaid_amount' => $unpaidTotal,
            'unpaid_amount_str' => FinanceHelper::instance()->format_money($unpaidTotal, $currencyId),
            'currency' => Currency::findCached($currencyId)?->currency,
            'currency_symbol' => Currency::findCached($currencyId)?->symbol,
            'business_amount' => $this->business_total(),
            // totals over several invoices add this one, never amounts of different currencies
            'business_unpaid_amount' => app(BusinessMoney::class)->convert($unpaidTotal, $currencyId, app(BusinessMoney::class)->id()),
            'business_currency' => Currency::findCached(AdminSettings::GetValue('business_currency', 2))?->currency,
            'status' => $this->status,
            'is_suspended' => (bool) ($this->is_suspended ?? false),
            'is_editable' => $this->canBeEdited(),
            'job_status' => $this->job_status ?? 'pending',
            'created_at' => $this->created_at,
            'due_date' => $this->due_date ?? null,
            'is_overdue' => $isOverdue,
            'days_overdue' => $daysOverdue,
            'is_published' => $this->is_published ?? 0,
            'archive' => $this->archive ?? 0,
            'scheduled_start_date' => $this->scheduled_start_date,
            'total_timer_str' => $this->total_timer_str(),
            'timer_metrics' => $this->calculateTimerMetrics(),
            'revenue' => $this->revenue(),
            'cost' => $this->cost ?? 0,

            // Reference Data
            'currencies' => (object) Currency::cachedAll()->pluck('currency', 'id')->toArray(),

            // Pricing Insights
            'fair_price' => $this->calculateFairPrice(),
            'min_price' => $this->calculateMinPrice(),
            'margin_percentage' => $this->calculateMarginPercentage(),

            // Internal Cost Lines
            'cost_lines' => $this->whenLoaded('costLines', fn () => $this->costLines->map(fn ($line) => [
                'id' => $line->id,
                'line_type' => $line->line_type,
                'amount' => (float) $line->amount,
                'description' => $line->description,
                'credit_user_id' => $line->credit_user_id,
                'credit_user_name' => $line->creditUser?->name,
                'locked' => $line->isProcessed(),
                'cost_transaction_id' => $line->cost_transaction_id,
            ])),

            // Affiliate Data
            'affiliate_data' => $this->whenLoaded('user', function () {
                if (! $this->user || ! $this->user->relationLoaded('ref_user') || ! $this->user->ref_user) {
                    return null;
                }

                $affiliate = $this->user->ref_user;
                $commissionMultiplier = method_exists($affiliate, 'getAffiliateCommissionPercentageForReferredUser')
                    ? $affiliate->getAffiliateCommissionPercentageForReferredUser($this->user)
                    : 1.10;
                $commissionPercent = round(($commissionMultiplier - 1) * 100, 2);
                $addsToTotal = (bool) $affiliate->shouldAddCommissionToTotal();

                $isPaid = in_array($this->status, ['paid', 'partially_paid']);
                $actualAmount = 0;
                $actualAmountStr = '';

                if ($isPaid) {
                    $actualEarnings = Earning::where('referred_invoice_id', $this->id)
                        ->where('user_id', $affiliate->id)
                        ->get();
                    $actualAmount = $actualEarnings->sum('amount');
                    $earningCurrency = $actualEarnings->first()?->currency ?? $affiliate->currency;
                    $actualAmountStr = FinanceHelper::instance()->format_money($actualAmount, $earningCurrency);
                }

                $estimatedBase = $this->total_min_cost();
                $estimatedFull = round($estimatedBase - $estimatedBase / $commissionMultiplier, 2);

                $upperRef = $affiliate->relationLoaded('ref_user') ? $affiliate->ref_user : null;
                if ($upperRef) {
                    $rateDecimal = (float) $commissionMultiplier - 1;
                    if ($rateDecimal > 0.10) {
                        $estimatedDirect = round($estimatedBase * ($rateDecimal - 0.01), 2);
                    } else {
                        $estimatedDirect = round($estimatedFull * 0.90, 2);
                    }
                } else {
                    $estimatedDirect = $estimatedFull;
                }

                $invoiceCurrencyId = $this->getCurrencyId();
                $estimatedInAffiliateCurrency = $this->convertForDisplay($estimatedDirect, $invoiceCurrencyId, $affiliate->currency);
                $estimatedStr = $estimatedInAffiliateCurrency === null
                    ? '-'
                    : FinanceHelper::instance()->format_money(round($estimatedInAffiliateCurrency, 2), $affiliate->currency);

                return [
                    'affiliate_id' => $affiliate->id,
                    'name' => $affiliate->name,
                    'email' => $affiliate->email,
                    'commission_percent' => $commissionPercent,
                    'adds_to_total' => $addsToTotal,
                    'is_paid' => $isPaid,
                    'actual_earned_str' => $actualAmountStr,
                    'estimated_amount_str' => $estimatedStr,
                ];
            }),
        ];
    }

    /**
     * Client summary with projects (when eager loaded) and balance in the invoice currency.
     */
    protected function userSummary(int $currencyId): array
    {
        $balance = (float) ($this->user->balance($currencyId) ?? 0);

        return array_merge(
            $this->user->only('id', 'name', 'email', 'address', 'phone_number', 'phone'),
            [
                'projects' => $this->user->relationLoaded('projects') ? $this->user->projects->map(fn ($p) => ['id' => $p->id, 'project_name' => $p->project_name])->values()->all() : [],
                'balance' => $balance,
                'balance_str' => FinanceHelper::instance()->format_money($balance, $currencyId),
            ]
        );
    }

    protected function getCurrencyId(): int
    {
        return Currency::resolve($this->currency_id ?? $this->currency)?->id ?? 2;
    }

    protected function calculateFairPrice()
    {
        $recommended_rate = AdminSettings::GetRecommendedHourlyRate($this->getCurrencyId());

        $non_timer_total = 0;
        if ($this->relationLoaded('items')) {
            foreach ($this->items as $item) {
                if ($item->item_type !== 'timer') {
                    $non_timer_total += $item->amount; // Not total_amount from front-end, let's just use amount
                }
            }
        }

        $total_hours = $this->total_timer() / 3600;

        return round(($total_hours * $recommended_rate) + $non_timer_total, 2);
    }

    protected function calculateMinPrice()
    {
        $overhead_adjustment = (int) AdminSettings::GetValue('overhead_cost_default', 150);

        return round(($this->cost ?? 0) * ($overhead_adjustment / 100), 2);
    }

    protected function calculateMarginPercentage()
    {
        $current_total = $this->total();

        return $current_total > 0 ? round((($current_total - ($this->cost ?? 0)) / $current_total) * 100, 2) : 0;
    }

    /**
     * Currency conversion for display-only fields. A missing rate (already logged by
     * CurrenciesExchange) returns null so the invoice page still renders.
     */
    protected function convertForDisplay(float $amount, $fromCurrencyId, $toCurrencyId): ?float
    {
        try {
            return (float) CurrenciesExchange::RateToday($amount, $fromCurrencyId, $toCurrencyId);
        } catch (MissingExchangeRateException) {
            return null;
        }
    }

    public function calculateTimerMetrics(): array
    {
        $invoice = $this->resource;
        $currencyId = $this->getCurrencyId();
        $user = $invoice->user;

        $baseRate = FinanceHelper::calculateOverheadHourlyRate();
        // Display-only insight: a missing rate makes the metric 0 ("no data") rather than failing the page.
        $systemBaseRate = $this->convertForDisplay($baseRate, AdminSettings::GetValue('business_currency', 2), $currencyId) ?? 0.0;

        $clientRate = 0;
        $isCustomRateEnabled = false;
        if ($user) {
            $isCustomRateEnabled = (bool) ($user->enable_custom_hour_rate ?? false);
            if ((float) ($user->hour_rate ?? 0) > 0) {
                $clientRate = $this->convertForDisplay(
                    (float) $user->hour_rate,
                    $user->hour_rate_currency_id ?? $user->hour_rate_currency ?? $user->currency_id ?? 1,
                    $currencyId
                ) ?? 0.0;
            }
        }

        $effectiveRate = ($isCustomRateEnabled && $clientRate > 0) ? $clientRate : $systemBaseRate;

        $totalSeconds = 0;
        $billedAmount = 0.0;

        if ($invoice->relationLoaded('items')) {
            foreach ($invoice->items as $item) {
                $timers = $item->relationLoaded('timers') ? $item->timers : $item->timers()->get();
                foreach ($timers as $timer) {
                    $secs = (int) $timer->diff();
                    if ($secs <= 0 && ! empty($timer->date_start) && ! empty($timer->date_end)) {
                        $secs = abs(strtotime($timer->date_end) - strtotime($timer->date_start));
                    }
                    $totalSeconds += $secs;
                    $billedAmount += (float) ($timer->amount ?? 0);
                }
            }
        }

        $fullRealValue = ($totalSeconds / 3600) * $effectiveRate;
        $discountSavings = max(0, $fullRealValue - $billedAmount);

        $totalHours = $totalSeconds > 0 ? ($totalSeconds / 3600) : 0;
        $avgBilledRate = $totalHours > 0 ? ($billedAmount / $totalHours) : 0;
        $avgRealRate = $totalHours > 0 ? ($fullRealValue / $totalHours) : 0;
        $effectiveDiscountPercent = $fullRealValue > 0 ? round((($fullRealValue - $billedAmount) / $fullRealValue) * 100, 1) : 0;

        $rawMarketRate = (float) AdminSettings::GetValue('market_hourly_rate', 0);
        $marketHourlyRateInInvoiceCurrency = 0.0;
        if ($rawMarketRate > 0) {
            $marketHourlyRateInInvoiceCurrency = $this->convertForDisplay($rawMarketRate, AdminSettings::GetValue('business_currency', 2), $currencyId) ?? 0.0;
        }
        $marketValue = $totalHours * $marketHourlyRateInInvoiceCurrency;
        $marketDiscountSavings = max(0, $marketValue - $billedAmount);
        $marketDiscountPercent = $marketValue > 0 ? round((($marketValue - $billedAmount) / $marketValue) * 100, 1) : 0;

        return [
            'total_seconds' => $totalSeconds,
            'total_hours' => round($totalHours, 2),
            'total_timer_str' => TextHelper::secondsToTime($totalSeconds),
            'full_real_value' => round($fullRealValue, 2),
            'full_real_value_str' => FinanceHelper::instance()->format_money($fullRealValue, $currencyId),
            'billed_amount' => round($billedAmount, 2),
            'billed_amount_str' => FinanceHelper::instance()->format_money($billedAmount, $currencyId),
            'discount_savings' => round($discountSavings, 2),
            'discount_savings_str' => FinanceHelper::instance()->format_money($discountSavings, $currencyId),
            'has_discount' => $discountSavings > 0.01,
            'avg_billed_rate' => round($avgBilledRate, 2),
            'avg_billed_rate_str' => FinanceHelper::instance()->format_money($avgBilledRate, $currencyId),
            'avg_real_rate' => round($avgRealRate, 2),
            'avg_real_rate_str' => FinanceHelper::instance()->format_money($avgRealRate, $currencyId),
            'effective_discount_percent' => max(0, $effectiveDiscountPercent),
            'market_hourly_rate' => round($marketHourlyRateInInvoiceCurrency, 2),
            'market_hourly_rate_str' => FinanceHelper::instance()->format_money($marketHourlyRateInInvoiceCurrency, $currencyId),
            'market_value' => round($marketValue, 2),
            'market_value_str' => FinanceHelper::instance()->format_money($marketValue, $currencyId),
            'market_discount_savings' => round($marketDiscountSavings, 2),
            'market_discount_savings_str' => FinanceHelper::instance()->format_money($marketDiscountSavings, $currencyId),
            'market_discount_percent' => max(0, $marketDiscountPercent),
            'has_market_discount' => $marketDiscountSavings > 0.01 && $marketHourlyRateInInvoiceCurrency > 0,
        ];
    }
}
