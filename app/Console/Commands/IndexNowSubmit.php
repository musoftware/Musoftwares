<?php

namespace App\Console\Commands;

use App\Services\IndexNowService;
use Illuminate\Console\Command;
use Modules\Shop\Services\Seo\ShopIndexNow;

class IndexNowSubmit extends Command
{
    protected $signature = 'seo:indexnow {--force : Send every public page again, not only the changed ones}';

    protected $description = 'Tell IndexNow search engines about new or changed public pages (only what changed).';

    public function handle(IndexNowService $indexNow, ShopIndexNow $shopIndexNow): int
    {
        if (! $indexNow->enabled() && ! $this->option('force')) {
            $this->info('IndexNow is off. Set the indexnow_enabled setting to 1 to turn it on.');

            return self::SUCCESS;
        }

        $force = (bool) $this->option('force');
        $accepted = $indexNow->submitChanged($force);
        $dokkanaAccepted = $shopIndexNow->submitChanged($force);
        $this->info("IndexNow accepted {$accepted} main page(s) and {$dokkanaAccepted} Dokkana page(s).");

        return self::SUCCESS;
    }
}
