<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketplace\Http\Controllers\DashboardController;
use Modules\Marketplace\Http\Controllers\ServiceController;
use Modules\Marketplace\Http\Controllers\ServiceCategoryController;
use Modules\Marketplace\Http\Controllers\ServiceOrderController;
use Modules\Marketplace\Http\Controllers\CheckoutController;
use Modules\Marketplace\Http\Controllers\DeliverableController;
use Modules\Marketplace\Http\Controllers\FreeDownloadController;
use Modules\Marketplace\Http\Controllers\ServiceSerialController;
use Modules\Marketplace\Http\Controllers\OrderMessageController;
use Modules\Marketplace\Http\Controllers\PromotionsController;
use Modules\Marketplace\Http\Controllers\ReferralController;
use Modules\Marketplace\Http\Controllers\ServiceReviewController;
use Modules\Marketplace\Http\Controllers\WishlistController;

// Single group — order matters: literal routes BEFORE wildcards
Route::middleware('web')
    ->prefix('marketplace')
    ->name('marketplace.')
    ->group(function () {

        // ── Public Pages & Semantic Routes ───────────────────────────────
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/catalog', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services', fn (\Illuminate\Http\Request $request) => redirect()->to(
            route('marketplace.services.index', $request->query()),
            301
        ))->name('services.legacy');
        Route::get('/categories/{slug}', [ServiceCategoryController::class, 'showCategory'])->name('categories.show');
        Route::get('/technologies/{tag}', [ServiceController::class, 'showTechnology'])->name('technologies.show');
        Route::get('/integrations/{tag}', [ServiceController::class, 'showIntegration'])->name('integrations.show');

        // ── Machine Readable APIs v1 ───────────────────────────────────────
        Route::prefix('api/v1')->name('api.v1.')->group(function () {
            Route::get('/services', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'services'])->name('services');
            Route::get('/categories', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'categories'])->name('categories');
            Route::get('/search', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'search'])->name('search');
            Route::get('/search/autocomplete', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'autocomplete'])->name('autocomplete');
            Route::get('/pricing', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'pricing'])->name('pricing');
            Route::get('/openapi.json', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'openapi'])->name('openapi');

            Route::middleware('auth')->group(function () {
                Route::post('/orders', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'createOrder'])->name('orders.create');
                Route::get('/orders/{order}/status', [\Modules\Marketplace\Http\Controllers\Api\MarketplaceApiController::class, 'orderStatus'])->name('orders.status');
            });
        });

        Route::get('/api/categories', [ServiceCategoryController::class, 'apiIndex'])->name('categories.api');

        // Free downloads
        Route::post('/downloads/{service}/request', [FreeDownloadController::class, 'requestDownload'])->name('downloads.request');
        Route::get('/downloads/claim/{token}', [FreeDownloadController::class, 'claimDownload'])->name('downloads.claim');


        // Ordering without an account: opens one and goes to payment
        Route::post('/orders/guest', [\Modules\Marketplace\Http\Controllers\OrderCheckoutController::class, 'guest'])->name('orders.guest');

        // ── Auth-only ─────────────────────────────────────────────────────
        Route::middleware('auth')->group(function () {

            // Dashboard
            // The old two-mode dashboard: buyers go to their orders, sellers to the seller dashboard.
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('home');
            Route::get('/dashboard/alias', [DashboardController::class, 'index'])->name('dashboard.alias');

            // Services CRUD
            Route::get('/services/create',        [ServiceController::class, 'create'])->name('services.create');
            Route::get('/services/create-ai',     [ServiceController::class, 'createAi'])->name('services.create_ai');
            Route::post('/services/store-ai',    [ServiceController::class, 'storeAi'])->middleware('throttle:30,60')->name('services.store_ai');
            Route::post('/services',              [ServiceController::class, 'store'])->name('services.store');
            Route::post('/services/generate-ai-image', [ServiceController::class, 'generateAiImage'])->middleware('throttle:30,60')->name('services.generate-ai-image');
            Route::post('/services/get-ai-image-prompt', [ServiceController::class, 'getAiImagePrompt'])->middleware('throttle:30,60')->name('services.get-ai-image-prompt');
            Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
            Route::put('/services/{service}',     [ServiceController::class, 'update'])->name('services.update');
            Route::delete('/services/{service}',  [ServiceController::class, 'destroy'])->name('services.destroy');


            // Orders Lifecycle
            Route::get('/orders',           [ServiceOrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/resume',    [\Modules\Marketplace\Http\Controllers\OrderCheckoutController::class, 'resume'])->name('orders.resume');
            Route::get('/orders/resume/failed', [\Modules\Marketplace\Http\Controllers\OrderCheckoutController::class, 'resumeFailed'])->name('orders.resume-failed');
            Route::get('/orders/{order}',   [ServiceOrderController::class, 'show'])->name('orders.show');
            Route::post('/orders',          [ServiceOrderController::class, 'store'])->name('orders.store');
            Route::post('/orders/{order}/complete', [ServiceOrderController::class, 'complete'])->name('orders.complete');
            Route::post('/orders/{order}/dispute',  [ServiceOrderController::class, 'dispute'])->name('orders.dispute');
            Route::post('/orders/{order}/cancel-request', [ServiceOrderController::class, 'requestCancellation'])->name('orders.cancel-request');
            Route::post('/orders/{order}/cancel-accept', [ServiceOrderController::class, 'acceptCancellation'])->name('orders.cancel-accept');
            Route::post('/orders/{order}/cancel-decline', [ServiceOrderController::class, 'declineCancellation'])->name('orders.cancel-decline');

            // Work Deliverables & Revisions
            Route::post('/orders/{order}/deliver', [DeliverableController::class, 'submitWork'])->name('orders.deliver');
            Route::post('/orders/{order}/revision',[DeliverableController::class, 'requestRevision'])->name('orders.revision');
            Route::post('/orders/{order}/messages', [OrderMessageController::class, 'store'])->name('orders.messages.store');
            Route::post('/orders/{order}/review',   [ServiceReviewController::class, 'store'])->name('orders.review.store');
            Route::post('/orders/{order}/reviews',  [ServiceReviewController::class, 'store']);

            // Cart Checkout
            Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

            // Promotions & Coupons
            Route::post('/coupons/apply', [PromotionsController::class, 'applyCoupon'])->name('coupons.apply');

            // Referral Network & Withdrawals
            Route::post('/referral/withdraw', [ReferralController::class, 'withdraw'])->name('referral.withdraw');

            // Wishlist / Favorites
            Route::get('/favorites', [WishlistController::class, 'index'])->name('favorites.index');
            Route::post('/services/{service}/favorite', [WishlistController::class, 'toggle'])->name('favorites.toggle');
        });

        // ── Wildcard — optional slug supported ────────────────────────────
        Route::get('/services/{id}/{slug?}', [ServiceController::class, 'show'])->name('services.show');
    });

