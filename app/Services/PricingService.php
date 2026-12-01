<?php

namespace App\Services;

use App\Models\CurrenciesExchange;
use App\Models\Currency;
use RuntimeException;

class PricingService extends BaseService
{
    /**
     * Currency of every price in config('saas.modules') and getServiceItems() (when no converter is given).
     */
    public const BASE_CURRENCY_CODE = 'EGP';

    /**
     * Convert a base (EGP) price into another currency at today's rate.
     *
     * @throws RuntimeException when the base currency row is missing
     */
    public function convertBasePrice(float $basePrice, int $toCurrencyId): float
    {
        $baseCurrency = Currency::resolve(self::BASE_CURRENCY_CODE);
        if (! $baseCurrency) {
            throw new RuntimeException('Pricing base currency '.self::BASE_CURRENCY_CODE.' is missing from the currencies table.');
        }

        return (float) CurrenciesExchange::RateToday($basePrice, $baseCurrency->id, $toCurrencyId);
    }

    /** The module and add-on ids that can be bought or renewed today (config saas.for_sale and their add-ons). */
    public function forSale(): array
    {
        $modules = config('saas.for_sale', []);
        $addons = array_keys(array_filter(
            config('saas.addons', []),
            fn (array $addon, string $id) => in_array($addon['parent'] ?? null, $modules, true) && ! str_starts_with($id, 'gold-'),
            ARRAY_FILTER_USE_BOTH,
        ));

        return [...$modules, ...$addons];
    }

    /** A module, add-on or tool that had a price on the plans page (sold now or before). */
    public function wasSold(string $object): bool
    {
        return array_key_exists($object, config('saas.modules', []))
            || array_key_exists($object, config('saas.addons', []))
            || str_starts_with($object, 'tool-');
    }

    /**
     * The modules and add-ons on sale, as ServiceItems, priced in EGP or through $convertPrice.
     * Old modules (CRM, booking, tools...) are no longer sold, so they are not listed and do not renew.
     *
     * @param  callable|null  $convertPrice
     * @return array
     */
    public function getServiceItems($convertPrice = null)
    {
        $convertPrice ??= fn ($price) => $price;
        $forSale = $this->forSale();

        $moduleMetadata = [
            'erp' => ['name' => 'ERP', 'description' => 'Enterprise Resource Planning system for full business management.', 'icon' => 'Building2'],
            'sms-payment-gateway' => ['name' => 'SMS Payment Gateway', 'description' => 'Automated SMS marketing and gateway integration.', 'icon' => 'Zap'],
            'gold-saver' => ['name' => 'Gold Saver', 'description' => 'Gold savings and investment tracking system.', 'icon' => 'Sparkles'],
        ];

        $items = [];
        foreach (config('saas.modules', []) as $slug => $price) {
            if (! in_array($slug, $forSale, true)) {
                continue;
            }
            $meta = $moduleMetadata[$slug] ?? ['name' => ucfirst(str_replace('-', ' ', $slug)), 'description' => '', 'icon' => 'Layers'];
            $items[] = [
                'id' => $slug,
                'slug' => $slug,
                'name' => $meta['name'],
                'type' => 'module',
                'description' => $meta['description'],
                'monthly_price' => $convertPrice($price / 10),
                'yearly_price' => $convertPrice($price),
                'icon' => $meta['icon'],
            ];
        }

        foreach (config('saas.addons', []) as $id => $addon) {
            if (! in_array($id, $forSale, true)) {
                continue;
            }
            $items[] = [
                'id' => $id,
                'slug' => $id,
                'parent_id' => $addon['parent'],
                'name' => $addon['name'],
                'type' => 'addon',
                'description' => $addon['desc'],
                'monthly_price' => $convertPrice($addon['price'] / 10),
                'yearly_price' => $convertPrice($addon['price']),
                'icon' => 'Sparkles',
            ];
        }

        return $items;
    }
}
