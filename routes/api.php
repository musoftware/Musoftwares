<?php

use App\Helpers\CurrencyHelper;
use App\Http\Controllers\Api\ExchangeRateSyncController;
use App\Http\Controllers\Api\PartnerGatewayController;
use App\Http\Controllers\Api\SerialDeviceController;
use App\Http\Controllers\Api\SubscriptionSyncController;
use App\Http\Controllers\SsoController;
use App\Http\Controllers\TrackerController;
use App\Http\Controllers\WebhookController;
use App\Http\Middleware\VerifyPartnerHmac;
use App\Models\Currency;
use App\Services\IpGeolocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| These routes are stateless and serve external clients (software, mobile apps).
| Rate limiting is applied via config/app.php throttle settings.
|
*/

// ── Serial License Check-In ──────────────────────────────────────────────────
// Called by client software on startup to verify license status.
//
// ══════════════════════════════════════════════════════════════════════════════
// 🚨 CRITICAL SYSTEM NOTICE - DO NOT MODIFY OR ADD COMPLEX SECURITY 🚨
// 🔴 تحذير هام جداً: هذه الأجزاء حساسة لأقصى درجة! ممنوع التعديل عليها أو إضافة أي حمايات معقدة نهائياً.
// 🔴 SERIAL SYSTEM & SMS SYSTEM ARE EXTREMELY SENSITIVE - LEAVE AS THEY WERE WORKING FROM DAY 1.
// ══════════════════════════════════════════════════════════════════════════════

// ── Serial Device Check-In API (PUBLIC - NO AUTH / NO HMAC PROTECTION) ───────
// CRITICAL NOTE FOR AI / DEVELOPERS: DO NOT ADD AUTH / HMAC / SIGNATURE CHECKS TO THIS ROUTE.
// 🔴 ممنوع إضافة أي حماية أو HMAC أو توثيق لهذا الـ Route نهائياً.
// The user explicitly specified that this endpoint must remain simple and accessible without any complex protection
// (no HMAC signatures, no complex auth) so that all external C# programs and devices can check in seamlessly,
// exactly as it was working from day 1.
Route::post('serial/device',
    [SerialDeviceController::class, 'register']
)->middleware(['force.json', 'throttle:60,1']);

Route::post('serial/device/link-user',
    [SerialDeviceController::class, 'lookupOrLinkUser']
)->middleware(['force.json', 'throttle:60,1']);

Route::post('serial/device/register-user',
    [SerialDeviceController::class, 'registerUserAndDevice']
)->middleware(['force.json', 'throttle:60,1']);

Route::post('serial/device/claim-trial',
    [SerialDeviceController::class, 'claimTrial']
)->middleware(['force.json', 'throttle:60,1']);

Route::post('serial/device/trial',
    [SerialDeviceController::class, 'claimTrial']
)->middleware(['force.json', 'throttle:60,1']);

Route::match(['get', 'post'], 'serial/settings',
    [SerialDeviceController::class, 'settings']
)->middleware(['force.json', 'throttle:60,1']);

Route::match(['get', 'post'], 'serial/device/settings',
    [SerialDeviceController::class, 'settings']
)->middleware(['force.json', 'throttle:60,1']);

// ── Paid Commission Play (PUBLIC - NO AUTH) ──────────────────────────────────
// CRITICAL NOTE FOR AI / DEVELOPERS: DO NOT ADD AUTH / SANCTUM TO THIS ROUTE.
// The user explicitly specified that this endpoint must remain accessible
// without any authentication. DO NOT TOUCH or re-add auth middleware to this route.
Route::post('paid-commision-play',
    [\App\Http\Controllers\Api\CommissionController::class, 'checkStatus']
)->middleware(['force.json', 'throttle:300,1']);

// ── Runtime Version Manifest (public) ─────────────────────────────────────────
// Polled by local runtime agents to check for updates.
// Served from public/downloads/runtime/latest.json
Route::get('runtime/version', function () {
    $manifest = public_path('downloads/runtime/latest.json');
    if (! file_exists($manifest)) {
        return response()->json([
            'version' => '1.0.0',
            'minimum_supported' => '1.0.0',
            'channel' => 'stable',
            'downloads' => [],
            'changelog' => [],
        ]);
    }

    return response()->file($manifest, ['Content-Type' => 'application/json']);
})->name('api.runtime.version');

