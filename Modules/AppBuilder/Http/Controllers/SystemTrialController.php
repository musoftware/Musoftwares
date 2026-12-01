<?php

namespace Modules\AppBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\AppBuilder\Models\SystemTrial;
use Modules\AppBuilder\Services\SystemTrialAlerts;
use Modules\AppBuilder\Services\SystemTrials;
use Modules\SoftwareStore\Models\SoftwareProduct;

/** The visitor's side of a system trial: one page per system that asks, waits and then shows the link. */
class SystemTrialController extends Controller
{
    public function __construct(private readonly SystemTrials $trials) {}

    public function show(Request $request, string $slug): View
    {
        $product = $this->product($slug);
        $trial = $this->trials->latest($request->user(), $slug);

        return view('appbuilder::system-trial', [
            'product' => $product,
            'trial' => $trial,
            'state' => $trial ? $this->state($trial) : null,
            'refusal' => $this->trials->refusal($request->user(), $slug),
            'hours' => SystemTrials::HOURS,
        ]);
    }

    public function start(Request $request, string $slug): RedirectResponse
    {
        $this->product($slug);
        $refusal = $this->trials->refusal($request->user(), $slug);
        if ($refusal !== null) {
            return redirect()->route('system-trials.show', $slug)->with('trial_error', __('builder.system_trial.refused.'.$refusal));
        }

        $trial = $this->trials->request($request->user(), $slug, $request);
        app(SystemTrialAlerts::class)->requested($trial);

        return redirect()->route('system-trials.show', $slug);
    }

    /** The page asks every few seconds while the trial is being prepared. */
    public function status(Request $request, string $slug): JsonResponse
    {
        $this->product($slug);
        $trial = $this->trials->latest($request->user(), $slug);

        return response()->json($trial ? $this->state($trial) : ['status' => null]);
    }

    /** @return array{status: string, url: ?string, app_url: ?string, login: ?string, accounts: array<string, string>, note: ?string, password: ?string, expires_at: ?string, ahead: int} */
    private function state(SystemTrial $trial): array
    {
        $live = $trial->isLive();

        return [
            'status' => $trial->shownStatus(),
            'url' => $live ? $trial->url : null,
            'app_url' => $live ? $this->trials->appUrl($trial) : null,
            'login' => $live ? $trial->login_email : null,
            'accounts' => $live ? $this->trials->accounts($trial->product_slug) : [],
            'note' => $live ? $this->trials->note($trial->product_slug) : null,
            'password' => $live ? $trial->password : null,
            'expires_at' => $live ? $trial->expires_at?->toIso8601String() : null,
            // how many asked before this one and still wait for a place
            'ahead' => $trial->status === SystemTrial::REQUESTED
                ? SystemTrial::where('status', SystemTrial::REQUESTED)->where('id', '<', $trial->id)->count()
                : 0,
        ];
    }

    private function product(string $slug): SoftwareProduct
    {
        abort_unless($this->trials->offers($slug), 404);

        return SoftwareProduct::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }
}
