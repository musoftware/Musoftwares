<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/** Every app request: answer in the phone's language, and shut out a blocked account at once. */
class MobileApp
{
    public function handle(Request $request, Closure $next): Response
    {
        App::setLocale($request->getPreferredLanguage(['en', 'ar']) ?? 'en');

        $user = $request->user('sanctum');
        if ($user?->account_status === 'blocked') {
            $user->tokens()->delete();

            return response()->json(['message' => __('auth.failed')], 401);
        }

        return $next($request);
    }
}