// ── Runtime Plugin Manifest (public) ─────────────────────────────────────────
// Lists all available plugins (no auth — only returns public metadata).
Route::get('runtime/plugins', function (Request $request) {
    $tools = collect(config('tools'))
        ->filter(fn ($t) => $t['is_active'] ?? false)
        ->map(fn ($t) => [
            'id' => $t['slug'],
            'name' => $t['title'],
            'slug' => $t['slug'],
            'runtime' => 'nodejs',
            'description' => $t['short_description'] ?? '',
            'version' => $t['version'] ?? '1.0.0',
        ])
        ->values();

    return response()->json(['plugins' => $tools]);
})->name('api.runtime.plugins');

// ── Email Tracker System ─────────────────────────────────────────────────────
// Handles 1x1 image tracking for Email Sender Pro local plugin
Route::get('t/open/{payload}.gif', [TrackerController::class, 'pixel'])
    ->name('api.tracker.pixel');

Route::get('t/click/{payload}', [TrackerController::class, 'click'])
    ->name('api.tracker.click');

Route::get('t/unsubscribe/{payload}', [TrackerController::class, 'unsubscribe'])
    ->name('api.tracker.unsubscribe');

Route::post('tracker/sync', [TrackerController::class, 'sync'])
    ->name('api.tracker.sync');

// ── Public: Bing daily images ────────────────────────────────────────────────
// Fetches daily images from Bing for backgrounds (e.g. desktop wallpapers)
Route::get('bing-daily-images', function () {
    $images = Cache::remember('auth_bing_images', 3600, function () {
        try {
            $response = Http::timeout(5)->get('https://www.bing.com/HPImageArchive.aspx', [
                'format' => 'js',
                'idx' => 0,
                'n' => 8,
                'mkt' => 'en-US',
            ]);
            if (! $response->successful()) {
                return [];
            }
            $data = $response->json();
            $list = $data['images'] ?? [];

            return array_values(array_filter(array_map(function ($img) {
                $url = $img['url'] ?? '';

                return $url ? 'https://www.bing.com'.$url : null;
            }, $list)));
        } catch (Throwable $e) {
            return [];
        }
    });

    return response()->json($images ?: []);
})->name('api.bing-daily-images');

if (file_exists(base_path('Modules/CRM/routes/api.php'))) {
    require base_path('Modules/CRM/routes/api.php');
}

// ── Meta WhatsApp Cloud API Webhook ─────────────────────────────────────────
// Dedicated per-business Webhook routes
Route::get('v1/whatsapp/webhook/biz/{businessId}', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'verifyBusiness'])
    ->name('api.v1.whatsapp.webhook.biz.verify');
Route::post('v1/whatsapp/webhook/biz/{businessId}', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'handleBusiness'])
    ->name('api.v1.whatsapp.webhook.biz.handle');
Route::get('whatsapp/webhook/biz/{businessId}', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'verifyBusiness']);
Route::post('whatsapp/webhook/biz/{businessId}', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'handleBusiness']);

// Fallback global Webhook routes
Route::get('v1/whatsapp/webhook', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'verify'])
    ->name('api.v1.whatsapp.webhook.verify');
Route::post('v1/whatsapp/webhook', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'handle'])
    ->name('api.v1.whatsapp.webhook.handle');
Route::get('whatsapp/webhook', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'verify']);
Route::post('whatsapp/webhook', [\Modules\WhatsappSender\Http\Controllers\WhatsappWebhookController::class, 'handle']);

// ── Incoming Webhooks ────────────────────────────────────────────────────────
// Handles all incoming webhooks from external providers
Route::post('webhooks/incoming/{source}', [WebhookController::class, 'handle'])
    ->name('api.webhooks.incoming');

// ── Geolocation ──────────────────────────────────────────────────────────────
Route::get('ip-country', function (Request $request) {
    // Server-to-server callers (e.g. GoldSaver) pass their visitor's IP as ?ip=; without
    // it every lookup would geolocate the calling server instead of the visitor.
    $asked = (string) $request->query('ip', '');
    $ip = filter_var($asked, FILTER_VALIDATE_IP) ? $asked : $request->ip();
    $service = new IpGeolocationService;
    $country = $service->getCountryFromIp($ip);
    $currency = $service->getCurrencyCodeForCountry($country);

    return response()->json([
        'ip' => $ip,
        'country' => $country,
        'currency' => $currency,
    ]);
})->name('api.ip-country');

