<?php

namespace Modules\Shop\Services;

use Illuminate\Support\Str;
use Modules\Shop\Models\ShopProduct;

/** Builds Google Merchant Center RSS 2.0 items for visible Dokkana products. */
class ShopMerchantFeed
{
    private const MAX_TITLE = 150;

    private const MAX_DESCRIPTION = 5000;

    private const MAX_EXTRA_IMAGES = 10;

    /** @return list<array<string, mixed>> */
    public function items(): array
    {
        return ShopProduct::visible()
            ->with('category')
            ->where('price', '>', 0)
            ->orderBy('sort_order')
            ->latest('id')
            ->get()
            ->filter(fn (ShopProduct $product) => ! $product->angazny_needs_price && $product->mainImageUrl() !== null)
            ->map(fn (ShopProduct $product) => $this->mapProduct($product))
            ->values()
            ->all();
    }

    /** @return array<string, mixed> */
    private function mapProduct(ShopProduct $product): array
    {
        $currency = (string) config('shop.currency', 'EGP');
        $images = $product->imageUrls();
        $hasDiscount = $product->hasDiscount();
        $regularPrice = $hasDiscount ? (float) $product->compare_at_price : (float) $product->price;

        return [
            'id' => 'SHOP-'.$product->id,
            'title' => Str::limit($this->clean($product->name), self::MAX_TITLE, ''),
            'description' => Str::limit($this->clean($product->description) ?: $this->clean($product->name), self::MAX_DESCRIPTION, ''),
            'link' => $product->dokkanaUrl(),
            'image_link' => $images[0],
            'additional_image_links' => array_slice($images, 1, self::MAX_EXTRA_IMAGES),
            'availability' => $product->in_stock ? 'in_stock' : 'out_of_stock',
            'price' => $this->formatMoney($regularPrice, $currency),
            'sale_price' => $hasDiscount ? $this->formatMoney((float) $product->price, $currency) : null,
            'condition' => 'new',
            'brand' => (string) config('shop.name'),
            'product_type' => $product->category?->name,
            'shipping_price' => $this->formatMoney($product->shippingCost(), $currency),
        ];
    }

    private function formatMoney(float $amount, string $currency): string
    {
        return number_format($amount, 2, '.', '').' '.$currency;
    }

    private function clean(?string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) $text)));
    }
}
