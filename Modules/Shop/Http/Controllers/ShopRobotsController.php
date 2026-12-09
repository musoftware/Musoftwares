<?php

namespace Modules\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\IndexNowService;
use Illuminate\Http\Response;
use Modules\Shop\Support\ShopUrls;

/** Serves Dokkana's own robots.txt and IndexNow verification file on its dedicated subdomain. */
class ShopRobotsController extends Controller
{
    public function robots(): Response
    {
        $sitemap = ShopUrls::dokkana('sitemap');
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /search',
            'Disallow: /orders/',
            'Disallow: /admin/',
            'Disallow: /store/',
            '',
            'Sitemap: '.$sitemap,
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function indexNowKey(IndexNowService $indexNow, string $key): Response
    {
        abort_unless(hash_equals($indexNow->key(), $key), 404);

        return response($key, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
