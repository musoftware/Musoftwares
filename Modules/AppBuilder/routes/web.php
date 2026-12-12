<?php

use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Modules\AppBuilder\Http\Controllers\Admin\AdminBuilderController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminImportController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminRequestController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminSystemSubscriptionController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminSystemTrialController;
use Modules\AppBuilder\Http\Controllers\BuilderChatController;
use Modules\AppBuilder\Http\Controllers\BuilderDeliveryController;
use Modules\AppBuilder\Http\Controllers\BuilderInspectionController;
use Modules\AppBuilder\Http\Controllers\BuilderPaymentController;
use Modules\AppBuilder\Http\Controllers\EngineerQuestionController;
use Modules\AppBuilder\Http\Controllers\LinkLookController;
use Modules\AppBuilder\Http\Controllers\LiveTrialController;
use Modules\AppBuilder\Http\Controllers\SiteTourController;
use Modules\AppBuilder\Http\Controllers\SubscriptionHostController;
use Modules\AppBuilder\Http\Controllers\SystemSubscriptionController;
use Modules\AppBuilder\Http\Controllers\SystemTrialController;
use Modules\AppBuilder\Http\Controllers\SystemTrialWorkerController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminIntakeController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminChannelController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminPublishController;
use Modules\AppBuilder\Http\Controllers\Admin\AdminWorkController;
use Modules\AppBuilder\Http\Controllers\IntakeController;
use Modules\AppBuilder\Http\Controllers\WorkerJobController;
use Modules\AppBuilder\Http\Middleware\AuthenticateBuilderWorker;
use Modules\AppBuilder\Http\Middleware\AuthenticateSubscriptionHost;
use Modules\AppBuilder\Http\Middleware\OnlyProjectOwner;
use Modules\AppBuilder\Http\Middleware\RecordOwnerAction;
use Modules\AppBuilder\Http\Middleware\RecordWorkerActivity;
use Modules\AppBuilder\Http\Middleware\SignedInWithGoogle;

// the payment provider calls this one, so it is the only /ai address that does not ask for a Google sign-in
Route::middleware('web')->post('ai/webhook', [BuilderPaymentController::class, 'webhook'])->name('builder.webhook');

Route::middleware(['web', SignedInWithGoogle::class])->prefix('ai')->name('builder.')->group(function () {
    Route::get('/', [BuilderChatController::class, 'index'])->name('index');
    Route::post('/messages', [BuilderChatController::class, 'start'])->middleware('throttle:10,1')->name('start');
    // a customer brings a project of their own (a Google Drive link) for a paid inspection
    Route::post('/inspect', [BuilderInspectionController::class, 'start'])->middleware('throttle:5,1')->name('inspect.start');

    // a chat that belongs to an account opens only for that account and for admins
    Route::whereUuid('project')->middleware(OnlyProjectOwner::class)->group(function () {
        Route::get('/{project}', [BuilderChatController::class, 'show'])->name('show');
        Route::get('/{project}/state', [BuilderChatController::class, 'state'])->middleware('throttle:60,1')->name('state');
        Route::post('/{project}/messages', [BuilderChatController::class, 'send'])->middleware('throttle:15,1')->name('send');
        Route::post('/{project}/originals', [BuilderChatController::class, 'originals'])->middleware('throttle:10,1')->name('originals');
        Route::post('/{project}/originals/skip', [BuilderChatController::class, 'skipOriginals'])->middleware('throttle:10,1')->name('originals.skip');
        Route::post('/{project}/left', [BuilderChatController::class, 'left'])->middleware('throttle:20,1')->name('left');
        Route::post('/{project}/discount', [BuilderChatController::class, 'discount'])->middleware('throttle:10,1')->name('discount');
        Route::post('/{project}/pay', [BuilderPaymentController::class, 'pay'])->middleware('throttle:10,1')->name('pay');
        Route::post('/{project}/pay/wallet', [BuilderPaymentController::class, 'payWithWallet'])->middleware(['auth', 'throttle:10,1'])->name('pay.wallet');
        Route::post('/{project}/free', [BuilderPaymentController::class, 'freeBuild'])->middleware(['auth', 'throttle:5,1'])->name('free');
        Route::post('/{project}/fix', [BuilderPaymentController::class, 'fix'])->middleware('throttle:10,1')->name('fix');
        Route::get('/{project}/files/{attachment}', [BuilderChatController::class, 'file'])->whereNumber('attachment')->middleware('throttle:120,1')->name('file');
        Route::get('/{project}/study', [BuilderChatController::class, 'study'])->name('study');
        Route::post('/{project}/study/pay', [BuilderPaymentController::class, 'payStudy'])->middleware('throttle:10,1')->name('study.pay');
        Route::post('/{project}/inspect', [BuilderInspectionController::class, 'bring'])->middleware('throttle:5,1')->name('inspect');
        Route::post('/{project}/inspect/pay', [BuilderInspectionController::class, 'pay'])->middleware('throttle:10,1')->name('inspect.pay');
        Route::post('/{project}/requests/pay', [BuilderPaymentController::class, 'payRequests'])->middleware('throttle:10,1')->name('requests.pay');
        Route::post('/{project}/requests/{item}/cancel', [BuilderPaymentController::class, 'cancelRequest'])->whereNumber('item')->middleware('throttle:20,1')->name('requests.cancel');
        Route::post('/{project}/delete', [BuilderChatController::class, 'forget'])->middleware(['auth', 'throttle:10,1'])->name('forget');
        Route::post('/{project}/push', [BuilderChatController::class, 'push'])->middleware('throttle:10,60')->name('push');
        Route::post('/{project}/trial', [LiveTrialController::class, 'request'])->middleware('throttle:6,60')->name('trial');
        Route::get('/{project}/download', [BuilderDeliveryController::class, 'download'])->middleware('throttle:20,1')->name('download');
        Route::get('/{project}/app/{path?}', [BuilderDeliveryController::class, 'preview'])->where('path', '.*')->middleware('throttle:240,1')->name('preview');
    });
});

