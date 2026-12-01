<?php

namespace Modules\AppBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\SystemTrial;
use Modules\AppBuilder\Services\SystemTrials;
use Modules\AppBuilder\Services\WorkerRoles;

/** The worker PC's side of system trials: what to start and keep, and how each start went. */
class SystemTrialWorkerController extends Controller
{
    public function __construct(private readonly SystemTrials $trials) {}

    public function index(Request $request): JsonResponse
    {
        $work = $this->trials->forWorker();
        // a backup PC never starts trials while the main one works, but it may keep what it already runs
        if (! app(WorkerRoles::class)->mayTakeNewWork($request)) {
            $work['start'] = [];
        }

        return response()->json($work);
    }

    public function starting(SystemTrial $trial): JsonResponse
    {
        return response()->json(['ok' => $this->trials->starting($trial)]);
    }

    public function started(Request $request, SystemTrial $trial): JsonResponse
    {
        $data = $request->validate([
            'url' => ['required', 'url:https', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'max:64'],
            'minutes' => ['required', 'integer', 'min:5', 'max:'.(SystemTrials::HOURS * 60)],
        ]);

        // false: the owner ended it, or it timed out while it was installing; the worker then removes it
        return response()->json(['ok' => $this->trials->started($trial, $data['url'], $data['password'], (int) $data['minutes'])]);
    }

    public function failed(Request $request, SystemTrial $trial): JsonResponse
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:2000']]);

        return response()->json(['ok' => $this->trials->failed($trial, (string) ($data['reason'] ?? 'failed on the worker'))]);
    }
}
