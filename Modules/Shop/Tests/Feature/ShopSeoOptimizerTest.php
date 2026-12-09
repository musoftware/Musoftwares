<?php

namespace Modules\Shop\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Modules\Shop\Models\ShopCategory;
use Modules\Shop\Models\ShopProduct;
use Modules\Shop\Services\Content\ProductCopyUnavailable;
use Modules\Shop\Services\Seo\ShopSeoOptimizer;
use Modules\Shop\Services\Seo\ShopSeoWriter;
use Tests\TestCase;

class ShopSeoOptimizerTest extends TestCase
{
    use RefreshDatabase;

    private const GOOD_TITLE = 'سوت قطن رجالي مريح للخروج والصيف';

    private const GOOD_DESC = 'اشتري سوت قطن رجالي مريح بخامة ناعمة ومقاسات متعددة بسعر 499 ج.م مع الدفع عند الاستلام والتوصيل لمحافظات مصر.';

    private const GOOD_CAT_TITLE = 'ملابس رجالي وحريمي أونلاين في مصر';

    private const GOOD_CAT_DESC = 'تسوق أحدث الملابس القطنية المريحة بأفضل الأسعار في مصر مع الدفع عند الاستلام والتوصيل السريع لكل المحافظات.';

    private function category(array $overrides = []): ShopCategory
    {
        return ShopCategory::create($overrides + [
            'name' => 'ملابس',
            'slug' => 'clothes',
            'is_active' => true,
        ]);
    }

    private function product(ShopCategory $category, array $overrides = []): ShopProduct
    {
        return ShopProduct::create($overrides + [
            'category_id' => $category->id,
            'name' => 'سوت قطن مريح',
            'slug' => 'cotton-suit',
            'description' => 'سوت قطن صيفي مريح جدا للخروج اليومي.',
            'price' => 499,
            'colors' => ['أسود'],
            'sizes' => ['L', 'XL'],
            'is_active' => true,
            'in_stock' => true,
        ]);
    }

    private function bindWriter(
        string $productTitle = self::GOOD_TITLE,
        string $productDesc = self::GOOD_DESC,
        string $catTitle = self::GOOD_CAT_TITLE,
        string $catDesc = self::GOOD_CAT_DESC,
        string $catBody = 'تشكيلة ملابس قطنية عملية للاستخدام اليومي. الدفع عند الاستلام.',
        ?string $failure = null,
    ): object {
        $writer = new class($productTitle, $productDesc, $catTitle, $catDesc, $catBody, $failure) implements ShopSeoWriter
        {
            public array $productCalls = [];

            public array $categoryCalls = [];

            public function __construct(
                private string $productTitle,
                private string $productDesc,
                private string $catTitle,
                private string $catDesc,
                private string $catBody,
                private ?string $failure,
            ) {}

            public function product(array $facts): array
            {
                $this->productCalls[] = $facts;
                if ($this->failure !== null) {
                    throw new ProductCopyUnavailable($this->failure);
                }

                return ['seo_title' => $this->productTitle, 'seo_description' => $this->productDesc];
            }

            public function category(array $facts): array
            {
                $this->categoryCalls[] = $facts;
                if ($this->failure !== null) {
                    throw new ProductCopyUnavailable($this->failure);
                }

                return [
                    'seo_title' => $this->catTitle,
                    'seo_description' => $this->catDesc,
                    'description' => $this->catBody,
                ];
            }
        };

        $this->app->instance(ShopSeoWriter::class, $writer);

        return $writer;
    }

    public function test_it_generates_seo_for_products_and_categories_and_does_not_pay_twice(): void
    {
        $category = $this->category();
        $product = $this->product($category);
        $writer = $this->bindWriter();

        $first = app(ShopSeoOptimizer::class)->handle(10);
        $second = app(ShopSeoOptimizer::class)->handle(10);

        $product->refresh();
        $category->refresh();

        $this->assertSame(1, $first['products']);
        $this->assertSame(1, $first['categories']);
        $this->assertSame(0, $second['products']);
        $this->assertSame(0, $second['categories']);
        $this->assertCount(1, $writer->productCalls);
        $this->assertCount(1, $writer->categoryCalls);

        $this->assertSame(self::GOOD_TITLE, $product->seo_title);
        $this->assertSame(self::GOOD_DESC, $product->seo_description);
        $this->assertNotNull($product->seo_generated_at);

        $this->assertSame(self::GOOD_CAT_TITLE, $category->seo_title);
        $this->assertSame(self::GOOD_CAT_DESC, $category->seo_description);
        $this->assertNotNull($category->description);
        $this->assertNotNull($category->seo_generated_at);
    }

    public function test_it_respects_manual_admin_seo_unless_forced(): void
    {
        $category = $this->category(['seo_title' => 'عنوان يدوي للقسم', 'seo_description' => 'وصف ميتا يدوي للقسم كتبه الأدمن بنفسه.']);
        $product = $this->product($category, ['seo_title' => 'عنوان يدوي للمنتج', 'seo_description' => 'وصف ميتا يدوي للمنتج كتبه الأدمن بنفسه.']);
        $writer = $this->bindWriter();

        app(ShopSeoOptimizer::class)->handle(10);
        $this->assertCount(0, $writer->productCalls);
        $this->assertCount(0, $writer->categoryCalls);

        app(ShopSeoOptimizer::class)->handle(10, force: true);
        $this->assertCount(1, $writer->productCalls);
        $this->assertCount(1, $writer->categoryCalls);
        $this->assertSame(self::GOOD_TITLE, $product->refresh()->seo_title);
    }

    public function test_unsafe_or_invalid_length_seo_is_rejected(): void
    {
        $category = $this->category();
        $product = $this->product($category);
        $this->bindWriter(productTitle: 'حذاء Nike أصلي ممتاز', productDesc: self::GOOD_DESC);

        $report = app(ShopSeoOptimizer::class)->handle(10, productId: $product->id);

        $this->assertSame([$product->id], $report['failed_products']);
        $this->assertNull($product->refresh()->seo_title);
        $this->assertNull($product->seo_generated_at);
    }

    public function test_command_skips_cleanly_without_anthropic_key(): void
    {
        config(['services.anthropic.key' => null]);
        $category = $this->category();
        $this->product($category);
        $writer = $this->bindWriter();

        $this->assertSame(0, Artisan::call('shop:optimize-seo'));
        $this->assertCount(0, $writer->productCalls);
    }
}