// A 24-hour trial of a ready system, asked for from its /services page; Google sign-in first
Route::middleware(['web', SignedInWithGoogle::class.':trial'])->prefix('services/{slug}/try')->where(['slug' => '[a-z0-9-]+'])
    ->name('system-trials.')->group(function () {
        Route::get('/', [SystemTrialController::class, 'show'])->name('show');
        Route::post('/', [SystemTrialController::class, 'start'])->middleware('throttle:5,60')->name('start');
        Route::get('/status', [SystemTrialController::class, 'status'])->middleware('throttle:60,1')->name('status');
    });

// A ready system rented by the month on our hosting server (the "اشترك" button); Google sign-in first
Route::middleware(['web', SignedInWithGoogle::class.':subscription'])->prefix('services/{slug}/subscribe')->where(['slug' => '[a-z0-9-]+'])
    ->name('system-subscriptions.')->group(function () {
        Route::get('/', [SystemSubscriptionController::class, 'show'])->name('show');
        Route::post('/', [SystemSubscriptionController::class, 'start'])->middleware('throttle:5,60')->name('start');
        Route::get('/status', [SystemSubscriptionController::class, 'status'])->middleware('throttle:60,1')->name('status');
        Route::post('/end', [SystemSubscriptionController::class, 'end'])->middleware('throttle:5,60')->name('end');
        Route::post('/plan', [SystemSubscriptionController::class, 'changePlan'])->middleware('throttle:10,60')->name('plan');
    });

// The hosting server's agent: token only, no session, no CSRF. It calls out to here; the site never calls the server.
Route::middleware([AuthenticateSubscriptionHost::class, SubstituteBindings::class, 'throttle:120,1'])
    ->prefix('api/saas-host')->name('saas-host.')->group(function () {
        Route::get('/subscriptions', [SubscriptionHostController::class, 'index'])->name('subscriptions');
        Route::post('/subscriptions/{subscription}/starting', [SubscriptionHostController::class, 'starting'])->whereUuid('subscription')->name('starting');
        Route::post('/subscriptions/{subscription}/started', [SubscriptionHostController::class, 'started'])->whereUuid('subscription')->name('started');
        Route::post('/subscriptions/{subscription}/failed', [SubscriptionHostController::class, 'failed'])->whereUuid('subscription')->name('failed');
    });

