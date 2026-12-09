<?php

namespace Modules\Shop\Services\Seo;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Modules\Shop\Models\ShopCategory;
use Modules\Shop\Models\ShopProduct;
use Modules\Shop\Services\Angazny\AngaznyProductMapper;
use Modules\Shop\Services\Content\ProductCopyUnavailable;
use Modules\Shop\Support\Money;

/**
 * Automatically optimizes SEO titles and meta descriptions for Dokkana products and categories
 * using Claude, while respecting manual admin SEO and enforcing safety/length rules.
 */
class ShopSeoOptimizer
{
    private const MIN_TITLE_LENGTH = 10;

    private const MAX_TITLE_LENGTH = 70;

    private const MIN_DESCRIPTION_LENGTH = 50;

    private const MAX_DESCRIPTION_LENGTH = 165;

    private const FORBIDDEN = '~https?://|www\.|drive\.google|\d{10,}|<[a-z/]~iu';

    private const CATEGORY_SAMPLE = 20;

    public function __construct(
        private readonly ShopSeoWriter $writer,
        private readonly AngaznyProductMapper $mapper,
    ) {}

    /** @return array{products: int, categories: int, failed_products: list<int>, failed_categories: list<int>} */
    public function handle(int $limit = 10, ?int $productId = null, ?int $categoryId = null, bool $force = false): array
    {
        $report = ['products' => 0, 'categories' => 0, 'failed_products' => [], 'failed_categories' => []];

        if ($categoryId === null) {
            foreach ($this->pendingProducts($limit, $productId, $force) as $product) {
                $report = $this->optimizeProduct($product, $report);
            }
        }

        if ($productId === null) {
            foreach ($this->pendingCategories($categoryId, $force) as $category) {
                $report = $this->optimizeCategory($category, $report);
            }
        }

        return $report;
    }

    private function pendingProducts(int $limit, ?int $productId, bool $force): Collection
    {
        return ShopProduct::visible()
            ->with('category')
            ->when($productId !== null, fn ($q) => $q->whereKey($productId))
            ->when($productId === null && ! $force, fn ($q) => $q->whereNull('seo_generated_at')->where(function ($sub): void {
                $sub->whereNull('seo_title')->orWhere('seo_title', '')
                    ->orWhereNull('seo_description')->orWhere('seo_description', '');
            }))
            ->orderBy('sort_order')
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    private function pendingCategories(?int $categoryId, bool $force): Collection
    {
        return ShopCategory::visible()
            ->withVisibleProducts()
            ->with(['products' => fn ($q) => $q->visible()->select(['id', 'category_id', 'name', 'price'])])
            ->when($categoryId !== null, fn ($q) => $q->whereKey($categoryId))
            ->when($categoryId === null && ! $force, fn ($q) => $q->whereNull('seo_generated_at')->where(function ($sub): void {
                $sub->whereNull('seo_title')->orWhere('seo_title', '')
                    ->orWhereNull('seo_description')->orWhere('seo_description', '');
            }))
            ->get();
    }

    private function optimizeProduct(ShopProduct $product, array $report): array
    {
        try {
            $seo = $this->writer->product($this->productFacts($product));
            $this->assertValidSeo($seo['seo_title'], $seo['seo_description']);
        } catch (ProductCopyUnavailable $exception) {
            Log::warning('Product SEO was not saved', ['product_id' => $product->id, 'error' => $exception->getMessage()]);
            $report['failed_products'][] = $product->id;

            return $report;
        }

        $product->update([
            'seo_title' => $seo['seo_title'],
            'seo_description' => $seo['seo_description'],
            'seo_generated_at' => now(),
        ]);
        $report['products']++;

        return $report;
    }

    private function optimizeCategory(ShopCategory $category, array $report): array
    {
        try {
            $seo = $this->writer->category($this->categoryFacts($category));
            $this->assertValidSeo($seo['seo_title'], $seo['seo_description']);
            if ($seo['description'] !== '') {
                $this->assertSafeText($seo['description']);
            }
        } catch (ProductCopyUnavailable $exception) {
            Log::warning('Category SEO was not saved', ['category_id' => $category->id, 'error' => $exception->getMessage()]);
            $report['failed_categories'][] = $category->id;

            return $report;
        }

        $updates = [
            'seo_title' => $seo['seo_title'],
            'seo_description' => $seo['seo_description'],
            'seo_generated_at' => now(),
        ];

        if (($category->description === null || trim($category->description) === '') && $seo['description'] !== '') {
            $updates['description'] = $seo['description'];
        }

        $category->update($updates);
        $report['categories']++;

        return $report;
    }

    private function productFacts(ShopProduct $product): array
    {
        return [
            'name' => $product->name,
            'description' => (string) $product->description,
            'category' => $product->category?->name,
            'price' => Money::format($product->price),
            'colors' => $product->colors ?? [],
            'sizes' => $product->sizes ?? [],
        ];
    }

    private function categoryFacts(ShopCategory $category): array
    {
        $products = $category->products;
        $min = $products->min('price');
        $max = $products->max('price');

        return [
            'name' => $category->name,
            'description' => $category->description,
            'products' => $products->take(self::CATEGORY_SAMPLE)->pluck('name')->all(),
            'min_price' => $min !== null ? Money::format($min) : null,
            'max_price' => $max !== null ? Money::format($max) : null,
        ];
    }

    private function assertValidSeo(string $title, string $description): void
    {
        $this->assertSafeText($title.' '.$description);

        $titleLen = mb_strlen($title);
        $descLen = mb_strlen($description);

        if ($titleLen < self::MIN_TITLE_LENGTH || $titleLen > self::MAX_TITLE_LENGTH) {
            throw new ProductCopyUnavailable('SEO title has invalid length: '.$titleLen);
        }

        if ($descLen < self::MIN_DESCRIPTION_LENGTH || $descLen > self::MAX_DESCRIPTION_LENGTH) {
            throw new ProductCopyUnavailable('SEO description has invalid length: '.$descLen);
        }
    }

    private function assertSafeText(string $text): void
    {
        if (preg_match(self::FORBIDDEN, $text) === 1 || $this->mapper->mentionsBrand($text)) {
            throw new ProductCopyUnavailable('SEO text contains a link, long number, HTML, or brand name.');
        }
    }
}
