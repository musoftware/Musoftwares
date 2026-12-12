<?php

use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Api\Mobile\AdminClientController;
use App\Http\Controllers\Api\Mobile\AdminInvoicesController;
use App\Http\Controllers\Api\Mobile\AdminMoneyController;
use App\Http\Controllers\Api\Mobile\AiProjectsController;
use App\Http\Controllers\Api\Mobile\ApkGalleryController;
use App\Http\Controllers\Api\Mobile\AppUpdateController;
use App\Http\Controllers\Api\Mobile\AuthController;
use App\Http\Controllers\Api\Mobile\BillingController;
use App\Http\Controllers\Api\Mobile\CommunityController;
use App\Http\Controllers\Api\Mobile\DailyGiftController;
use App\Http\Controllers\Api\Mobile\GameCreditsController;
use App\Http\Controllers\Api\Mobile\GameScoresController;
use App\Http\Controllers\Api\Mobile\GiftCouponController;
use App\Http\Controllers\Api\Mobile\PhoneAppLicenseController;
use App\Http\Controllers\Api\Mobile\ReferralApiController;
use App\Http\Controllers\Billing\InvoiceController;
use App\Http\Middleware\ForceJsonRequest;
use App\Http\Middleware\MobileApp;
use App\Http\Middleware\MobileBuilderAccess;
use App\Services\AdminAppDashboard;
use Illuminate\Support\Facades\Route;
use Modules\AppBuilder\Http\Controllers\BuilderChatController;
use Modules\AppBuilder\Http\Controllers\BuilderInspectionController;
use Modules\AppBuilder\Http\Controllers\BuilderPaymentController;
use Modules\AppBuilder\Http\Controllers\LiveTrialController;