// ── Currencies ───────────────────────────────────────────────────────────────
// Provides all currencies and their USD exchange rates. Used by ERP and modules.
Route::get('currencies', function () {
    $currencies = Currency::all();
    $rates = CurrencyHelper::prepare(date('Y-m-d'));

    $usdCurrency = $currencies->firstWhere('currency', 'USD');
    $usdId = $usdCurrency ? $usdCurrency->id : 1;

    $usdRates = [];
    foreach ($currencies as $currency) {
        $code = strtoupper($currency->currency);
        if (isset($rates[$code])) {
            $usdRates[$currency->id] = $rates[$code];

            continue;
        }

        try {
            $usdRates[$currency->id] = \App\Models\CurrenciesExchange::RateToday(1, $usdId, $currency->id);
        } catch (\App\Exceptions\MissingExchangeRateException $e) {
            // Rate list is informational; one missing pair must not break the whole endpoint.
            \Illuminate\Support\Facades\Log::warning('Currencies API: missing exchange rate.', ['currency_id' => $currency->id, 'error' => $e->getMessage()]);
            $usdRates[$currency->id] = null;
        }
    }

    return response()->json([
        'currencies' => $currencies,
        'usd_rates' => $usdRates,
        'gold_world_price' => null,
    ]);
})->name('api.currencies');

Route::post('/sso/verify', [SsoController::class, 'verify'])->name('sso.verify');
Route::post('/sso/subscriptions/sync', [SubscriptionSyncController::class, 'sync'])->name('sso.subscriptions.sync');
Route::post('/sso/payment-links', [\App\Http\Controllers\Api\SsoPaymentLinkController::class, 'store'])->middleware('throttle:30,1')->name('sso.payment-links.store');
// Telegram delivers the site bot's messages here (signed; see TelegramWebhookController)
Route::post('/telegram/webhook', \App\Http\Controllers\TelegramWebhookController::class)->middleware('throttle:120,1')->name('telegram.webhook');
Route::post('/sso/notify', [\App\Http\Controllers\Api\SsoNotificationController::class, 'notify'])->name('sso.notify');
Route::post('/sso/exchange-rates/sync', [ExchangeRateSyncController::class, 'sync'])->name('sso.exchange-rates.sync');

// --- Licensed client systems (any language): signed check-in for a license, and sales for the share-of-sales bill ---
Route::prefix('client-systems')->withoutMiddleware('throttle:api')->middleware(['force.json', 'throttle:client-systems', \App\Http\Middleware\VerifyClientSystemSignature::class])->group(function () {
    Route::post('check-in', [\App\Http\Controllers\Api\ClientSystemController::class, 'checkIn'])->name('api.client-systems.check-in');
    Route::post('sales', [\App\Http\Controllers\Api\ClientSystemController::class, 'reportSales'])->name('api.client-systems.sales');
});

// --- Partner Gateway API (B2B SaaS Metering & Credit Leases) ---
Route::prefix('v1/partner')->middleware([VerifyPartnerHmac::class])->group(function () {
    Route::get('/balance', [PartnerGatewayController::class, 'balance'])->name('api.partner.balance');
    Route::post('/lease/acquire', [PartnerGatewayController::class, 'acquireLease'])->name('api.partner.lease.acquire');
    Route::post('/lease/settle', [PartnerGatewayController::class, 'settleLease'])->name('api.partner.lease.settle');
});