// The owner's worker: token only, no session, no CSRF. It calls out to here; the site never calls the worker.
Route::middleware([AuthenticateBuilderWorker::class, SubstituteBindings::class, 'throttle:120,1', RecordWorkerActivity::class])
    ->prefix('api/builder/worker')->name('builder.worker.')->whereUuid('project')->group(function () {
        Route::post('/claim', [WorkerJobController::class, 'claim'])->name('claim');
        Route::get('/intake', [IntakeController::class, 'index'])->name('intake.index');
        Route::post('/intake', [IntakeController::class, 'store'])->name('intake');
        Route::post('/channels', [\Modules\AppBuilder\Http\Controllers\ChannelController::class, 'report'])->name('channels.report');
        Route::get('/channel-commands', [\Modules\AppBuilder\Http\Controllers\ChannelController::class, 'take'])->name('channels.take');
        Route::post('/channel-commands/{id}', [\Modules\AppBuilder\Http\Controllers\ChannelController::class, 'finish'])->whereNumber('id')->name('channels.finish');
        Route::get('/publishes', [IntakeController::class, 'publishes'])->name('publishes');
        Route::post('/publishes/{source}/{id}', [IntakeController::class, 'publishState'])->whereAlpha('source')->whereNumber('id')->name('publishes.state');
        Route::post('/intake/{source}/{id}/events', [IntakeController::class, 'events'])->whereAlpha('source')->whereNumber('id')->name('intake.events');
        Route::post('/intake/{source}/{id}/approve', [IntakeController::class, 'approve'])->whereAlpha('source')->whereNumber('id')->name('intake.approve');
        Route::post('/intake/{source}/{id}/ignore', [IntakeController::class, 'ignore'])->whereAlpha('source')->whereNumber('id')->name('intake.ignore');
        Route::post('/intake/{source}/{id}/answer', [IntakeController::class, 'answer'])->whereAlpha('source')->whereNumber('id')->name('intake.answer');
        Route::get('/trials', [LiveTrialController::class, 'pending'])->name('trials');
        Route::post('/trials/{project}/started', [LiveTrialController::class, 'started'])->name('trials.started');
        Route::post('/trials/{project}/failed', [LiveTrialController::class, 'failed'])->name('trials.failed');
        Route::get('/system-trials', [SystemTrialWorkerController::class, 'index'])->name('system-trials');
        Route::post('/system-trials/{trial}/starting', [SystemTrialWorkerController::class, 'starting'])->whereUuid('trial')->name('system-trials.starting');
        Route::post('/system-trials/{trial}/started', [SystemTrialWorkerController::class, 'started'])->whereUuid('trial')->name('system-trials.started');
        Route::post('/system-trials/{trial}/failed', [SystemTrialWorkerController::class, 'failed'])->whereUuid('trial')->name('system-trials.failed');
        Route::get('/jobs/{project}/source', [WorkerJobController::class, 'source'])->name('source');
        Route::get('/jobs/{project}/chat', [WorkerJobController::class, 'chat'])->name('chat');
        Route::get('/jobs/{project}/attachments/{attachment}', [WorkerJobController::class, 'attachment'])->whereNumber('attachment')->name('attachment');
        Route::post('/jobs/{project}/progress', [WorkerJobController::class, 'progress'])->name('progress');
        Route::post('/jobs/{project}/commits', [WorkerJobController::class, 'commits'])->name('commits');
        Route::get('/looks', [LinkLookController::class, 'pending'])->name('looks');
        Route::post('/looks/{message}', [LinkLookController::class, 'store'])->whereNumber('message')->name('looks.store');
        Route::get('/tours', [SiteTourController::class, 'pending'])->name('tours');
        Route::post('/tours/{tour}', [SiteTourController::class, 'store'])->whereNumber('tour')->name('tours.store');
        Route::get('/engineer-questions', [EngineerQuestionController::class, 'pending'])->name('engineer-questions');
        Route::post('/engineer-questions/{question}', [EngineerQuestionController::class, 'store'])->whereNumber('question')->name('engineer-questions.store');
        Route::post('/jobs/{project}/snapshot', [WorkerJobController::class, 'snapshot'])->name('snapshot');
        Route::post('/jobs/{project}/question', [WorkerJobController::class, 'question'])->name('question');
        Route::get('/jobs/{project}/answers', [WorkerJobController::class, 'answers'])->name('answers');
        Route::post('/jobs/{project}/complete', [WorkerJobController::class, 'complete'])->name('complete');
        Route::post('/jobs/{project}/fail', [WorkerJobController::class, 'fail'])->name('fail');
        Route::post('/jobs/{project}/abandoned', [WorkerJobController::class, 'abandoned'])->name('abandoned');
        Route::post('/jobs/{project}/imported', [WorkerJobController::class, 'imported'])->name('imported');
        Route::post('/jobs/{project}/released', [WorkerJobController::class, 'released'])->name('released');
    });