// Loaded inside the /api prefix. The app signs in with a Sanctum token; it has no session and no CSRF.
Route::prefix('mobile')->name('mobile.')->middleware(['force.json', MobileApp::class])->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login');
    Route::post('token', [AuthController::class, 'exchange'])->middleware('throttle:20,1')->name('token');
    Route::get('app-update', [AppUpdateController::class, 'show'])->middleware('throttle:60,1')->name('app-update.show');
    // a score game's weekly table is public; a signed-in player also gets their own line
    Route::get('games/{game}/leaderboard', [GameScoresController::class, 'index'])->middleware('throttle:60,1')->name('games.leaderboard');
    Route::get('app-update/download', [AppUpdateController::class, 'download'])->withoutMiddleware('force.json')->middleware('throttle:20,1')->name('app-update.download');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::middleware(['verified', 'throttle:30,1'])->group(function () {
            Route::get('daily', [DailyGiftController::class, 'show'])->name('daily.show');
            Route::post('daily', [DailyGiftController::class, 'open'])->name('daily.open');
        });
        Route::post('devices', [AuthController::class, 'device'])->middleware('throttle:20,1')->name('devices');
        Route::post('phone-apps/license', [PhoneAppLicenseController::class, 'show'])->middleware('throttle:30,1')->name('phone-apps.license');
        // hint credits a phone game buys with the wallet balance; the credits themselves stay on the phone
        Route::prefix('games/{game}/credit-packs')->name('games.credit-packs.')->controller(GameCreditsController::class)->group(function () {
            Route::get('/', 'index')->middleware('throttle:30,1')->name('index');
            Route::post('{pack}/buy', 'buy')->middleware('throttle:10,1')->name('buy');
        });
        Route::post('games/name-shown', [GameScoresController::class, 'nameShown'])->middleware('throttle:20,1')->name('games.name-shown');
        Route::post('games/{game}/scores', [GameScoresController::class, 'store'])->middleware('throttle:20,1')->name('games.scores.store');
        Route::get('referral', ReferralApiController::class)->middleware(['verified', 'throttle:30,1'])->name('referral');

        Route::middleware(['verified', 'throttle:60,1'])->group(function () {
            Route::get('coupon', [GiftCouponController::class, 'show'])->name('coupon.show');
            Route::post('invoices/{uuid}/coupon', [GiftCouponController::class, 'applyToInvoice'])->name('invoices.coupon');
        });

        Route::prefix('apks')->name('apks.')->middleware(['verified', 'throttle:60,1'])->controller(ApkGalleryController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('{androidApk}', 'show')->name('show');
            Route::get('{androidApk}/download', 'download')->withoutMiddleware('force.json')->middleware('throttle:20,1')->name('download');
        });

        Route::prefix('community')->name('community.')->middleware(['verified', 'throttle:90,1'])->controller(CommunityController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('join', 'join')->name('join');
            Route::post('posts', 'store')->name('posts.store');
            Route::delete('posts/{post}', 'destroy')->name('posts.destroy');
            Route::post('posts/{post}/like', 'like')->name('posts.like');
            Route::post('posts/{post}/report', 'report')->name('posts.report');
            Route::get('posts/{post}/comments', 'comments')->name('comments.index');
            Route::post('posts/{post}/comments', 'comment')->name('comments.store');
            Route::delete('comments/{comment}', 'destroyComment')->name('comments.destroy');
            Route::post('comments/{comment}/report', 'reportComment')->name('comments.report');
            Route::post('members/{user}/block', 'block')->name('members.block');
            Route::delete('blocks', 'unblockAll')->name('blocks.clear');
            Route::post('members/{user}/ban', 'ban')->middleware('admin')->name('members.ban');
            Route::post('members/{user}/verify', 'verify')->middleware('admin')->name('members.verify');
            Route::post('posts/{post}/restore', 'restore')->middleware('admin')->name('posts.restore');
        });

        Route::middleware('verified')->group(function () {
            Route::get('invoices', [BillingController::class, 'index'])->name('invoices.index');
            Route::get('invoices/{uuid}', [BillingController::class, 'show'])->name('invoices.show');
            Route::post('invoices/{uuid}/pay', [InvoiceController::class, 'processPayment'])->middleware('throttle:10,1')->name('invoices.pay');
            Route::get('invoices/{uuid}/pdf', [InvoiceController::class, 'downloadPdf'])->middleware('throttle:20,1')->name('invoices.pdf');
            Route::post('wallet/top-up', [BillingController::class, 'topUp'])->middleware('throttle:10,1')->name('wallet.top-up');
        });

        // The same AI chat as /ai, with the same rule: a Google account or an admin
        Route::prefix('ai/projects')->name('ai.')->middleware(MobileBuilderAccess::class)->whereUuid('project')->group(function () {
            Route::get('/', AiProjectsController::class)->name('index');
            // the chat page's own words, so the app and the website say the same thing
            Route::get('labels', [AiProjectsController::class, 'labels'])->name('labels');
            // the three that take files are sent as multipart, like the website's chat
            Route::post('/', [BuilderChatController::class, 'start'])->withoutMiddleware(ForceJsonRequest::class)->middleware('throttle:10,1')->name('start');
            Route::get('{project}', [BuilderChatController::class, 'state'])->middleware('throttle:60,1')->name('state');
            Route::post('{project}/messages', [BuilderChatController::class, 'send'])->withoutMiddleware(ForceJsonRequest::class)->middleware('throttle:15,1')->name('send');
            Route::get('{project}/files/{attachment}', [BuilderChatController::class, 'file'])->whereNumber('attachment')->middleware('throttle:120,1')->name('file');
            Route::post('{project}/originals', [BuilderChatController::class, 'originals'])->withoutMiddleware(ForceJsonRequest::class)->middleware('throttle:10,1')->name('originals');
            Route::post('{project}/originals/skip', [BuilderChatController::class, 'skipOriginals'])->middleware('throttle:10,1')->name('originals.skip');
            Route::post('{project}/pay', [BuilderPaymentController::class, 'pay'])->middleware('throttle:10,1')->name('pay');
            Route::post('{project}/pay/wallet', [BuilderPaymentController::class, 'payWithWallet'])->middleware('throttle:10,1')->name('pay.wallet');
            Route::post('{project}/free', [BuilderPaymentController::class, 'freeBuild'])->middleware('throttle:5,1')->name('free');
            Route::post('{project}/fix', [BuilderPaymentController::class, 'fix'])->middleware('throttle:10,1')->name('fix');
            Route::post('{project}/study/pay', [BuilderPaymentController::class, 'payStudy'])->middleware('throttle:10,1')->name('study.pay');
            Route::post('{project}/requests/pay', [BuilderPaymentController::class, 'payRequests'])->middleware('throttle:10,1')->name('requests.pay');
            Route::post('{project}/requests/{item}/cancel', [BuilderPaymentController::class, 'cancelRequest'])->whereNumber('item')->middleware('throttle:20,1')->name('requests.cancel');
            Route::post('{project}/inspect/pay', [BuilderInspectionController::class, 'pay'])->middleware('throttle:10,1')->name('inspect.pay');
            Route::post('{project}/trial', [LiveTrialController::class, 'request'])->middleware('throttle:6,60')->name('trial');
        });

        Route::prefix('admin')->name('admin.')->middleware(['verified', 'admin'])->group(function () {
            Route::get('overview', [AdminClientController::class, 'overview'])->name('overview');
            Route::get('dashboard', fn (AdminAppDashboard $dashboard) => response()->json($dashboard->summary()))->name('dashboard');
            Route::get('invoices', [AdminInvoicesController::class, 'index'])->name('invoices.index');
            Route::post('invoices/{invoice}/pay-from-balance', [AdminInvoicesController::class, 'payFromBalance'])->middleware('throttle:30,1')->name('invoices.pay-from-balance');
            Route::post('invoices/{invoice}/mark-paid', [AdminInvoicesController::class, 'markPaid'])->middleware('throttle:30,1')->name('invoices.mark-paid');
            Route::get('clients', [AdminClientController::class, 'index'])->name('clients.index');
            Route::get('clients/{user}', [AdminClientController::class, 'show'])->name('clients.show');
            Route::get('clients/{user}/invoices', [AdminClientController::class, 'invoices'])->name('clients.invoices.index');
            Route::get('clients/{user}/reminder', [AdminClientController::class, 'reminder'])->middleware('throttle:60,1')->name('clients.reminder');
            Route::get('clients/{user}/transactions', [AdminClientController::class, 'transactions'])->name('clients.transactions.index');
            Route::post('clients/{user}/invoices', [AdminMoneyController::class, 'createInvoice'])->name('clients.invoices.store');
            Route::post('clients/{user}/payments', [AdminMoneyController::class, 'receive'])->name('clients.payments.store');
            Route::get('payment-links', [AdminMoneyController::class, 'links'])->name('payment-links.index');
            Route::post('payment-links', [AdminMoneyController::class, 'createLink'])->name('payment-links.store');
            Route::post('payment-links/{paymentLink}/cancel', [AdminMoneyController::class, 'cancelLink'])->name('payment-links.cancel');
            Route::post('invoices/{invoice}/share-link', [AdminInvoiceController::class, 'shareLink'])->name('invoices.share-link');
        });
    });
});
