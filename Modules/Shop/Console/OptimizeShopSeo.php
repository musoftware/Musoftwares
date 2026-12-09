<?php

namespace Modules\Shop\Console;

use Illuminate\Console\Command;
use Modules\Shop\Services\Seo\ShopSeoOptimizer;

class OptimizeShopSeo extends Command
{
    protected $signature = 'shop:optimize-seo
        {--limit=10 : How many products to optimize in this run}
        {--product= : Optimize one product by ID}
        {--category= : Optimize one category by ID}
        {--force : Regenerate SEO even if already set}';

    protected $description = 'Automatically generate Arabic SEO titles and meta descriptions for Dokkana products and categories with Claude';

    public function handle(ShopSeoOptimizer $optimizer): int
    {
        if ((string) config('services.anthropic.key') === '') {
            $this->info('ANTHROPIC_API_KEY is not set, nothing to do.');

            return self::SUCCESS;
        }

        $product = $this->option('product');
        $category = $this->option('category');

        $report = $optimizer->handle(
            limit: (int) $this->option('limit'),
            productId: $product ? (int) $product : null,
            categoryId: $category ? (int) $category : null,
            force: (bool) $this->option('force'),
        );

        $this->info(json_encode($report, JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
