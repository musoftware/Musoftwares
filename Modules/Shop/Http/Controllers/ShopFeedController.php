<?php

namespace Modules\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Modules\Shop\Services\ShopMerchantFeed;
use Modules\Shop\Support\ShopUrls;

/** Serves the Google Merchant Center XML product feed for Dokkana. */
class ShopFeedController extends Controller
{
    public function googleShopping(ShopMerchantFeed $feed): Response
    {
        return response()
            ->view('shop::google-shopping', [
                'storeName' => (string) config('shop.name'),
                'storeUrl' => ShopUrls::dokkana('home'),
                'storeDescription' => (string) config('shop.tagline'),
                'items' => $feed->items(),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=1800');
    }
}