// -- Seller Landing Pages ------------------------------------------
Route::middleware(['web', 'auth'])
    ->prefix('marketplace')
    ->name('marketplace.')
    ->group(function () {
        // CRUD
        Route::get('/landing-pages', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageController::class, 'index'])->name('landing-pages.index');
        Route::get('/landing-pages/create/{service}', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageController::class, 'create'])->name('landing-pages.create');
        Route::post('/landing-pages/{service}', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageController::class, 'store'])->name('landing-pages.store');
        Route::get('/landing-pages/{service}/edit/{landingPage?}', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageController::class, 'edit'])->name('landing-pages.edit');
        Route::put('/landing-pages/{service}/{landingPage?}', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageController::class, 'update'])->name('landing-pages.update');
        Route::post('/landing-pages/{landingPage}/duplicate', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageController::class, 'duplicate'])->name('landing-pages.duplicate');

        // Submissions
        Route::get('/landing-pages/{service}/submissions', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageSubmissionController::class, 'submissions'])->name('landing-pages.submissions');
        Route::delete('/landing-pages/submissions/{submission}', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageSubmissionController::class, 'destroySubmission'])->name('landing-pages.submissions.destroy');
        Route::get('/landing-pages/{service}/submissions/export', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageSubmissionController::class, 'exportSubmissions'])->name('landing-pages.submissions.export');

        // Analytics
        Route::get('/landing-pages/{service}/analytics', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageAnalyticsController::class, 'analytics'])->name('landing-pages.analytics');

        // AI Generation
        Route::post('/landing-pages/{service}/generate-questions', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageAIController::class, 'generateQuestions'])->middleware('throttle:30,60')->name('landing-pages.generate-questions');
        Route::post('/landing-pages/{service}/generate-faqs', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageAIController::class, 'generateFAQs'])->middleware('throttle:30,60')->name('landing-pages.generate-faqs');
        Route::post('/landing-pages/{service}/generate-pricing', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageAIController::class, 'generatePricingTables'])->middleware('throttle:30,60')->name('landing-pages.generate-pricing');
        Route::post('/landing-pages/{service}/generate-content', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageAIController::class, 'generateLandingPageContent'])->middleware('throttle:30,60')->name('landing-pages.generate-content');
    });

        // ── Seller Portal ─────────────────────────────────────────────────