// -- Admin: every chat, and a way for the owner to step in ------------------------------------------
Route::middleware(['web', 'auth', 'verified', 'admin', RecordOwnerAction::class])->prefix('admin/builder')->name('admin.builder.')->whereUuid('project')->group(function () {
    Route::get('/', [AdminBuilderController::class, 'index'])->name('index');
    Route::post('/import', [AdminImportController::class, 'store'])->name('import');
    Route::get('/system-trials', [AdminSystemTrialController::class, 'index'])->name('system-trials');
    Route::post('/system-trials/{trial}/end', [AdminSystemTrialController::class, 'end'])->whereUuid('trial')->name('system-trials.end');
    Route::get('/subscriptions', [AdminSystemSubscriptionController::class, 'index'])->name('subscriptions');
    Route::post('/subscriptions/{subscription}/end', [AdminSystemSubscriptionController::class, 'end'])->whereUuid('subscription')->name('subscriptions.end');
    Route::post('/subscriptions/{subscription}/retry', [AdminSystemSubscriptionController::class, 'retry'])->whereUuid('subscription')->name('subscriptions.retry');
    Route::post('/push-test', [AdminRequestController::class, 'testPush'])->middleware('throttle:5,1')->name('push-test');
    // the owner approves each new project and each request before the engineer starts it
    Route::post('/{project}/approve', [AdminRequestController::class, 'approveProject'])->name('approve');
    Route::post('/{project}/back-to-price', [AdminRequestController::class, 'backToPrice'])->name('back-to-price');
    Route::post('/{project}/requests/{item}/save', [AdminRequestController::class, 'save'])->whereNumber('item')->name('requests.save');
    Route::post('/{project}/requests/{item}/approve', [AdminRequestController::class, 'approve'])->whereNumber('item')->name('requests.approve');
    Route::post('/{project}/requests/{item}/reject', [AdminRequestController::class, 'reject'])->whereNumber('item')->name('requests.reject');
    Route::post('/{project}/requests/{item}/rollback', [AdminRequestController::class, 'rollback'])->whereNumber('item')->name('requests.rollback');
    Route::post('/{project}/release', [AdminImportController::class, 'release'])->name('release');
    Route::post('/{project}/publish/{id}', [AdminPublishController::class, 'store'])->whereNumber('id')->name('publish');
    Route::post('/{project}/production', [AdminPublishController::class, 'production'])->name('production');
    // these addresses only take a POST: opened in the browser (a refresh, a copied link) they go back to the project
    Route::get('/{project}/publish/{id}', fn (\Modules\AppBuilder\Models\BuilderProject $project) => redirect()->route('admin.builder.show', $project))->whereNumber('id');
    Route::get('/{project}/intake/{id}/{action}', fn (\Modules\AppBuilder\Models\BuilderProject $project) => redirect()->route('admin.builder.show', $project))->where('action', 'approve|ignore')->whereNumber('id');
    Route::post('/{project}/channels/command', [AdminChannelController::class, 'command'])->name('channels.command');
    Route::post('/{project}/works/move', [AdminWorkController::class, 'move'])->name('works.move');
    Route::post('/{project}/works/{work}/rename', [AdminWorkController::class, 'rename'])->whereNumber('work')->name('works.rename');
    Route::post('/{project}/intake/{id}/approve', [AdminIntakeController::class, 'approve'])->whereNumber('id')->name('intake.approve');
    Route::post('/{project}/intake/{id}/ignore', [AdminIntakeController::class, 'ignore'])->whereNumber('id')->name('intake.ignore');
    Route::post('/{project}/pre-approval', [AdminImportController::class, 'preApproval'])->name('pre-approval');
    Route::post('/{project}/own-work', [AdminImportController::class, 'ownWork'])->name('own-work');
    Route::post('/{project}/staging-url', [AdminImportController::class, 'stagingUrl'])->name('staging-url');
    Route::get('/{project}/release', [AdminImportController::class, 'showProject']);
    Route::get('/{project}', [AdminBuilderController::class, 'show'])->name('show');
    // a file the customer sent in the chat, so the owner can open it
    Route::get('/{project}/files/{attachment}', [AdminBuilderController::class, 'file'])->whereNumber('attachment')->name('file');
    Route::post('/{project}/messages', [AdminBuilderController::class, 'message'])->name('message');
    Route::post('/{project}/secrets', [AdminBuilderController::class, 'storeSecret'])->name('secrets.store');
    Route::post('/{project}/mark-paid', [AdminBuilderController::class, 'markPaid'])->name('mark-paid');
    Route::post('/{project}/inspect/mark-paid', [BuilderInspectionController::class, 'markPaid'])->name('inspect.mark-paid');
    Route::post('/{project}/requests/mark-paid', [AdminBuilderController::class, 'markRequestsPaid'])->name('requests.mark-paid');
    Route::post('/{project}/extra', [AdminBuilderController::class, 'extra'])->name('extra');
    Route::post('/{project}/chat-ban', [AdminBuilderController::class, 'chatBan'])->name('chat-ban');
    Route::post('/{project}/retry', [AdminBuilderController::class, 'retry'])->name('retry');
    Route::post('/{project}/design', [AdminBuilderController::class, 'design'])->name('design');
    Route::delete('/{project}/secrets/{secret}', [AdminBuilderController::class, 'destroySecret'])->whereNumber('secret')->name('secrets.destroy');
});
