<?php

use Illuminate\Support\Facades\Route;
use Modules\Shop\Http\Controllers\CartController;
use Modules\Shop\Http\Controllers\CheckoutController;
use Modules\Shop\Http\Controllers\ShopFeedController;
use Modules\Shop\Http\Controllers\ShopPolicyController;
use Modules\Shop\Http\Controllers\ShopRobotsController;
use Modules\Shop\Http\Controllers\ShopSitemapController;
use Modules\Shop\Http\Controllers\StorefrontController;

/*
|--------------------------------------------------------------------------
| Dokkana Subdomain Storefront Routes (dokkana.musoftwares.com)
|--------------------------------------------------------------------------
| Registered before main-site domainless routes so the dedicated subdomain
| serves the storefront at root "/" on the exact same Laravel codebase.
*/
Route::domain(config('shop.domain', 'dokkana.musoftwares.com'))
    ->middleware('web')
    ->name('dokkana.')
    ->group(function () {
        Route::get('/', [StorefrontController::class, 'home'])->name('home');
        Route::get('/robots.txt', [ShopRobotsController::class, 'robots'])->name('robots');
        Route::get('/sitemap.xml', [ShopSitemapController::class, 'show'])->name('sitemap');
        Route::get('/google-shopping.xml', [ShopFeedController::class, 'googleShopping'])->name('google-shopping');
        Route::get('/return-policy', [ShopPolicyController::class, 'returns'])->name('return-policy');
        Route::get('/shipping-policy', [ShopPolicyController::class, 'shipping'])->name('shipping-policy');
        Route::get('/{key}.txt', [ShopRobotsController::class, 'indexNowKey'])
            ->where('key', '[a-f0-9]{32}')
            ->name('indexnow.key');
        Route::get('/search', [StorefrontController::class, 'search'])->middleware('throttle:60,1')->name('search');
        Route::get('/collections', [StorefrontController::class, 'collections'])->name('collections');
        Route::get('/collections/{category:slug}', [StorefrontController::class, 'collection'])->name('collection');
        Route::get('/products/{product:slug}', [StorefrontController::class, 'product'])->name('product');

        Route::get('/cart', [CartController::class, 'show'])->name('cart');
        Route::post('/cart/{product}', [CartController::class, 'add'])->whereNumber('product')->middleware('throttle:60,1')->name('cart.add');
        Route::patch('/cart/lines/{key}', [CartController::class, 'update'])->name('cart.update');
        Route::patch('/cart/lines/{key}/options', [CartController::class, 'options'])->name('cart.options');
        Route::delete('/cart/lines/{key}', [CartController::class, 'remove'])->name('cart.remove');

        Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
        Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
        Route::get('/orders/{uuid}/thanks', [CheckoutController::class, 'thanks'])->whereUuid('uuid')->name('thanks');
    });