// One seller dashboard for everyone who sells; each page reads only the user's own services and orders.
Route::middleware(['web', 'auth'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('/dashboard', [\Modules\Marketplace\Http\Controllers\Seller\SellerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/products', [\Modules\Marketplace\Http\Controllers\Seller\SellerPortalController::class, 'products'])->name('products');
        Route::get('/orders', [\Modules\Marketplace\Http\Controllers\Seller\SellerPortalController::class, 'orders'])->name('orders');
        Route::get('/withdraw', [\Modules\Marketplace\Http\Controllers\Seller\SellerPortalController::class, 'withdraw'])->name('withdraw');
        Route::permanentRedirect('/payouts', '/seller/withdraw')->name('payouts');
        Route::get('/serials', [ServiceSerialController::class, 'index'])->name('serials.index');
        Route::post('/serials', [ServiceSerialController::class, 'store'])->name('serials.store');
        Route::post('/serials/bulk', [ServiceSerialController::class, 'bulkStore'])->name('serials.bulkStore');
    });

// -- Public Landing Page Routes ------------------------------------
Route::middleware(['web'])
    ->name('services.')
    ->group(function () {
        Route::get('/s/{slug}', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPagePublicController::class, 'show'])->name('landing-page.show');
        Route::get('/s/preview/{template}', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPagePublicController::class, 'previewTemplate'])->name('landing-page.preview');
        Route::post('/s/{slug}/submit', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageSubmissionController::class, 'submitForm'])->name('landing-page.submit');
        
        // Analytics Tracking endpoints
        Route::post('/s/track/cta', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageAnalyticsController::class, 'trackCtaClick'])->name('landing-page.track.cta');
        Route::post('/s/track/scroll', [\Modules\Marketplace\Http\Controllers\Seller\ServiceLandingPageAnalyticsController::class, 'trackScroll'])->name('landing-page.track.scroll');
    });

// -- Admin Routes --------------------------------------------------
Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin/marketplace')
    ->name('admin.marketplace.')
    ->group(function () {
        Route::get('/service-landing-pages', [\Modules\Marketplace\Http\Controllers\Admin\AdminServiceLandingPageController::class, 'index'])->name('service-landing-pages.index');
        Route::post('/service-landing-pages/{landingPage}/toggle-status', [\Modules\Marketplace\Http\Controllers\Admin\AdminServiceLandingPageController::class, 'toggleStatus'])->name('service-landing-pages.toggle-status');
        Route::delete('/service-landing-pages/{landingPage}', [\Modules\Marketplace\Http\Controllers\Admin\AdminServiceLandingPageController::class, 'destroy'])->name('service-landing-pages.destroy');

        // Service Playbooks (أدلة الخدمات وكيفية العمل)
        Route::get('/service-playbooks/service-details/{service}', [\Modules\Marketplace\Http\Controllers\Admin\ServicePlaybookController::class, 'getServiceDetails'])->name('service-playbooks.service-details');
        Route::resource('service-playbooks', \Modules\Marketplace\Http\Controllers\Admin\ServicePlaybookController::class);

        // Quotations (عروض الأسعار)
        Route::post('/quotations/{quotation}/duplicate', [\Modules\Marketplace\Http\Controllers\Admin\QuotationController::class, 'duplicate'])->name('quotations.duplicate');
        Route::resource('quotations', \Modules\Marketplace\Http\Controllers\Admin\QuotationController::class);
    });

