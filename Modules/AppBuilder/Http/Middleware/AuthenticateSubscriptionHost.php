<?php

namespace Modules\AppBuilder\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\AppBuilder\Services\SubscriptionHosting;
use Symfony\Component\HttpFoundation\Response;

/** Only the hosting server's agent, holding SAAS_HOST_TOKEN, may call. No token configured means closed. */
class AuthenticateSubscriptionHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('saas_hosting.host_token');
        $given = (string) $request->bearerToken();

        if ($expected === '' || $given === '' || ! hash_equals($expected, $given)) {
            Log::warning('System subscriptions: host request refused', ['ip' => $request->ip(), 'path' => $request->path()]);

            return response()->json(['message' => 'Unauthorized'], 401);
        }
        app(SubscriptionHosting::class)->noteCall();

        return $next($request);
    }
}
