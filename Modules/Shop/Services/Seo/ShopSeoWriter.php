<?php

namespace Modules\Shop\Services\Seo;

use Modules\Shop\Services\Content\ProductCopyUnavailable;

interface ShopSeoWriter
{
    /**
     * @param  array{name: string, description: string, category: ?string, price: string, colors: list<string>, sizes: list<string>}  $facts
     * @return array{seo_title: string, seo_description: string}
     *
     * @throws ProductCopyUnavailable
     */
    public function product(array $facts): array;

    /**
     * @param  array{name: string, description: ?string, products: list<string>, min_price: ?string, max_price: ?string}  $facts
     * @return array{seo_title: string, seo_description: string, description: string}
     *
     * @throws ProductCopyUnavailable
     */
    public function category(array $facts): array;
}
