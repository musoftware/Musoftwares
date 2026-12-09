<?php

namespace Modules\Shop\Services\Seo;

use App\Models\AdminSettings;
use App\Services\IndexNowService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Shop\Models\ShopCategory;
use Modules\Shop\Models\ShopProduct;
use Modules\Shop\Support\ShopUrls;

/** Submits new or changed Dokkana subdomain URLs to IndexNow search engines. */
class ShopIndexNow
{
    private const ENDPOINT = 'https://api.indexnow.org/indexnow';

    private const SENT_SETTING = 'dokkana_indexnow_submitted';

    private const CHUNK_SIZE = 500;

    public function __construct(private readonly IndexNowService $indexNow) {}

    /** @return array<string, string> Dokkana public URL => content stamp */
    public function publicPages(): array
    {
        $products = ShopProduct::visible()->get(['slug', 'updated_at']);
        $categories = ShopCategory::visible()->withVisibleProducts()->get(['slug', 'updated_at']);

        $pages = [
            ShopUrls::dokkana('home') => (string) ($products->max('updated_at') ?? 'none'),
            ShopUrls::dokkana('collections') => (string) ($categories->max('updated_at') ?? 'none'),
        ];

        foreach ($categories as $category) {
            $pages[$category->dokkanaUrl()] = (string) ($category->updated_at ?? 'none');
        }

        foreach ($products as $product) {
            $pages[$product->dokkanaUrl()] = (string) ($product->updated_at ?? 'none');
        }

        return $pages;
    }

    /** @return list<string> */
    public function changedUrls(bool $force = false): array
    {
        $sent = $force ? [] : $this->sent();

        return array_keys(array_filter(
            $this->publicPages(),
            fn (string $stamp, string $url) => ($sent[$url] ?? null) !== $stamp,
            ARRAY_FILTER_USE_BOTH
        ));
    }

    public function submitChanged(bool $force = false): int
    {
        $pages = $this->publicPages();
        $accepted = 0;

        foreach (array_chunk($this->changedUrls($force), self::CHUNK_SIZE) as $chunk) {
            if (! $this->post($chunk)) {
                break;
            }
            $this->remember(array_intersect_key($pages, array_flip($chunk)));
            $accepted += count($chunk);
        }

        return $accepted;
    }

    /** @param  list<string>  $urls */
    private function post(array $urls): bool
    {
        $key = $this->indexNow->key();
        $keyLocation = ShopUrls::dokkana('indexnow.key', ['key' => $key]);

        try {
            $response = Http::timeout(20)->acceptJson()->post(self::ENDPOINT, [
                'host' => ShopUrls::domain(),
                'key' => $key,
                'keyLocation' => $keyLocation,
                'urlList' => array_values($urls),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Dokkana IndexNow request failed.', ['error' => $e->getMessage()]);

            return false;
        }

        if (! in_array($response->status(), [200, 202], true)) {
            Log::warning('Dokkana IndexNow rejected submit.', ['status' => $response->status(), 'body' => Str::limit($response->body(), 300)]);

            return false;
        }

        return true;
    }

    /** @return array<string, string> */
    private function sent(): array
    {
        $decoded = json_decode((string) AdminSettings::GetValue(self::SENT_SETTING, '{}'), true);

        return is_array($decoded) ? $decoded : [];
    }

    /** @param  array<string, string>  $pages */
    private function remember(array $pages): void
    {
        AdminSettings::SetValue(self::SENT_SETTING, json_encode($pages + $this->sent(), JSON_UNESCAPED_SLASHES));
    }
}
