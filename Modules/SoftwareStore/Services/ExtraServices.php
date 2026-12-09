<?php

namespace Modules\SoftwareStore\Services;

use App\Exceptions\MissingExchangeRateException;
use App\Helpers\FinanceHelper;
use App\Models\Currency;
use App\Models\CurrenciesExchange;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Modules\Marketplace\Models\Service;
use Modules\Marketplace\Models\ServicePackage;

/**
 * The marketplace services shown on the "extra services" tab of /services, grouped by category.
 * Ordering still happens on each service's own marketplace page.
 */
final class ExtraServices
{
    /** @return Collection<string, array{category: string, services: Collection<int, array>}> keyed by category slug */
    public function grouped(Currency $viewer): Collection
    {
        return Service::query()
            ->where('status', 'active')
            ->with(['category', 'packages'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('is_featured')
            ->latest()
            ->get()
            ->groupBy(fn (Service $service) => $service->category?->slug ?? 'other')
            ->map(fn (Collection $services) => [
                'category' => $services->first()->category?->localizedName() ?? __('software.extras.other'),
                'services' => $services->map(fn (Service $service) => $this->card($service, $viewer))->values(),
            ])
            ->sortByDesc(fn (array $group) => $group['services']->count());
    }

    private function card(Service $service, Currency $viewer): array
    {
        return [
            'title' => $service->localizedTitle(),
            'tagline' => $service->localizedTagline(),
            'image' => $service->cover_image ?: $service->thumbnail,
            'url' => $service->url,
            'price' => $this->startingPrice($service, $viewer),
            'rating' => $service->reviews_count > 0 ? round((float) $service->reviews_avg_rating, 1) : null,
            'reviews' => (int) $service->reviews_count,
        ];
    }

    /** The cheapest package in the visitor's currency, "Free", or null when the service has no package yet. */
    private function startingPrice(Service $service, Currency $viewer): ?string
    {
        if ($service->is_free) {
            return __('software.free');
        }

        $cheapest = $service->packages->sortBy('price')->first();
        if (! $cheapest instanceof ServicePackage) {
            return null;
        }

        if (! $cheapest->currency_id || $cheapest->currency_id === $viewer->id) {
            return FinanceHelper::instance()->format_money($cheapest->price, $viewer);
        }

        return $this->converted($cheapest, $viewer);
    }

    /** In the visitor's currency; in the package's own currency when there is no exchange rate for today. */
    private function converted(ServicePackage $package, Currency $viewer): string
    {
        try {
            return FinanceHelper::instance()->format_money(CurrenciesExchange::RateToday($package->price, $package->currency_id, $viewer->id), $viewer);
        } catch (MissingExchangeRateException $e) {
            Log::warning('Extra services: no exchange rate, showing the package currency.', ['package_id' => $package->id, 'from' => $package->currency_id, 'to' => $viewer->id]);

            return FinanceHelper::instance()->format_money($package->price, $package->currency_id);
        }
    }
}
