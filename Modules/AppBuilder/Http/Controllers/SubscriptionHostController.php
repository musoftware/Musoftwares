<?php

namespace Modules\AppBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\AppBuilder\Models\SystemSubscription;
use Modules\AppBuilder\Services\SubscriptionHosting;

/** The hosting server's agent: what to make and keep, and how each copy went. */
class SubscriptionHostController extends Controller
{
    public function __construct(private readonly SubscriptionHosting $hosting) {}

    public function index(): JsonResponse
    {
        return response()->json($this->hosting->forHost());
    }

    public function starting(SystemSubscription $subscription): JsonResponse
    {
        return response()->json(['ok' => $this->hosting->starting($subscription)]);
    }

    public function started(Request $request, SystemSubscription $subscription): JsonResponse
    {
        $data = $request->validate([
            'url' => ['required', 'url:https', 'max:500'],
            'login' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'min:8', 'max:64'],
        ]);

        return response()->json(['ok' => $this->hosting->started($subscription, $data['url'], $data['login'], $data['password'])]);
    }

    public function failed(Request $request, SystemSubscription $subscription): JsonResponse
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:2000']]);

        return response()->json(['ok' => $this->hosting->failed($subscription, (string) ($data['reason'] ?? 'failed on the host'))]);
    }
}
