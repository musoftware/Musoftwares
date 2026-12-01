<?php

namespace Modules\AppBuilder\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Modules\AppBuilder\Models\SystemTrial;
use Modules\AppBuilder\Services\SystemTrials;

/** Every system trial: who asked, for which system, when, and its link while it is live. */
class AdminSystemTrialController extends Controller
{
    private const PER_PAGE = 40;

    public function index(): Response
    {
        $trials = SystemTrial::with('user:id,name,email,phone')->latest('id')->paginate(self::PER_PAGE)->withQueryString();
        $trials->through(fn (SystemTrial $trial) => [
            'uuid' => $trial->uuid,
            'system' => $trial->product_slug,
            'status' => $trial->shownStatus(),
            'url' => $trial->isLive() ? $trial->url : null,
            'login' => $trial->login_email,
            'password' => $trial->isLive() ? $trial->password : null,
            'failure' => $trial->failure,
            'user' => $trial->user ? ['name' => $trial->user->name, 'email' => $trial->user->email, 'phone' => $trial->user->phone, 'url' => '/admin/users/'.$trial->user->id] : null,
            'ip' => $trial->ip,
            'user_agent' => $trial->user_agent,
            'created_at' => $trial->created_at?->toIso8601String(),
            'started_at' => $trial->started_at?->toIso8601String(),
            'expires_at' => $trial->expires_at?->toIso8601String(),
        ]);

        return Inertia::render('Admin/Builder/SystemTrials', [
            'trials' => $trials,
            'counts' => [
                'live' => SystemTrial::where('status', SystemTrial::LIVE)->where('expires_at', '>', now())->count(),
                'waiting' => SystemTrial::whereIn('status', [SystemTrial::REQUESTED, SystemTrial::STARTING])->count(),
                'month' => SystemTrial::where('created_at', '>=', now()->subDays(30))->count(),
            ],
        ]);
    }

    public function end(SystemTrial $trial): RedirectResponse
    {
        app(SystemTrials::class)->end($trial);

        return back();
    }
}