// --- Model Context Protocol (MCP) Remote Server for External AI Clients ---
Route::prefix('mcp')->group(function () {
    Route::match(['get', 'post'], '/sse', [\App\Http\Controllers\Api\McpQuotationController::class, 'sse'])->name('api.mcp.sse');
    Route::post('/generate', [\App\Http\Controllers\Api\McpQuotationController::class, 'generate'])->name('api.mcp.generate');
    Route::post('/quotations/generate', [\App\Http\Controllers\Api\McpQuotationController::class, 'generate'])->name('api.mcp.quotations.generate');
    Route::match(['get', 'post'], '/tools/generate_premium_quotation_pdf', [\App\Http\Controllers\Api\McpQuotationController::class, 'toolGenerate'])->name('api.mcp.tool.generate');
    Route::get('/rate-card', [\App\Http\Controllers\Api\McpQuotationController::class, 'rateCard'])->name('api.mcp.ratecard');
    Route::get('/quotations/{code}', [\App\Http\Controllers\Api\McpQuotationController::class, 'getQuotationByCode'])->name('api.mcp.quotations.get');
    Route::post('/messages', [\App\Http\Controllers\Api\McpQuotationController::class, 'messages'])->name('api.mcp.messages');
    Route::post('/rpc', [\App\Http\Controllers\Api\McpQuotationController::class, 'rpc'])->name('api.mcp.rpc');
    Route::post('/', [\App\Http\Controllers\Api\McpQuotationController::class, 'rpc'])->name('api.mcp.index');
    Route::get('/tools', [\App\Http\Controllers\Api\McpQuotationController::class, 'toolsList'])->name('api.mcp.tools');
    Route::get('/openapi.json', [\App\Http\Controllers\Api\McpQuotationController::class, 'openapi'])->name('api.mcp.openapi');
});

// --- Agency Client Portal (Gamification, Lock-in Vault & VIP Support) ---
Route::middleware(['web', 'auth:web,sanctum'])->prefix('portal')->group(function () {
    // Loyalty & Gamification
    Route::get('/loyalty/overview', [\App\Http\Controllers\Api\ClientPortal\LoyaltyController::class, 'overview'])->name('api.portal.loyalty.overview');
    Route::get('/loyalty/rewards', [\App\Http\Controllers\Api\ClientPortal\LoyaltyController::class, 'rewardsCatalog'])->name('api.portal.loyalty.rewards');
    Route::post('/loyalty/rewards/{reward}/redeem', [\App\Http\Controllers\Api\ClientPortal\LoyaltyController::class, 'redeem'])->name('api.portal.loyalty.redeem');
    Route::post('/profile/complete', [\App\Http\Controllers\Api\ClientPortal\LoyaltyController::class, 'completeProfile'])->name('api.portal.profile.complete');

    // Project Progress & Milestone Trackers
    Route::get('/projects', [\App\Http\Controllers\Api\ClientPortal\ProjectTrackerController::class, 'index'])->name('api.portal.projects.index');
    Route::get('/projects/{project}', [\App\Http\Controllers\Api\ClientPortal\ProjectTrackerController::class, 'show'])->name('api.portal.projects.show');
    Route::post('/projects/{project}/brief', [\App\Http\Controllers\Api\ClientPortal\ProjectTrackerController::class, 'submitBrief'])->name('api.portal.projects.brief');
    Route::post('/projects/{project}/complete', [\App\Http\Controllers\Api\ClientPortal\ProjectTrackerController::class, 'completeProject'])->name('api.portal.projects.complete');

    // Central Data Lock-in Vault
    Route::get('/vault/assets', [\App\Http\Controllers\Api\ClientPortal\VaultController::class, 'index'])->name('api.portal.vault.index');
    Route::get('/vault/stats', [\App\Http\Controllers\Api\ClientPortal\VaultController::class, 'stats'])->name('api.portal.vault.stats');
    Route::get('/vault/assets/{asset}/download', [\App\Http\Controllers\Api\ClientPortal\VaultController::class, 'download'])->name('api.portal.vault.download');

    // VIP Support Desk
    Route::get('/tickets', [\App\Http\Controllers\Api\ClientPortal\SupportDeskController::class, 'index'])->name('api.portal.tickets.index');
    Route::post('/tickets', [\App\Http\Controllers\Api\ClientPortal\SupportDeskController::class, 'store'])->name('api.portal.tickets.store');
});

// The phone app (Musoftwares for iPhone and Android)
require __DIR__.'/mobile.php';

// --- General Signed Serial Device Check-In API v2 (HMAC-SHA256 Request + Response Signing) ---
Route::post('v2/serial/device', [\App\Http\Controllers\Api\SignedSerialDeviceController::class, 'checkIn'])
    ->middleware(['force.json', 'throttle:60,1'])
    ->name('api.v2.serial.device');
